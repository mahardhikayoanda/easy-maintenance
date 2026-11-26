@inject('sidebarItemHelper', 'JeroenNoten\LaravelAdminLte\Helpers\SidebarItemHelper')

@if ($sidebarItemHelper->isHeader($item))
    @include('adminlte::partials.sidebar.menu-item-header')
@else
    @php
        $has_module_permission = (is_array($item['module_key']) && permission_in($item['module_key'])) ||
                                 (!is_array($item['module_key']) && have_permission($item['module_key']));
        
        $passes_manager_check = false;
        
        if (isset($item['manager_table'])) {
            $passes_manager_check = is_manager_in_table($item['manager_table']);
        } else {
            $passes_manager_check = true; 
        }
    @endphp

    {{-- Menu hanya akan tampil jika KEDUA cek lolos --}}
    @if ( $has_module_permission && $passes_manager_check )

        @if ($sidebarItemHelper->isLegacySearch($item) || $sidebarItemHelper->isCustomSearch($item))
            {{-- Search form --}}
            @include('adminlte::partials.sidebar.menu-item-search-form')
        @elseif ($sidebarItemHelper->isMenuSearch($item))
            {{-- Search menu --}}
            @include('adminlte::partials.sidebar.menu-item-search-menu')
        @elseif ($sidebarItemHelper->isSubmenu($item))
            {{-- Treeview menu --}}
            @include('adminlte::partials.sidebar.menu-item-treeview-menu')
        @elseif ($sidebarItemHelper->isLink($item))
            {{-- Link --}}
            @include('adminlte::partials.sidebar.menu-item-link')
        @endif
        
    @endif
@endif