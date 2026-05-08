<aside class="sidebar">
    @php
        $msAuthorized = $authorized ?? false;
        $msUsername = $username ?? auth()->user()->name;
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

    @include('partials.sidebar_profile', ['sidebarName' => ($username ?? $msUsername ?? 'MS')])
    <nav class="menu">
        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Back to Dashboard</a>
        <a href="{{ route('ms.dashboard') }}" @class(['active' => request()->routeIs('ms.dashboard')])>MS Dashboard</a>
        <a href="{{ route('ms.adhoc.index') }}" @class(['active' => request()->routeIs('ms.adhoc.*')])>Adhoc Requests</a>
        <a href="{{ route('ms.staff_list') }}" @class(['active' => request()->routeIs('ms.staff_list')])>View Staff List</a>
        <a href="{{ route('ms.pending') }}" @class(['active' => request()->routeIs('ms.pending')])>Pending Approvals</a>
        <a href="{{ route('ms.on_tour') }}" @class(['active' => request()->routeIs('ms.on_tour')])>Staff On Tour</a>
        <a href="{{ route('ms.recent') }}" @class(['active' => request()->routeIs('ms.recent')])>Recent Decisions</a>
    </nav>
    <div class="logout sidebar-logout">
        <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
    <script>
        (function () {
            try {
                var links = Array.from(document.querySelectorAll('.sidebar .menu a'));
                links.forEach(function (a) {
                    a.addEventListener('click', function () {
                        links.forEach(function (x) { x.classList.remove('active'); });
                        this.classList.add('active');
                    });
                });

                // If page loads with a hash, activate the corresponding link
                var hash = location.hash;
                if (hash) {
                    var selector = '.sidebar .menu a[href$="' + hash + '"]';
                    var match = document.querySelector(selector);
                    if (match) {
                        links.forEach(function (x) { x.classList.remove('active'); });
                        match.classList.add('active');
                    }
                }
            } catch (e) {
                // ignore
            }
        }());
    </script>
    <script>
        (function(){
            try {
                var bell = document.querySelector('.sidebar .sidebar-bell');
                var dropdown = document.querySelector('.sidebar .notif-dropdown');
                if (bell && dropdown) {
                    bell.addEventListener('click', function(e){ e.preventDefault(); dropdown.style.display = dropdown.style.display === 'flex' ? 'none' : 'flex'; });
                    document.addEventListener('click', function(ev){ if (! bell.contains(ev.target) && ! dropdown.contains(ev.target)) { dropdown.style.display = 'none'; } });
                }
            } catch (e) {}
        })();
    </script>
</aside>
