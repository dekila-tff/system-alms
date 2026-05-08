@php
    // reuse the same app shell/dashboard styling
    use Illuminate\Support\Str;
    use Illuminate\Support\Carbon;
    $fullName = auth()->user()->name ?? 'User';
@endphp

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chat — NTMH</title>
    <link rel="stylesheet" href="/css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* make chat page fill available viewport space (scoped to this page) */
        /* keep a small gap at top of main content only; sidebar remains flush */
        html, body { height: 100%; margin:0; }
        /* remove topbar on chat page so card sits near the top */
        .topbar{display:none}
        /* remove sidebar top padding on this page so sidebar content is also flush */
        .app .sidebar{padding-top:0}
        .chat-wrap { display:flex; height:100%; }
        .main { padding: 8px 0 0 0; }
        section { padding: 0; }
        /* card positioned just below the small top gap */
        section > .card { margin-top:0; height: calc(100vh - 8px); width:100%; }
        .chat-list { width:320px; background:#fff; padding:24px 18px; border-right:1px solid #f1f5f8; overflow-y:auto; height:100%; }
        .chat-list .chat-item { background:transparent; color:#111827; margin-bottom:18px; }
        .chat-list .chat-item .preview { color:#6b7280; }
        .chat-panel { flex:1; padding:22px; display:flex; flex-direction:column; height:100%; }
        .card.chat-card { border-radius:12px; box-shadow:0 8px 20px rgba(16,24,40,0.06); overflow:hidden; }
        .chat-header { background: linear-gradient(180deg,#1e88e5,#1976d2); color:#fff; padding:18px 22px; text-align:center; font-weight:700; }
        .messages { flex:1; overflow:auto; padding:28px 36px; background:#fff; }
        .msg-row { display:flex; align-items:flex-end; gap:12px; margin-bottom:18px; }
        .msg-row.incoming { justify-content:flex-start; }
        .msg-row.outgoing { justify-content:flex-end; }
        /* scope avatar styles to chat area only to avoid overriding sidebar avatar */
        .chat-wrap .avatar { width:40px; height:40px; border-radius:50%; background:#dfe6ea; flex:0 0 40px; }
        .bubble { padding:14px 18px; border-radius:18px; max-width:66%; position:relative; }
        .bubble.incoming { background:#f1f5f8; color:#111827; border-bottom-left-radius:6px; }
        .bubble.outgoing { background:#1073e6; color:white; border-bottom-right-radius:6px; }
        .bubble.outgoing::after { content:''; position:absolute; right:-10px; top:50%; transform:translateY(-50%); width:22px; height:22px; background:#1073e6; border-radius:50%; }
        .timestamp { display:block; font-size:12px; color:#9aa4ad; margin-top:8px; }
        .chat-input { display:flex; gap:12px; padding:18px; border-top:1px solid #f1f5f8; background:#fff; }
        .chat-input input { flex:1; padding:14px 16px; border-radius:10px; border:1px solid #e6edf3; }
        .chat-input button { background:#ff7a00; color:#fff; border:none; padding:10px 22px; border-radius:10px; font-weight:700; }
        .chat-item.active { background:#f3f6fb; border-radius:8px; }
        .hidden { display: none; }
    </style>
</head>
<body>
<div class="app">
    @include('partials.sidebar')

    <main class="main">
        <header class="topbar"></header>

        <section style="padding:0 22px 18px 22px;">
            <div class="card" style="display:flex; padding:0; overflow:hidden;">
                <div class="chat-wrap">
                    <div class="chat-list">
                        <h2 style="color:black; margin-top:6px; margin-bottom:8px;">Chat</h2>
                        <div class="people-search" style="margin-bottom:14px; display:flex; gap:8px;">
                            <input id="peopleSearch" placeholder="Search or start a new chat" style="flex:1; padding:10px 12px; border-radius:8px; border:1px solid #e6edf3; outline:none;" />
                            <button id="peopleSearchBtn" type="button" style="padding:10px 12px; border-radius:8px; background:#eef2f7; border:1px solid #d1d9e0; font-weight:600;">Search</button>
                        </div>

                        @if(isset($colleagues) && $colleagues->isNotEmpty())
                            @foreach($colleagues as $c)
                                <div class="chat-item @if(isset($activeUserId) && $activeUserId == ($c->user_id)) active @endif" data-name="{{ strtolower($c->employee_name . ' ' . ($c->user_name ?? '')) }}" data-user-id="{{ $c->user_id ?? '' }}" style="display:flex; gap:12px; align-items:center; cursor:pointer; padding:8px;">
                                    <div style="width:48px; height:48px; flex:0 0 48px;">
                                        @if(!empty($c->profile_picture) && file_exists(public_path('profile_pictures/' . $c->profile_picture)))
                                            <img src="{{ asset('profile_pictures/' . $c->profile_picture) }}" alt="avatar" style="width:48px;height:48px;border-radius:50%;object-fit:cover;" />
                                        @else
                                            @php
                                                $parts = preg_split('/\s+/', trim($c->employee_name ?? ($c->user_name ?? '')));
                                                $initials = count($parts) > 1 ? strtoupper(substr($parts[0],0,1) . substr($parts[1],0,1)) : strtoupper(substr($parts[0] ?? 'U',0,2));
                                            @endphp
                                            <div style="width:48px;height:48px;border-radius:50%;background:#eef2f7;color:#0f172a;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ $initials }}</div>
                                        @endif
                                    </div>
                                    <div style="flex:1; min-width:0;">
                                        <div style="font-weight:700;">{{ $c->employee_name }}</div>
                                        <div class="preview">{{ Str::limit($c->last_message->content ?? '', 40) }}</div>
                                    </div>
                                    <div style="white-space:nowrap; margin-left:8px; color:#9aa4ad; font-size:12px;">{{ isset($c->last_message->created_at) ? Carbon::parse($c->last_message->created_at)->diffForHumans() : '' }}</div>
                                </div>
                            @endforeach
                        @else
                            @foreach($messages->groupBy('user_id') as $userId => $group)
                                @php $u = $group->first()->user ?? null; @endphp
                                <div class="chat-item" data-user-id="{{ $u->id ?? '' }}" data-name="{{ strtolower($u->name ?? '') }}" style="display:flex; gap:12px; align-items:center; cursor:pointer; padding:8px;">
                                    <div style="width:48px; height:48px; flex:0 0 48px;">
                                        <div style="width:48px;height:48px;border-radius:50%;background:#eef2f7;color:#0f172a;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ strtoupper(substr($u->name ?? 'U',0,2)) }}</div>
                                    </div>
                                    <div style="flex:1; min-width:0;">
                                        <div style="font-weight:700;">{{ $u->name ?? 'Unknown' }}</div>
                                        <div class="preview">{{ Str::limit($group->first()->content ?? '', 40) }}</div>
                                    </div>
                                    <div style="white-space:nowrap; margin-left:8px; color:#9aa4ad; font-size:12px;">{{ $group->first()->created_at ? Carbon::parse($group->first()->created_at)->diffForHumans() : '' }}</div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div class="chat-panel">
                        <div style="border-bottom:1px solid #eee;padding-bottom:12px;margin-bottom:12px;text-align:center;">
                            <h3 style="margin:0">Chat with Team</h3>
                        </div>

                        @if(isset($activeUserId) && $activeUserId)
                            <div class="messages">
                                @foreach($messages as $m)
                                    @if($m->user_id === auth()->id())
                                        <div class="msg-row outgoing">
                                            <div class="bubble outgoing">
                                                <div>{{ $m->content }}</div>
                                                <span class="timestamp">{{ $m->created_at ? Carbon::parse($m->created_at)->format('h:i A') : '' }}</span>
                                            </div>
                                            <div class="avatar"></div>
                                        </div>
                                    @else
                                        <div class="msg-row incoming">
                                            <div class="avatar"></div>
                                            <div class="bubble incoming">
                                                <div>{{ $m->content }}</div>
                                                <span class="timestamp">{{ $m->created_at ? Carbon::parse($m->created_at)->format('h:i A') : '' }}</span>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <div class="messages">
                                <div style="color:#6b7280;padding:28px 36px;">Select a conversation from the left to view messages.</div>
                            </div>
                        @endif

                        <form class="chat-input {{ !(isset($activeUserId) && $activeUserId) ? 'hidden' : '' }}" action="{{ route('chat.send') }}" method="POST">
                            @csrf
                            @if(isset($activeUserId) && $activeUserId)
                                <input type="hidden" name="recipient_id" value="{{ $activeUserId }}" />
                            @endif
                            <input name="message" placeholder="Type a message..." autocomplete="off">
                            <button type="submit">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

</body>
<div id="chat-data" data-active-id="{{ $activeUserId ?? '' }}" data-current-user-id="{{ auth()->id() ?? '' }}" style="display:none"></div>
<script>
    (function(){
        const input = document.getElementById('peopleSearch');
        const btn = document.getElementById('peopleSearchBtn');
        function filterList(){
            const q = (input.value || '').trim().toLowerCase();
            const items = document.querySelectorAll('.chat-list .chat-item');
            if(!q){
                items.forEach(i => i.style.display='flex');
                return;
            }
            items.forEach(i => {
                const name = (i.dataset.name || '').toLowerCase();
                if(name.indexOf(q) !== -1){
                    i.style.display = 'flex';
                } else {
                    i.style.display = 'none';
                }
            });
        }
        if(input){
            input.addEventListener('keyup', function(e){
                if(e.key === 'Enter'){ filterList(); }
                else { filterList(); }
            });
        }
        if(btn){ btn.addEventListener('click', filterList); }

        // click -> open conversation via AJAX
        const items = document.querySelectorAll('.chat-list .chat-item');
        const dataEl = document.getElementById('chat-data');
        const ACTIVE_ID = dataEl ? (dataEl.dataset.activeId || null) : null;
        const CURRENT_USER_ID = dataEl ? (dataEl.dataset.currentUserId || null) : null;
        const messagesEl = document.querySelector('.messages');

        function renderMessages(list){
            messagesEl.innerHTML = '';
            list.forEach(m => {
                const row = document.createElement('div');
                row.className = 'msg-row ' + ((m.user_id == CURRENT_USER_ID) ? 'outgoing' : 'incoming');
                const bubble = document.createElement('div');
                bubble.className = 'bubble ' + ((m.user_id == CURRENT_USER_ID) ? 'outgoing' : 'incoming');
                const content = document.createElement('div');
                content.textContent = m.content;
                const ts = document.createElement('span');
                ts.className = 'timestamp';
                ts.textContent = m.created_at ? new Date(m.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}) : '';
                bubble.appendChild(content);
                bubble.appendChild(ts);
                if (m.user_id == CURRENT_USER_ID) {
                    const avatar = document.createElement('div'); avatar.className='avatar';
                    row.appendChild(bubble);
                    row.appendChild(avatar);
                } else {
                    const avatar = document.createElement('div'); avatar.className='avatar';
                    row.appendChild(avatar);
                    row.appendChild(bubble);
                }
                messagesEl.appendChild(row);
            });
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }

        async function loadThread(userId){
            if(!userId) return;
            // highlight
            document.querySelectorAll('.chat-item').forEach(i=>i.classList.remove('active'));
            const el = document.querySelector('.chat-item[data-user-id="' + userId + '"]');
            if(el) el.classList.add('active');

            try{
                const res = await fetch('/chat/thread/' + userId, {headers:{'Accept':'application/json'}});
                if(!res.ok) throw new Error('Failed to load thread');
                const payload = await res.json();
                renderMessages(payload.messages || []);
                // set recipient hidden input for the form
                let hidden = document.querySelector('input[name="recipient_id"]');
                if(!hidden){
                    hidden = document.createElement('input'); hidden.type='hidden'; hidden.name='recipient_id';
                    document.querySelector('.chat-input').prepend(hidden);
                }
                hidden.value = userId;
                // reveal the chat input when a thread is loaded
                const chatFormEl = document.querySelector('.chat-input');
                if(chatFormEl){ chatFormEl.style.display = 'flex'; const mi = chatFormEl.querySelector('input[name="message"]'); if(mi) mi.focus(); }
            }catch(e){ console.error(e); }
        }

        items.forEach(i => {
            i.addEventListener('click', function(){
                const uid = this.dataset.userId;
                if(!uid) { return; }
                loadThread(uid);
            });
        });

        // highlight active if present and load
        if(ACTIVE_ID){
            const elActive = document.querySelector('.chat-item[data-user-id="' + ACTIVE_ID + '"]');
            if(elActive){ elActive.classList.add('active'); elActive.scrollIntoView({block:'center'}); }
            loadThread(ACTIVE_ID);
        }

        // AJAX send handler
        const chatForm = document.querySelector('.chat-input');
        if(chatForm){
            chatForm.addEventListener('submit', async function(e){
                e.preventDefault();
                const msgInput = this.querySelector('input[name="message"]');
                const recipient = this.querySelector('input[name="recipient_id"]')?.value || null;
                const message = msgInput.value.trim();
                if(!message) return;
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                try{
                    const res = await fetch('/chat/ajax-send', {
                        method: 'POST',
                        headers: {
                            'Content-Type':'application/json',
                            'Accept':'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({ message: message, recipient_id: recipient })
                    });
                    if(!res.ok) throw new Error('send failed');
                    const payload = await res.json();
                    // reload thread if recipient exists
                    if(recipient){
                        await loadThread(recipient);
                    } else {
                        msgInput.value = '';
                    }
                    msgInput.value = '';
                }catch(err){ console.error(err); }
            });
        }
    })();
</script>
</html>
