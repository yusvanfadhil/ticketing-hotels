<style>
    :root {
        --sidebar-bg-start: #A86523;
        --sidebar-bg-end: #0A3A4D;
        --text-color: #E8E8E8;
        --hover-bg: rgba(232, 232, 232, 0.1);
        --active-bg: rgba(232, 232, 232, 0.15);
        --accent-color: #4CAF50;
    }

    .main-sidebar {
        background: linear-gradient(180deg, var(--sidebar-bg-start) 0%, var(--sidebar-bg-end) 100%);
        position: fixed;
        height: 100vh;
        overflow-y: auto;
        box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }

    .brand-text, .nav-link p, .nav-icon {
        color: var(--text-color);
    }

    .nav-link {
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background-color: var(--accent-color);
        transform: scaleY(0);
        transition: transform 0.2s, opacity 0.2s;
    }

    .nav-link:hover {
        background-color: var(--hover-bg);
        transform: translateX(5px);
    }

    .nav-link:hover::before {
        transform: scaleY(1);
    }

    .nav-link.active {
        background-color: var(--active-bg);
    }

    .nav-link.active::before {
        transform: scaleY(1);
    }

    .nav-item.has-treeview.menu-open > .nav-link > .right {
        transform: rotate(-90deg);
    }
</style>

<aside class="main-sidebar sidebar elevation-4" style="background: linear-gradient(180deg, #E9A319 0%, #F5B041 100%); position: fixed; height: 100vh; overflow-y: auto; box-shadow: 0 0 20px rgba(0,0,0,0.2);">
    <div class="">
     <a href="#" class="brand-link text-center">
        <span class="brand-text font-weight-bold text-center" style="color: #E8E8E8">ticket hotel</span> 
    </a>
   </div>
    
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                <li class="nav-item">
                    <a href="{{ route('dashboard.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt" style="color: #E8E8E8;"></i>
                        <p style="color: #E8E8E8">Dashboard</p>
                    </a>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-ticket-alt" style="color: #E8E8E8"></i>
                        <p style="color: #E8E8E8">
                            Room Management
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('room.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon" style="color: #E8E8E8"></i>
                                <p style="color: #E8E8E8">Room</p>
                            </a>
                        </li>
                    
                        <li class="nav-item">
                            <a href="{{ route('type-room.index') }}" class="nav-link">
                                <i class="far fa-circle nav-icon" style="color: #E8E8E8"></i>
                                <p style="color: #E8E8E8">Room Type</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('reservations.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart" style="color: #E8E8E8"></i>
                        <p style="color: #E8E8E8">Status Reservation</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user-management.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-users" style="color: #E8E8E8"></i>
                        <p style="color: #E8E8E8">User Management</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
