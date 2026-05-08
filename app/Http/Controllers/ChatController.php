<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Message;
use Illuminate\Http\JsonResponse;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $with = $request->query('with');
        // If the messages table hasn't been migrated yet, return an empty list
        $messages = collect();
        if (Schema::hasTable('messages')) {
            // try to filter to a one-on-one thread when ?with={user_id} is provided
            $columns = Schema::getColumnListing('messages');
            if ($with && is_numeric($with)) {
                $me = auth()->id();
                if (in_array('user_id', $columns) && in_array('recipient_id', $columns)) {
                    $messages = Message::with('user')
                        ->where(function($q) use ($with, $me) {
                            $q->where('user_id', $with)->where('recipient_id', $me);
                        })->orWhere(function($q) use ($with, $me) {
                            $q->where('user_id', $me)->where('recipient_id', $with);
                        })->latest()->get()->reverse();
                } elseif (in_array('user_id', $columns)) {
                    // fallback: show messages sent by either participant (best-effort)
                    $messages = Message::with('user')->whereIn('user_id', [$with, auth()->id()])->latest()->get()->reverse();
                } else {
                    $messages = Message::with('user')->latest()->take(50)->get()->reverse();
                }
            } else {
                $messages = Message::with('user')->latest()->take(50)->get()->reverse();
            }
        }

        // Determine current user's department and colleagues (from tab1)
        $colleagues = collect();
        if (Schema::hasTable('tab1')) {
            // Try to locate the current user in tab1 using email -> eid mapping
            $deptId = null;
            if (auth()->check()) {
                $eid = auth()->user()->email;
                $me = DB::table('tab1')->where('eid', $eid)->first();
                if ($me && isset($me->department_id)) {
                    $deptId = $me->department_id;
                }
            }

            // If we couldn't find the current user's dept, fall back to showing all staff
            $query = DB::table('tab1')
                ->select('employee_id','employee_name','eid','department_id','designation')
                ->orderBy('employee_name');

            if ($deptId) {
                $query->where('department_id', $deptId);
            }

            $rows = $query->get();

            // Map rows to include potential user id and last message preview
            $colleagues = $rows->map(function ($r) {
                $user = DB::table('users')->where('email', $r->eid)->first();
                $last = null;
                if ($user && Schema::hasTable('messages')) {
                    $lastMsg = Message::where('user_id', $user->id)->latest()->first();
                    if ($lastMsg) {
                        $last = [
                            'content' => $lastMsg->content,
                            'created_at' => $lastMsg->created_at,
                        ];
                    }
                }
                return (object) array_merge((array) $r, [
                    'user_id' => $user->id ?? null,
                    'user_name' => $user->name ?? null,
                    'profile_picture' => $user->profile_picture ?? null,
                    'last_message' => $last
                ]);
            });
        }

        $activeUserId = is_numeric($with) ? intval($with) : null;
        return view('chat', compact('messages', 'colleagues', 'activeUserId'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'recipient_id' => 'nullable|integer|exists:users,id'
        ]);
        if (! Schema::hasTable('messages')) {
            return back()->withErrors(['message' => 'Messages table not migrated yet. Run migrations.']);
        }

        $message = new Message();
        $message->user_id = auth()->id();
        $message->content = $request->message;
        // set recipient_id when provided (from form or ?with=)
        $message->recipient_id = $request->input('recipient_id') ?? $request->query('with');
        $message->save();

        // redirect back to the same conversation when possible
        if ($message->recipient_id) {
            return redirect()->route('chat.index', ['with' => $message->recipient_id]);
        }

        return redirect()->route('chat.index');
    }

    /**
     * Return messages for a one-on-one thread as JSON
     */
    public function thread(Request $request, $userId): JsonResponse
    {
        if (! Schema::hasTable('messages')) {
            return response()->json(['messages' => []]);
        }

        $me = auth()->id();
        $columns = Schema::getColumnListing('messages');
        if (in_array('recipient_id', $columns)) {
            $messages = Message::with('user')
                ->where(function($q) use ($userId, $me) {
                    $q->where('user_id', $userId)->where('recipient_id', $me);
                })->orWhere(function($q) use ($userId, $me) {
                    $q->where('user_id', $me)->where('recipient_id', $userId);
                })->orderBy('created_at')->get();
        } else {
            $messages = Message::with('user')->whereIn('user_id', [$me, $userId])->orderBy('created_at')->get();
        }

        return response()->json(['messages' => $messages]);
    }

    /**
     * Accept AJAX send requests and return created message as JSON
     */
    public function sendAjax(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:2000',
            'recipient_id' => 'nullable|integer|exists:users,id'
        ]);

        if (! Schema::hasTable('messages')) {
            return response()->json(['error' => 'Messages table not migrated'], 500);
        }

        $message = Message::create([
            'user_id' => auth()->id(),
            'recipient_id' => $request->recipient_id,
            'content' => $request->message,
            'is_read' => false,
        ]);

        $message->load('user');

        return response()->json(['message' => $message]);
    }
}