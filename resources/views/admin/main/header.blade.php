@php
    $user = Auth::user();
    $userName = $user->full_name ?? ($user->name ?? 'User');
    $profileImage =
        $user->profile_image_url ??
        ($user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=random');
@endphp
@if (isset($global_user))
    <script>
        window.APP_USER = {
            id: "{{ (string) $global_user->id }}"
        };
    </script>
@endif


<div class="amd-topbar">
    <div class="d-flex align-items-center ms-2">
        <i class="fas fa-bars amd-toggle-btn" id="toggleSidebar"></i>
        <span class="amd-page-title">Dashboard</span>
    </div>

    <div class="amd-top-icons">
        <form id="language-form" action="{{ route('set.language') }}" method="POST">
            @csrf <select id="language-switcher" name="lang" class="form-select form-select-sm"
                onchange="this.form.submit()">
                <option value="1" {{ session('language', '1') == '1' ? 'selected' : '' }}>EN</option>
                <option value="2" {{ session('language', '2') == '2' ? 'selected' : '' }}>NP</option>
            </select>
        </form>

        <div class="notification-dropdown">
            <!-- Bell Icon -->
            <i class="fas fa-bell notif-bell" id="notifBell" title="Notifications">
                <sup id="notifyCount" class="badge-count">0</sup>
            </i>

            <!-- Notification Panel (Hidden by default) -->
            <div class="chat-app notification-panel h-90" id="notificationPanel" style="display: none;">
                <div class="chat-header">
                    <h2>Notifications</h2>
                </div>

                <div class="chat-list" id="notificationList">

                    <!-- Notifications will be loaded here via JS -->
                    <div class="loading" style="padding: 20px; text-align: center;">
                        Loading notifications...
                    </div>

                </div>
                <div class="chat-nav" id="notificationPanel">
                    <button id="markAllReadBtn" class="btn-mark-all" style="display: none;"> <i class="fas fa-inbox"
                            title="Inbox"></i>
                        Mark all as read
                    </button>

                    <a href="#" class="btn-view-all " title="View All">
                        </i>View All
                    </a>
                </div>
            </div>
        </div>



        <div class="amd-profile-section position-relative">
            {{-- Profile Toggle --}}
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileToggle"
                data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ $profileImage }}" alt="{{ $userName }}" class="amd-profile-imgs rounded-circle me-2"
                    width="36" height="36">
                <span class="cursor-pointer">{{ $userName }} </span>
            </a>

            {{-- Dropdown Menu --}}
            <div class="amd-profile-dropdown dropdown-menu dropdown-menu-end" aria-labelledby="profileToggle">
                <a href="{{ route('user.profile') }}" class="dropdown-item">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>

            {{-- Logout Form --}}
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>


    </div>

</div>
