<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>HoD - Pending Leave Requests</title>
    <link rel="stylesheet" href="/css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Make logout button match other dashboard pages */
        .topbar .logout form button{
            background:#fff;
            padding:8px 12px;
            border-radius:6px;
            border:none;
            color:var(--orange);
            font-weight:600;
            cursor:pointer;
        }
        .topbar .logout form button:hover{filter:brightness(0.97)}
    </style>
</head>
<body>
<div class="app">
    @include('partials.hod_sidebar')
    <main class="main">
        <header class="topbar"></header>

        <section class="panel">
            <h2>Pending Leave Requests</h2>
            <div class="leave-history"><div class="table-wrap"><table class="users requests">
                <thead>
                    <tr>
                        <th><strong>Employee</strong></th>
                        <th><strong>Leave</strong></th>
                        <th><strong>From</strong></th>
                        <th><strong>To</strong></th>
                        <th><strong>Days</strong></th>
                        <th><strong>Reason</strong></th>
                        <th><strong>Action</strong></th>
                    </tr>
                </thead>
                <tbody>
                    @if (empty($pending))
                        <tr><td colspan="7" class="empty">No pending requests</td></tr>
                    @else
                        @foreach ($pending as $req)
                            <tr>
                                <td>{{ $req['employee_name'] }}</td>
                                <td>{{ $req['leave_name'] }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($req['from_date'])->format('d M') }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($req['to_date'])->format('d M') }}</td>
                                <td>{{ $req['total_days'] }}</td>
                                <td>{{ $req['reason'] }}</td>
                                <td class="actions">
                                    <form method="POST" action="{{ route('hod.dashboard.action', [], false) }}" class="inline-form">
                                        @csrf
                                        <input type="hidden" name="request_id" value="{{ $req['application_id'] }}">
                                        <button type="submit" name="action" value="Forward" class="btn btn-forward">Forward</button>
                                        <button type="button" class="btn btn-reject" data-request-id="{{ $req['application_id'] }}" onclick="openRejectModal(this)">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table></div></div>
        </section>
            <!-- Reject reason modal -->
            <div id="rejectModal" class="modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; z-index:2000;">
                <div style="background:#fff; padding:18px; border-radius:8px; width:420px; max-width:95%;">
                    <h3 style="margin-top:0">Reject Reason</h3>
                    <form id="rejectForm" method="POST" action="{{ route('hod.dashboard.action', [], false) }}">
                        @csrf
                        <input type="hidden" name="request_id" id="modal_request_id" value="">
                        <input type="hidden" name="action" value="Reject">
                        <div style="margin-bottom:10px">
                            <textarea name="reason" id="modal_reason" rows="4" style="width:100%; padding:8px;" placeholder="Enter reason for rejection (optional)"></textarea>
                        </div>
                        <div style="text-align:right">
                            <button type="button" onclick="closeRejectModal()" style="margin-right:8px">Cancel</button>
                            <button type="submit" class="btn btn-reject">Submit Reject</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function openRejectModal(btn) {
                    var id = btn.getAttribute('data-request-id');
                    document.getElementById('modal_request_id').value = id;
                    document.getElementById('modal_reason').value = '';
                    document.getElementById('rejectModal').style.display = 'flex';
                }
                function closeRejectModal() {
                    document.getElementById('rejectModal').style.display = 'none';
                }
            </script>
    </main>
</div>
</body>
</html>
