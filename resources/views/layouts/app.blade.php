<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'University ERP')</title>
    <meta name="description" content="@yield('meta_description', 'University ERP System - manage admissions, academics, examinations, attendance, and fee records in one secure portal.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap">

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <!-- Flatpickr (calendar for all date fields) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body class="app-layout">

    @auth
        <div class="d-flex w-100" style="height: 100vh; overflow: hidden;">
            <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
            @include('dashboard.partials.sidebar')
            <div class="d-flex flex-column w-100" style="overflow: hidden;">
                @include('dashboard.partials.navbar')
                <!-- Main Content -->
                <main class="content-area w-100" style="overflow-y: auto;">
    @yield('content')
</main>
            </div>
        </div>
    @else
        @yield('content')
    @endauth

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    @auth
<script src="{{ asset('js/pusher.min.js') }}"></script>

<script>
    const pusher = new Pusher('{{ config('broadcasting.connections.pusher.key') }}', {
    cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
    authEndpoint: '{{ url('/broadcasting/auth') }}',
    auth: {
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }
});

    const userChannel = pusher.subscribe('private-user.{{ auth()->id() }}');

    userChannel.bind('notification.new', function (data) {
        loadNotifications(); // refresh the dropdown when a real-time event arrives
    });

    // Base URL for marking a notification read, prefixed with the current role
    const notifReadBaseUrl = '{{ url('/' . strtolower(session('active_role')) . '/notifications') }}';

    function loadNotifications() {
        fetch('{{ route('notifications.latest') }}')
            .then(res => res.json())
            .then(data => {
                const badge = document.getElementById('notifBadge');
                const list = document.getElementById('notifDropdownList');

                if (data.unread_count > 0) {
                    badge.style.display = 'inline-block';
                    badge.textContent = data.unread_count;
                } else {
                    badge.style.display = 'none';
                }

                let html = '';

                if (data.notifications.length === 0) {
                    html = '<li class="px-3 py-2 text-muted small text-center">No new notifications.</li>';
                } else {
                    data.notifications.forEach(n => {
                        const openTag = n.link
                            ? `<a href="${n.link}" class="text-decoration-none text-dark d-block notif-link" data-notif-id="${n.id}">`
                            : `<div>`;
                        const closeTag = n.link ? `</a>` : `</div>`;

                        html += `
                            <li class="px-3 py-2 border-bottom bg-light">
                                ${openTag}
                                    <div class="fw-semibold small">${n.title}</div>
                                    <div class="small text-muted">${n.message}</div>
                                    <div class="small text-muted">${n.created_at}</div>
                                ${closeTag}
                            </li>
                        `;
                    });
                }

                // "See All Notifications" link always shows, regardless of unread count
                html += `<li class="text-center py-2"><a href="{{ route('notifications.index') }}" class="small">See All Notifications</a></li>`;

                list.innerHTML = html;

                // When a notification link is clicked, mark it as read before navigating
                document.querySelectorAll('.notif-link[data-notif-id]').forEach(link => {
                    link.addEventListener('click', function () {
                        const id = this.getAttribute('data-notif-id');
                        fetch(`${notifReadBaseUrl}/${id}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                        });
                    });
                });
            });
    }

    // Load once on page load, so the badge is correct even without a real-time event
    loadNotifications();
</script>
@endauth
    <!-- Flatpickr JS (applies a calendar to every type="date" field automatically) -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('input[type="date"]').forEach(function (input) {
                // Change the real HTML5 input into a text input so Flatpickr can
                // fully control it (native date inputs don't open on a text click).
                input.setAttribute('type', 'text');
                input.setAttribute('autocomplete', 'off');

                flatpickr(input, {
                    dateFormat: 'Y-m-d',   // keeps the value in the format Laravel expects (YYYY-MM-DD)
                    allowInput: true,
                    disableMobile: true    // keeps our calendar UI even on phones
                });
            });
        });
    </script>

    <!-- Live Search Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInputs = document.querySelectorAll('input[name="search"]');

            searchInputs.forEach(input => {
                let debounceTimer;
                input.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        const form = input.closest('form');
                        if (form) {
                            const url = new URL(form.action);
                            const formData = new FormData(form);

                            url.search = ''; // reset previous params
                            formData.forEach((value, key) => {
                                if (value) {
                                    url.searchParams.append(key, value);
                                }
                            });

                            fetch(url, {
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            })
                            .then(response => response.text())
                            .then(html => {
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');

                                // Replace table
                                const currentTable = document.querySelector('table');
                                const newTable = doc.querySelector('table');
                                if (currentTable && newTable) {
                                    currentTable.outerHTML = newTable.outerHTML;
                                }

                                // Replace pagination
                                const getPagiContainer = (root) => {
                                    const nav = root.querySelector('nav[role="navigation"]');
                                    if (nav) return nav;
                                    const ul = root.querySelector('.pagination');
                                    return ul ? (ul.closest('nav') || ul) : null;
                                };

                                const curCont = getPagiContainer(document);
                                const newCont = getPagiContainer(doc);

                                if (curCont && newCont) {
                                    curCont.outerHTML = newCont.outerHTML;
                                } else if (curCont && !newCont) {
                                    curCont.remove();
                                } else if (!curCont && newCont) {
                                    const tableAfter = document.querySelector('table');
                                    if (tableAfter) {
                                        tableAfter.insertAdjacentHTML('afterend', newCont.outerHTML);
                                    }
                                }

                                // Handle Clear button
                                const currentClearBtn = form.querySelector('a.btn-outline-danger');
                                const newSearchInput = doc.querySelector('input[name="search"]');
                                const newForm = newSearchInput ? newSearchInput.closest('form') : null;
                                const newClearBtn = newForm ? newForm.querySelector('a.btn-outline-danger') : null;

                                if (currentClearBtn && !newClearBtn) {
                                    currentClearBtn.remove();
                                } else if (!currentClearBtn && newClearBtn) {
                                    form.appendChild(newClearBtn);
                                } else if (currentClearBtn && newClearBtn) {
                                    currentClearBtn.outerHTML = newClearBtn.outerHTML;
                                }

                                // Update URL
                                window.history.pushState({}, '', url);
                            });
                        }
                    }, 400); // 400ms debounce
                });
            });
        });
    </script>

               {{--Sidebar Toggle Script--}}

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebar = document.querySelector('.sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        function closeSidebar() {
            sidebar.classList.remove('sidebar-open');
            backdrop.classList.remove('show');
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('sidebar-open');
                backdrop.classList.toggle('show');
            });
        }

        backdrop.addEventListener('click', closeSidebar);

        // Sidebar link click karne pe apne aap band ho jaye (mobile pe)
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', closeSidebar);
        });
    });
</script>

    @yield('scripts')
</body>
</html>
