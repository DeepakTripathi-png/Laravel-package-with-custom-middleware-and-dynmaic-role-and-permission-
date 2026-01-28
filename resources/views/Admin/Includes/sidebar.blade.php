@php
    $authUser = auth()->guard('admin')->user();
@endphp

<ul class="nav-list">

    {{-- ================= DASHBOARD ================= --}}
    @if($authUser->hasPermission('dashboard.view'))
    <li class="dashboard">
        <a href="{{ url('/admin/dashboard') }}">
            <div class="link">
                <i class="fa-brands fa-windows"></i>
                <h5 class="d-active">Dashboard</h5>
            </div>
        </a>
    </li>
    @endif


    {{-- ================= CMS ================= --}}
    {{-- @if($authUser->hasPermission('cms.view'))
    <li class="cms">
        <a href="#cms" data-bs-toggle="collapse">
            <div class="link">
                <i class="fa-solid fa-sliders"></i>
                <h5 class="d-active">CMS</h5>
            </div>
        </a>
        <div class="collapse" id="cms">
            <ul class="collapse-nav-list">
                <li class="how-to-play">
                    <a href="{{ url('/admin/cms/how-to-play') }}">
                        <div class="link">
                            <h5>How to Play</h5>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </li>
    @endif --}}


    {{-- ================= MASTER ================= --}}
    @if(
        $authUser->hasAnyPermission([
            'chip.view',
            'referral_bonus.view',
            'game_setting.view'
        ])
    )
    <li class="master">
        <a href="#master" data-bs-toggle="collapse">
            <div class="link">
                <i class="fa-solid fa-layer-group"></i>
                <h5 class="d-active">Master</h5>
            </div>
        </a>

        <div class="collapse" id="master">
            <ul class="collapse-nav-list">

                {{-- @if($authUser->hasPermission('chip.view'))
                <li class="chip">
                    <a href="{{ url('admin/master/chip') }}">
                        <div class="link">
                            <h5>Chip</h5>
                        </div>
                    </a>
                </li>
                @endif

                @if($authUser->hasPermission('referral_bonus.view'))
                <li class="referral-bonus">
                    <a href="{{ url('admin/master/referral-bonus') }}">
                        <div class="link">
                            <h5>Referral Bonus</h5>
                        </div>
                    </a>
                </li>
                @endif

                @if($authUser->hasPermission('game_setting.view'))
                <li class="game-setting">
                    <a href="{{ url('admin/master/game-setting') }}">
                        <div class="link">
                            <h5>Game Setting</h5>
                        </div>
                    </a>
                </li>
                @endif --}}

            </ul>
        </div>
    </li>
    @endif


    {{-- ================= SETTINGS ================= --}}
    @if(
        $authUser->hasAnyPermission([
            'general_setting.view',
            'visual_setting.view'
        ])
    )
    <li class="setting">
        <a href="#setting" data-bs-toggle="collapse">
            <div class="link">
                <i class="fa-solid fa-sliders"></i>
                <h5 class="d-active">Settings</h5>
            </div>
        </a>

        <div class="collapse" id="setting">
            <ul class="collapse-nav-list">

                @if($authUser->hasPermission('general_setting.view'))
                <li class="general-setting">
                    <a href="{{ url('/admin/general-setting') }}">
                        <div class="link">
                            <h5>General Settings</h5>
                        </div>
                    </a>
                </li>
                @endif

                @if($authUser->hasPermission('visual_setting.view'))
                <li class="visual-setting">
                    <a href="{{ url('/admin/visual-setting') }}">
                        <div class="link">
                            <h5>Visual Settings</h5>
                        </div>
                    </a>
                </li>
                @endif

                <li class="change-password">
                    <a href="{{ url('/admin/change-password') }}">
                        <div class="link">
                            <h5>Change Password</h5>
                        </div>
                    </a>
                </li>

            </ul>
        </div>
    </li>
    @endif


    {{-- ================= SYSTEM USER ================= --}}
    @if(
        $authUser->hasAnyPermission([
            'role.view',
            'user.view'
        ])
    )
    <li class="system-user">
        <a href="#system-user" data-bs-toggle="collapse">
            <div class="link">
                <i class="fa-solid fa-users-gear"></i>
                <h5 class="d-active">System User</h5>
            </div>
        </a>

        <div class="collapse" id="system-user">
            <ul class="collapse-nav-list">

                @if($authUser->hasPermission('role.view'))
                <li class="role-privilege">
                    <a href="{{ url('/admin/roles-privileges') }}">
                        <div class="link">
                            <h5>Roles & Privileges</h5>
                        </div>
                    </a>
                </li>
                @endif

                @if($authUser->hasPermission('user.view'))
                <li class="user-list">
                    <a href="{{ url('/admin/system-user') }}">
                        <div class="link">
                            <h5>User List</h5>
                        </div>
                    </a>
                </li>
                @endif

            </ul>
        </div>
    </li>
    @endif


    {{-- ================= LOGOUT ================= --}}
    <li class="logout">
        <a href="{{ url('admin/logout') }}">
            <div class="link">
                <h5>Logout</h5>
            </div>
        </a>
    </li>

</ul>
