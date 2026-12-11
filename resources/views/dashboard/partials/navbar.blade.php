@php
    $activeRole = session('active_role');
    $userRoles = session('user_roles', []);
@endphp



<nav class="top-navbar">
    <button class="sidebar-toggle-btn d-lg-none border-0 bg-transparent text-muted" type="button" id="sidebarToggleBtn" aria-label="Toggle menu">
        <span class="material-symbols-outlined fs-3">menu</span>
    </button>

    {{-- Global Search Bar --}}
    @if(session('active_role') === 'Admin')
    <div class="d-none d-md-flex align-items-center ms-3 bg-light rounded-pill px-3 py-1 border" style="width: 350px; transition: all 0.3s;" id="globalSearchBar">
        <span class="material-symbols-outlined text-muted fs-5">search</span>
        <form action="#" method="GET" class="w-100 mb-0">
            <input type="search" name="query" class="form-control border-0 bg-transparent shadow-none px-2" placeholder="Search students, teachers, etc..." aria-label="Search" style="font-size: 0.925rem;">
        </form>
    </div>
    @endif

    <div class="d-flex align-items-center ms-auto">
        <div class="me-4 text-muted d-none d-md-flex align-items-center">
            <span class="material-symbols-outlined me-2 fs-5">badge</span>
            <span class="fs-sm fw-medium text-dark">Active Role: <strong
                    class="text-primary">{{ $activeRole }}</strong></span>
        </div>


        @if (count($userRoles) > 1)

            <div class="dropdown me-3">
                <button class="btn btn-outline-primary btn-sm dropdown-toggle d-flex align-items-center" type="button"
                    data-bs-toggle="dropdown">
                    <span class="material-symbols-outlined fs-6 me-1">swap_horiz</span> Switch
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li class="dropdown-header text-uppercase tracking-wider">Available Roles</li>
                    @foreach ($userRoles as $role)
                        <li>
                            <form method="POST" action="{{ route('switch-role') }}">
                                @csrf
                                <input type="hidden" name="role" value="{{ $role }}">
                                <button type="submit"
                                    class="dropdown-item d-flex align-items-center py-2 {{ $role === $activeRole ? 'active bg-primary text-white' : '' }}">
                                    <span class="material-symbols-outlined fs-6 me-2">
                                        {{ $role === 'Admin' ? 'shield_person' : ($role === 'Teacher' ? 'person_play' : 'person') }}
                                    </span>
                                    {{ $role }}
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Notification Bell --}}
        <div class="dropdown me-3">
            <button class="btn btn-light rounded-circle p-2 border-0 shadow-sm position-relative" type="button"
                data-bs-toggle="dropdown" id="notificationBell" aria-label="Notifications"
                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <span class="material-symbols-outlined fs-6" aria-hidden="true">notifications</span>
                <span id="notifBadge"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="display:none; font-size: 10px;" aria-hidden="true">
                    0
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 p-0" style="width: 340px;"
                id="notifDropdownList">
                <li class="px-3 py-2 text-muted small text-center">Loading...</li>
            </ul>
        </div>

        {{-- User Avatar and Dropdown --}}

        <div class="dropdown">
            <button class="btn btn-light rounded-circle p-1 border-0 shadow-sm" type="button" data-bs-toggle="dropdown"
                aria-label="Account menu"
                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=2563eb&color=fff&size=32"
                    width="32" height="32" class="rounded-circle" alt="" aria-hidden="true">
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="width: 240px;">
                <li class="px-3 py-2 border-bottom mb-1">
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                    <div class="text-muted small text-truncate">{{ auth()->user()->email }}</div>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center py-2" href="#">
                        <span class="material-symbols-outlined fs-6 me-2 text-muted">person</span> My Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center py-2" href="#">
                        <span class="material-symbols-outlined fs-6 me-2 text-muted">settings</span> Settings
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf


                        <button type="submit" class="dropdown-item d-flex align-items-center py-2 text-danger">
                            <span class="material-symbols-outlined fs-6 me-2">logout</span> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
