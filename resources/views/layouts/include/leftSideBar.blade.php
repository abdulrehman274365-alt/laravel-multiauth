<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>

                <li>
                    <a href="{{ route('dashboard') }}" class="waves-effect">
                        <i class="ri-dashboard-line"></i><span class="badge rounded-pill bg-success float-end">3</span>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('items.index') }}" class=" waves-effect">
                        <i class=" ri-archive-drawer-line"></i>
                        <span>Items</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('orders.index') }}" class="waves-effect">
                        <i class="ri-file-list-3-line"></i>
                        <span>Orders</span>
                    </a>
                </li>

                @php
                    $navWorkspace = session()->get('workspace');
                    $canManageProjects = $navWorkspace && auth()->user()->role($navWorkspace->id) === 'owner';
                @endphp
                @if($canManageProjects)
                    <li>
                        <a href="{{ route('projects.index') }}" class="waves-effect">
                            <i class="ri-folder-line"></i>
                            <span>Projects</span>
                        </a>
                    </li>
                @endif

                @if(auth()->user()->user_type === 'owner')
                    <li>
                        <a href="{{ route('user.plan') }}" class="waves-effect">
                            <i class="ri-vip-crown-line"></i>
                            <span>My plan</span>
                        </a>
                    </li>
                @endif

                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="ri-layout-grid-line"></i>
                        <span>Workarea</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <!-- <li>
                            <a href="{{ route('board.menu') }}">
                                <i class="ri-layout-grid-line"></i>
                                <span>Overview</span>
                            </a>
                        </li> -->
                        <li>
                            <a href="{{ route('board.index') }}">
                                <i class="ri-layout-column-line"></i>
                                <span>Board</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('board.create') }}">
                                <i class="ri-add-line"></i>
                                <span>New board area</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tickets.index') }}">
                                <i class="ri-file-list-line"></i>
                                <span>Tickets</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sprint.index') }}">
                                <i class="ri-timer-line"></i>
                                <span>Sprints</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sprint.create') }}">
                                <i class="ri-add-circle-line"></i>
                                <span>New sprint</span>
                            </a>
                        </li>
                    </ul>
                </li>

               

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->