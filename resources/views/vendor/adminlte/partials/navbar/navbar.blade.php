<nav class="main-header navbar
{{ config('adminlte.classes_topnav_nav', 'navbar-expand') }}
{{ config('adminlte.classes_topnav', 'navbar-white navbar-light') }}">

{{-- Navbar left links --}}
<ul class="navbar-nav">
    {{-- Left sidebar toggler link --}}
    @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

    {{-- Configured left links --}}
    @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-left'), 'item')

    {{-- Custom left links --}}
    @yield('content_top_nav_left')
</ul>

{{-- Navbar right links --}}
<ul class="navbar-nav ml-auto">
    {{-- Custom right links --}}
    @yield('content_top_nav_right')
    <li class="nav-item dropdown user-menu">

        {{-- User menu toggler --}}

        {{-- <a href="#" class="nav-link dropdown-toggle border rounded" data-toggle="dropdown">
            <i class="fas fa-bell"></i>
            5
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-2" style="overflow-y: scroll;max-height:500px">
            @for($i=0;$i<5;$i++)
            <li>
                <div class="row p-1 bg-light">
                    <div class="col-12 box p-none ">
                        <div class="float-right">
                            <i class="fas fa-tools "></i>
                        </div>
                        <div class="float-left">
                            <b><a href="#" >komplain baru</a> </b><br>
                            <b><small>2 minutes ago</small></b>
                        </div>
                        <br>
                        <div class="float-left">
                            <p style="font-size: 12px">Ada kendala dengan aset A dari site b, mohon untuk segera di perbaiki</p>
                        </div>
                    </div>
                </div>
            </li>
            <hr>
            @endfor
        </ul> --}}
    </li>
    {{-- Configured right links --}}
    @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-right'), 'item')

    {{-- User menu link --}}
    @if(Auth::user())
    @if(config('adminlte.usermenu_enabled'))
    @include('adminlte::partials.navbar.menu-item-dropdown-user-menu')
    @else
    @include('adminlte::partials.navbar.menu-item-logout-link')
    @endif
    @endif

    {{-- Right sidebar toggler link --}}
    @if(config('adminlte.right_sidebar'))
    @include('adminlte::partials.navbar.menu-item-right-sidebar-toggler')
    @endif
</ul>

</nav>
