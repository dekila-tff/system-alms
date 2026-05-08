@php
    $fullName = $employee['employee_name'] ?? auth()->user()->name;
    $parts = preg_split('/\s+/', trim($fullName));
    $initials = count($parts) > 1
        ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
        : strtoupper(substr($parts[0] ?? 'U', 0, 2));
    $roleName = strtolower(trim((string) ($employee['role_name'] ?? '')));
    $isMs = $roleName === 'ms' || str_contains($roleName, 'medical') || str_contains($roleName, 'superintendent');
    $showShift = isset($employee['department_id']) && (int) ($employee['department_id'] ?? 0) === 3;

    $displayName = $fullName;
    $displayAvatar = $initials;
    $msRouteDetected = request()->routeIs('ms.*') || request()->is('ms*') || str_contains(request()->path(), 'ms-dashboard');
    if ($isMs && $msRouteDetected) {
        $displayName = 'Medical Superintendent';
        $displayAvatar = 'MS';
    }
@endphp

<aside class="sidebar">
    @php
        $notifCount = 0;
        try {
            if (auth()->check()) {
                $notifCount = auth()->user()->unreadNotifications()->count();
            }
        } catch (\Throwable $e) {
            $notifCount = 0;
        }
    @endphp
    <a href="#" class="sidebar-bell" title="Notifications">
        <span class="bell-icon">🔔</span>
        @if($notifCount > 0)
            <span class="bell-count">{{ $notifCount }}</span>
        @endif
    </a>
    @php
        $notifications = [];
        try {
            if (auth()->check()) {
                $notifications = auth()->user()->unreadNotifications()->orderByDesc('created_at')->limit(10)->get();
            }
        } catch (\Throwable $e) {
            $notifications = [];
        }
    @endphp
    <div class="notif-dropdown" style="display:none; position:absolute; top:8px; right:8px; width:320px; max-width:90%; z-index:2200;">
        <div style="background:#fff; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.12); overflow:hidden;">
            <div style="padding:10px 12px; border-bottom:1px solid #eee; font-weight:600">Notifications</div>
            <div style="max-height:360px; overflow:auto;">
                @if (empty($notifications) || count($notifications) === 0)
                    <div style="padding:12px; color:#666">No new notifications</div>
                @else
                    @foreach($notifications as $n)
                        @php $d = (array) ($n->data ?? []); @endphp
                        <div style="padding:10px 12px; border-bottom:1px solid #f5f5f5">
                            <div style="font-size:13px; font-weight:600">{{ isset($d['status']) ? ucfirst($d['status']) : 'Update' }} — Application #{{ $d['application_id'] ?? 'N/A' }}</div>
                            @if(!empty($d['reason']))
                                <div style="margin-top:6px; color:#333; font-size:13px">{{ $d['reason'] }}</div>
                            @endif
                            <div style="margin-top:6px; color:#888; font-size:12px">{{ $n->created_at ? \Illuminate\Support\Carbon::parse($n->created_at)->diffForHumans() : '' }}</div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    @include('partials.sidebar_profile', ['sidebarName' => $displayName])

    <nav class="menu">
        <a href="{{ route('dashboard') }}#employee" @class(['active' => request()->routeIs('dashboard') && ! request()->routeIs('dashboard.attendance_summary')])>My Dashboard</a>
        @if (strtolower((string) ($employee['role_name'] ?? '')) === 'hod')
            <a href="{{ route('hod.dashboard') }}">HoD Dashboard</a>
            @if(request()->routeIs('hod.dashboard'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('hod.adhoc.index') }}">
                        <i class="fas fa-clipboard-check"></i>
                        <span>Adhoc Requests</span>
                    </a>
                </li>
            @endif
        @endif
        @if ($isMs)
            <a href="{{ route('ms.dashboard') }}">MS Dashboard</a>
        @endif
        <a href="{{ route('dashboard') }}#attendance">Attendance</a>
        <a href="{{ route('dashboard.attendance_summary') }}" @class(['ajax-link', 'active' => request()->routeIs('dashboard.attendance_summary')])>Attendance Summary</a>
        <a href="{{ route('dashboard.leave_form') }}" @class(['active' => request()->routeIs('dashboard.leave_form')])>Leave</a>
        <!-- Leave History link removed per request -->
        <a href="{{ route('dashboard.tour') }}" @class(['active' => request()->routeIs('dashboard.tour')])>Tour</a>
        <a href="{{ route('dashboard.adhoc_requests') }}" @class(['active' => request()->routeIs('dashboard.adhoc_requests')])>Adhoc Requests</a>
        <a href="{{ route('chat.index') }}" @class(['active' => request()->routeIs('chat.index')])>Chat</a>
    </nav>
    <div class="logout sidebar-logout">
        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit" class="menu-logout-btn">Logout</button>
        </form>
    </div>
</aside>
<script>
    (function(){
        try {
            var bell = document.querySelector('.sidebar .sidebar-bell');
            var dropdown = document.querySelector('.sidebar .notif-dropdown');
            if (bell && dropdown) {
                bell.addEventListener('click', function(e){
                    e.preventDefault();
                    dropdown.style.display = dropdown.style.display === 'flex' ? 'none' : 'flex';
                });
                document.addEventListener('click', function(ev){
                    if (! bell.contains(ev.target) && ! dropdown.contains(ev.target)) {
                        dropdown.style.display = 'none';
                    }
                });
            }
        } catch (e) { }
    })();
</script>
