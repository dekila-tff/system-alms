<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pending Approvals</title>
    <link rel="stylesheet" href="/css/ms_dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="app">
    @include('partials.ms_sidebar')

    <main class="main">
        <header class="topbar"></header>

        <div class="container">
            <header><h1>Pending Approvals</h1></header>

            <section class="panel">
                <h2>Leaves Forwarded by HoD</h2>
                <div class="leave-history"><div class="table-wrap"><table class="users requests">
                    <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if (empty($forwardedRequests))
                        <tr><td colspan="7" class="empty">No pending approvals</td></tr>
                    @else
                        @foreach($forwardedRequests as $req)
                            <tr>
                                <td>{{ $req['employee_name'] }}</td>
                                <td>{{ $req['leave_type'] }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($req['from_date'])->format('d M') }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($req['to_date'])->format('d M') }}</td>
                                <td>{{ $req['total_days'] }}</td>
                                <td>{{ $req['reason'] ?? '-' }}</td>
                                <td class="actions">
                                    <form method="POST" action="{{ route('ms.dashboard.action', [], false) }}" class="inline-form">@csrf
                                        <input type="hidden" name="request_id" value="{{ $req['application_id'] }}">
                                        <button type="submit" name="action" value="approve" class="btn btn-approve">Approve</button>
                                        <button type="button" class="btn btn-reject" data-request-id="{{ $req['application_id'] }}" onclick="openMsRejectModal(this)">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table></div></div>
            </section>

            <section class="panel">
                <h2>Direct Leave Requests</h2>
                <div class="leave-history"><div class="table-wrap"><table class="users requests">
                    <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if (empty($directRequests))
                        <tr><td colspan="7" class="empty">No direct requests</td></tr>
                    @else
                        @foreach($directRequests as $req)
                            <tr>
                                <td>{{ $req['employee_name'] }}</td>
                                <td>{{ $req['leave_type'] }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($req['from_date'])->format('d M') }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($req['to_date'])->format('d M') }}</td>
                                <td>{{ $req['total_days'] }}</td>
                                <td>{{ $req['reason'] }}</td>
                                <td class="actions">
                                    <form method="POST" action="{{ route('ms.dashboard.action', [], false) }}" class="inline-form">@csrf
                                        <input type="hidden" name="application_id" value="{{ $req['application_id'] }}">
                                        <button type="submit" name="action" value="approve" class="btn btn-approve">Approve</button>
                                        <button type="button" class="btn btn-reject" data-request-id="{{ $req['application_id'] }}" onclick="openMsRejectModal(this)">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table></div></div>
            </section>
        </div>
    </main>
</div>
        <!-- MS Reject modal -->
        <div id="msRejectModal" class="modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); align-items:center; justify-content:center; z-index:2000;">
            <div style="background:#fff; padding:18px; border-radius:8px; width:420px; max-width:95%;">
                <h3 style="margin-top:0">Reject Reason</h3>
                <form id="ms_reject_form" method="POST" action="{{ route('ms.dashboard.action', [], false) }}">
                    @csrf
                    <input type="hidden" name="request_id" id="ms_modal_request_id" value="">
                    <input type="hidden" name="action" value="reject">
                    <div style="margin-bottom:10px">
                        <textarea name="reason" id="ms_modal_reason" rows="4" style="width:100%; padding:8px;" placeholder="Enter reason for rejection (optional)"></textarea>
                    </div>
                    <div style="text-align:right">
                        <button type="button" onclick="closeMsRejectModal()" style="margin-right:8px">Cancel</button>
                        <button type="submit" class="btn btn-reject">Submit Reject</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openMsRejectModal(btn) {
                var id = btn.getAttribute('data-request-id');
                document.getElementById('ms_modal_request_id').value = id;
                document.getElementById('ms_modal_reason').value = '';
                document.getElementById('msRejectModal').style.display = 'flex';
            }
            function closeMsRejectModal() {
                document.getElementById('msRejectModal').style.display = 'none';
            }
        </script>
</body>
</html>
