<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ crm_setting('company_name', 'CRM System') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>
<body>
    <div class="app-wrapper" id="app">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-cube"></i>
                    <span class="sidebar-logo-text">{{ crm_setting('company_name', 'CRM') }}</span>
                </div>
                <button class="sidebar-toggle-btn" id="sidebarCollapseBtn" title="Collapse">
                    <i class="fas fa-chevron-left"></i>
                </button>
            </div>

            <nav class="sidebar-nav">
                <ul class="sidebar-menu">
                    <!-- Dashboard -->
                    <li class="sidebar-menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="sidebar-menu-link">
                            <i class="fas fa-th-large"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <!-- CRM Section -->
                    <li class="sidebar-menu-header">CRM</li>

                    <!-- Contacts -->
                    <li class="sidebar-menu-item {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
                        <a href="{{ route('contacts.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-address-book"></i>
                            <span>Contacts</span>
                            <span class="sidebar-badge">{{ \App\Models\Contact::active()->count() }}</span>
                        </a>
                    </li>

                    <!-- Companies -->
                    <li class="sidebar-menu-item {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                        <a href="{{ route('companies.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-building"></i>
                            <span>Companies</span>
                        </a>
                    </li>

                    <!-- Leads -->
                    <li class="sidebar-menu-item {{ request()->routeIs('leads.*') ? 'active' : '' }}">
                        <a href="{{ route('leads.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-fire"></i>
                            <span>Leads</span>
                            <span class="sidebar-badge badge-warning">{{ \App\Models\Lead::open()->count() }}</span>
                        </a>
                    </li>

                    <!-- Deals -->
                    <li class="sidebar-menu-item {{ request()->routeIs('deals.*') ? 'active' : '' }}">
                        <a href="{{ route('deals.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-handshake"></i>
                            <span>Deals</span>
                            <span class="sidebar-badge badge-success">{{ \App\Models\Deal::open()->count() }}</span>
                        </a>
                    </li>

                    <!-- Activities Section -->
                    <li class="sidebar-menu-header">Activities</li>

                    <!-- Tasks -->
                    <li class="sidebar-menu-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                        <a href="{{ route('tasks.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-tasks"></i>
                            <span>Tasks</span>
                            @php $overdueCount = \App\Models\Task::overdue()->count(); @endphp
                            @if($overdueCount > 0)
                                <span class="sidebar-badge badge-danger">{{ $overdueCount }}</span>
                            @endif
                        </a>
                    </li>

                    <!-- Notes -->
                    <li class="sidebar-menu-item {{ request()->routeIs('notes.*') ? 'active' : '' }}">
                        <a href="{{ route('notes.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-sticky-note"></i>
                            <span>Notes</span>
                        </a>
                    </li>

                    <!-- Activity Log -->
                    <li class="sidebar-menu-item {{ request()->routeIs('activities.*') ? 'active' : '' }}">
                        <a href="{{ route('activities.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-history"></i>
                            <span>Activity Log</span>
                        </a>
                    </li>

                    <!-- Analytics Section -->
                    <li class="sidebar-menu-header">Analytics</li>

                    <!-- Reports -->
                    <li class="sidebar-menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <a href="{{ route('reports.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>

                    <!-- System Section -->
                    <li class="sidebar-menu-header">System</li>

                    <!-- Settings -->
                    <li class="sidebar-menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <a href="{{ route('settings.index') }}" class="sidebar-menu-link">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-user-avatar">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}">
                    </div>
                    <div class="sidebar-user-info">
                        <span class="sidebar-user-name">{{ auth()->user()->name }}</span>
                        <span class="sidebar-user-role">{{ auth()->user()->full_role_name }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Top Bar -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="topbar-toggle" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Breadcrumb -->
                    <div class="breadcrumb-wrapper">
                        @yield('breadcrumb')
                    </div>
                </div>

                <div class="topbar-center">
                    <!-- Global Search -->
                    <div class="global-search">
                        <i class="fas fa-search global-search-icon"></i>
                        <input type="text"
                               class="global-search-input"
                               id="globalSearchInput"
                               placeholder="Search contacts, deals, leads... (Ctrl+K)"
                               autocomplete="off">
                        <kbd class="global-search-kbd">Ctrl+K</kbd>
                        <div class="global-search-results" id="globalSearchResults"></div>
                    </div>
                </div>

                <div class="topbar-right">
                    <!-- Quick Add -->
                    <div class="topbar-dropdown">
                        <button class="topbar-btn" id="quickAddBtn" title="Quick Add">
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="topbar-dropdown-menu" id="quickAddMenu">
                            <a href="{{ route('contacts.create') }}" class="topbar-dropdown-item">
                                <i class="fas fa-user-plus"></i> New Contact
                            </a>
                            <a href="{{ route('companies.create') }}" class="topbar-dropdown-item">
                                <i class="fas fa-building"></i> New Company
                            </a>
                            <a href="{{ route('leads.create') }}" class="topbar-dropdown-item">
                                <i class="fas fa-fire"></i> New Lead
                            </a>
                            <a href="{{ route('deals.create') }}" class="topbar-dropdown-item">
                                <i class="fas fa-handshake"></i> New Deal
                            </a>
                            <a href="{{ route('tasks.create') }}" class="topbar-dropdown-item">
                                <i class="fas fa-tasks"></i> New Task
                            </a>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div class="topbar-dropdown">
                        <button class="topbar-btn" id="notificationBtn" title="Notifications">
                            <i class="fas fa-bell"></i>
                            @php $tasksDue = \App\Models\Task::dueToday()->byAssignee(auth()->id())->count(); @endphp
                            @if($tasksDue > 0)
                                <span class="topbar-btn-badge">{{ $tasksDue }}</span>
                            @endif
                        </button>
                        <div class="topbar-dropdown-menu dropdown-wide" id="notificationMenu">
                            <div class="dropdown-header">
                                <span>Notifications</span>
                                <a href="{{ route('tasks.index', ['my_tasks' => 1]) }}">View All</a>
                            </div>
                            @php
                                $myTasks = \App\Models\Task::with('taskable')
                                    ->byAssignee(auth()->id())
                                    ->open()
                                    ->orderBy('due_date')
                                    ->limit(5)
                                    ->get();
                            @endphp
                            @forelse($myTasks as $task)
                                <a href="{{ route('tasks.show', $task) }}" class="topbar-dropdown-item notification-item">
                                    <div class="notification-icon" style="color: {{ get_priority_color($task->priority) }}">
                                        <i class="{{ $task->type_icon }}"></i>
                                    </div>
                                    <div class="notification-content">
                                        <span class="notification-text">{{ Str::limit($task->title, 40) }}</span>
                                        <span class="notification-time">
                                            @if($task->due_date)
                                                Due: {{ $task->due_date->format('M d') }}
                                                @if($task->is_overdue)
                                                    <span class="text-danger">(Overdue)</span>
                                                @endif
                                            @endif
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <div class="dropdown-empty">
                                    <i class="fas fa-check-circle"></i>
                                    <p>No pending tasks!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div class="topbar-dropdown">
                        <button class="topbar-user-btn" id="userMenuBtn">
                            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="topbar-user-avatar">
                            <span class="topbar-user-name">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="topbar-dropdown-menu" id="userMenu">
                            <div class="dropdown-user-header">
                                <img src="{{ auth()->user()->avatar_url }}" alt="">
                                <div>
                                    <strong>{{ auth()->user()->name }}</strong>
                                    <small>{{ auth()->user()->email }}</small>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('settings.profile') }}" class="topbar-dropdown-item">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="{{ route('settings.index') }}" class="topbar-dropdown-item">
                                <i class="fas fa-cog"></i> Settings
                            </a>
                            <a href="{{ route('tasks.index', ['my_tasks' => 1]) }}" class="topbar-dropdown-item">
                                <i class="fas fa-tasks"></i> My Tasks
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="topbar-dropdown-item dropdown-item-danger">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="content-wrapper">
                @if(session('success'))
                    <div class="alert alert-success" id="flashAlert">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger" id="flashAlert">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ session('error') }}</span>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning" id="flashAlert">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>{{ session('warning') }}</span>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul class="alert-list">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Delete</h3>
                <button class="modal-close" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this item? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>