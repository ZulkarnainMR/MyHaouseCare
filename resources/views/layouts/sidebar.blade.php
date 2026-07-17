<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="{{ route('dashboard') }}" class="brand-link">
    <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">MyHouseCare</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">{{ Session::get('fullname') }}</a>
        <small class="text-muted">{{ ucfirst(Session::get('userlevel')) }}</small>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        
        <!-- Dashboard -->
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

       @if(Session::get('userlevel') == 'admin')
<!-- Admin Menu -->
<li class="nav-header">ADMIN MENU</li>

<!-- Manage Services -->
<li class="nav-item">
    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->is('admin/services*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-broom"></i>
        <p>Manage Services</p>
    </a>
</li>

<!-- Manage Packages -->
<li class="nav-item">
    <a href="{{ route('admin.packages.index') }}" class="nav-link {{ request()->is('admin/packages*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-box"></i>
        <p>Manage Packages</p>
    </a>
</li>

<!-- Manage Bookings -->
<li class="nav-item">
    <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->is('admin/bookings*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-calendar-check"></i>
        <p>
            Manage Bookings
            @php
                $pendingCount = \App\Models\Booking::pending()->count();
            @endphp
            @if($pendingCount > 0)
                <span class="badge badge-warning right">{{ $pendingCount }}</span>
            @endif
        </p>
    </a>
</li>

@endif

       

      @if(Session::get('userlevel') == 'user')
<!-- User Menu -->
<li class="nav-header">USER MENU</li>

<li class="nav-item">
    <a href="{{ route('user.services.index') }}" class="nav-link {{ request()->is('services*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-th"></i>
        <p>Browse Services</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('user.bookings.index') }}" class="nav-link {{ request()->is('my-bookings*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-calendar"></i>
        <p>My Bookings</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{ route('user.profile.edit') }}" class="nav-link {{ request()->is('profile*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-user-edit"></i>
        <p>Edit Profile</p>
    </a>
</li>
@endif


        <!-- Logout -->
       <li class="nav-item">
    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="nav-icon fas fa-sign-out-alt"></i>
        <p>Logout</p>
    </a>
</li>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>