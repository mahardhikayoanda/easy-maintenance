<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => 'Easy Maintenance',
    'title_prefix' => 'Easy Maintenance',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'logo' => '<b>Easy </b>Maintenance',
    'logo_img' => 'img/maxima-logo.png',
    'logo_img_class' => 'brand-image',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Easy Maintenance',

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => true,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => '',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => '/',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Mix
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Mix option for the admin panel.
    |
    | For detailed instructions you can look the laravel mix section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'enabled_laravel_mix' => false,
    'laravel_mix_css_path' => 'css/app.css',
    'laravel_mix_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'menu' => [
        [
            'text' => 'Manajemen Master',
            'icon' => ' ',
            'class' => 'nav-main-header',
            'module_key' => [
                'role_view',
                'user_view',
                'kategori_site_view',
                'site_view',
                'area_view',
                'profile_view',

            ],
            'submenu' => [
                [
                    'text'    => 'Master Data',
                    'icon'    => 'fas fa-fw fa-database',
                    'submenu_level' => '1',
                    'module_key' => [
                        'role_view', 
                        'user_view', 
                    ],
                    'submenu' => [
                        [
                            'text' => 'Role',
                            'url' => '/role',
                            'module_key' => 'role_view',
                            'icon' => 'fas fa-fw fa-key',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['role']
                        ],
                        [
                            'text' => 'User',
                            'url' => '/user',
                            'module_key' => 'user_view',
                            'icon' => 'fas fa-fw fa-user',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['user']
                        ],
                    ],
                ],
                [
                    'text'    => 'Site Management',
                    'icon'    => 'fas fa-fw fa-globe',
                    'submenu_level' => '1',
                    'module_key' => [
                        'kategori_site_view',
                        'site_view',
                        'area_view'
                    ],
                    'submenu' => [
                        [
                            'text' => 'Kategori Site',
                            'url' => '/site-category',
                            'module_key' => 'kategori_site_view',
                            'icon' => 'fas fa-fw fa-folder-tree', 
                            'is_submenu' => 'true',
                            'submenu_level' => '2', 
                            'active' => ['site-category*']
                        ],
                        [
                            'text' => 'Site',
                            'url' => '/site',
                            'module_key' => 'site_view',
                            'icon' => 'fas fa-fw fa-building',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['site/*']
                        ],
                        [
                            'text'=> 'Area for Complaint',
                            'url' => '/area',
                            'module_key' => 'area_view',
                            'icon' => 'fas fa-fw fa-map-marked-alt',
                            'is_submenu' => 'true',
                            'submenu_level' => '1',
                            'active' => ['area*']
                        ],
                    ],
                ],
                [
                    'text'    => 'Setting',
                    'icon'    => 'fas fa-fw fa-cog',
                    'submenu_level' => '1',
                    'module_key' => [
                        'profile_view',
                        'role_view'
                    ],
                    'submenu' => [
                        [
                            'text' => 'Profile',
                            'url' => '/profile',
                            'module_key' => 'profile_view',
                            'icon' => 'fas fa-fw fa-user-cog',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['profile*']
                        ],
                        [
                            'text' => 'App Config',
                            'url' => '/app-config',
                            'module_key' => 'role_view',
                            'icon' => 'fas fa-fw fa-sliders-h',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['app-config*']
                        ],
                    ],
                ],
            ]
        ],
        [
            'text' => 'Engineering',
            'icon' => ' ',
            'class' => 'nav-main-header',
            'manager_table' => 'manager_is_in_charge_of_sites',
            'module_key' => [
                'dashboard_view',
                'assign_site_technician_add_remove_site_technician',
                'assign_site_manager_add_remove_site_manager',
                'kategori_aset_view',
                'sub_kategori_aset_view',
                'merk_aset_view',
                'pengecekan_aset_view',
                'aset_view',
                'reminder_view',
                'complaint_view',
                'attendance_view',
                'incident_report_view',
            ],
            'submenu' => [
                [
                    'text'=> 'Dashboard',
                    'url' => '/',
                    'module_key' => 'dashboard_view',
                    'icon' => 'fas fa-fw fa-cogs',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['dashboard-engineering*']
                ],
                [
                    'text'    => 'Site Access',
                    'icon'    => 'fas fa-fw fa-key',
                    'submenu_level' => '1',
                    'module_key' => [
                        'assign_site_technician_add_remove_site_technician', 
                        'assign_site_manager_add_remove_site_manager',
                    ],
                    'submenu' => [
                        [
                            'text' => 'Manager',
                            'url' => '/site-manager',
                            'module_key' => 'assign_site_technician_add_remove_site_technician',
                            'icon' => 'fas fa-fw fa-user-tie',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['site-manager*']
                        ],
                        [
                            'text' => 'Teknisi',
                            'url' => '/site-technician',
                            'module_key' => 'assign_site_manager_add_remove_site_manager',
                            'icon' => 'fas fa-fw fa-user-cog',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['site-technician*']
                        ],
                    ],
                ],
                [
                    'text'    => 'Aset',
                    'icon'    => 'fas fa-fw fa-boxes',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'kategori_aset_view',
                        'sub_kategori_aset_view',
                        'merk_aset_view',
                        'pengecekan_aset_view',
                        'aset_view',
                    ],
                    'submenu' => [
                        [
                            'text' => 'Kategori Aset',
                            'url' => '/asset-category',
                            'module_key' => 'kategori_aset_view',
                            'icon' => 'fas fa-fw fa-layer-group', 
                            'is_submenu' => 'true', 
                            'submenu_level' => '2', 
                            'active' => ['asset-category*']
                        ],
                        [
                            'text' => 'Sub Kategori Aset',
                            'url' => '/asset-sub-category',
                            'module_key' => 'sub_kategori_aset_view',
                            'icon' => 'fas fa-fw fa-th-list',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['asset-sub-category*']
                        ],
                        [
                            'text' => 'Merk Aset',
                            'url' => '/asset-brand',
                            'module_key' => 'merk_aset_view',
                            'icon' => 'fas fa-fw fa-trademark',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['asset-brand*']
                        ],
                        [
                            'text' => 'Pengecekan Aset',
                            'url' => '/maintenance-asset-handling-type',
                            'module_key' => 'pengecekan_aset_view',
                            'icon' => 'fas fa-fw fa-clipboard-check',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['maintenance-asset-handling-type*']
                        ],
                        [
                            'text' => 'Template Pengecekan',
                            'url' => '/handling-type-template',
                            'module_key' => 'pengecekan_aset_view',
                            'icon' => 'fas fa-fw fa-file-alt',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['handling-type-template*']
                        ],
                        [
                            'text' => 'List Aset',
                            'url' => '/asset',
                            'module_key' => 'aset_view',
                            'icon' => 'fas fa-fw fa-boxes',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['asset/*']
                        ],
                    ],
                ], 
                // [
                //     'text'=> 'Reminder',
                //     'url' => '/maintenance-reminder',
                //     'module_key' => 'reminder_view',
                //     'icon' => 'fas fa-fw fa-calendar-plus',
                //     'is_submenu' => 'true',
                //     'submenu_level' => '1',
                //     'active' => ['maintenance-reminder*']
                // ],
                [
                    'text'=> 'Jadwal Pemeliharaan',
                    'url' => '/maintenance-schedule',
                    'module_key' => 'jadwal_maintenance_view',
                    'icon' => 'fas fa-fw fa-cogs',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['maintenance-schedule*']
                ],
                [
                    'text'=> 'Komplain',
                    'url' => '/complaint',
                    'module_key' => 'complaint_view',
                    'icon' => 'fas fa-fw fa-headset',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['complaint*']
                ],
                [
                    'text'    => 'Laporan',
                    'icon'    => 'fas fa-fw fa-file-alt',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'attendance_view',
                        'incident_report_view',
                    ],
                    'submenu' => [
                        [
                            'text' => 'Kehadiran',
                            'url' => '/attendance',
                            'module_key' => 'attendance_view',
                            'icon' => 'fas fa-fw fa-user-check',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['attendance*']
                        ],
                        [
                            'text' => 'Kejadian',
                            'url' => '/incident-report',
                            'module_key' => 'incident_report_view',
                            'icon' => 'fas fa-fw fa-exclamation-triangle',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['incident-report*']
                        ],
                    ],
                ],
            ]
        ],
        
        //Security
        [
            'text' => 'Security',
            'icon' => ' ',
            'class' => 'nav-main-header',
            'manager_table' => 'scr_st_site_managers',
            'module_key' => [
                'dashboard_view',
                'security_site_manager_add_remove_security_site_manager',
                'site_security_add_remove_site_security',
                'security_area_view', 
                'security_area_location_view',
                'security_check_up_template_view',
                'security_check_up_item_view',
                'security_visitor_card_view',
                'security_visitor_view',
                'reminder_view',
                'patrol_schedule_view',
                'security_complaint_view',
                'security_attendance_report_view',
                'incident_report_view',
            ],
            'submenu' => [
                [
                    'text'=> 'Dashboard',
                    'url' => '/security/dashboard',
                    'module_key' => 'dashboard_view',
                    'icon' => 'fas fa-fw fa-cogs',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['security/dasboard']
                ],
                [
                    'text'    => 'Site Access',
                    'icon'    => 'fas fa-fw fa-key',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'security_site_manager_add_remove_security_site_manager',
                        'site_security_add_remove_site_security',
                    ],
                    'submenu' => [
                        [
                            'text' => 'Manager',
                            'url' => '/security/site/manager',
                            'module_key' => 'security_site_manager_add_remove_security_site_manager',
                            'icon' => 'fas fa-fw fa-user-tie',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/site/manager*']
                        ],
                        [
                            'text' => 'Security',
                            'url' => '/security/site/security',
                            'module_key' => 'site_security_add_remove_site_security',
                            'icon' => 'fas fa-fw fa-user-cog',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/site/security*']
                        ],
                    ],
                ],
                [
                    'text'    => 'Area',
                    'icon'    => 'fas fa-fw fa-map-marked-alt',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'security_area_view', 
                        'security_area_location_view',
                        'security_check_up_template_view',
                        'security_check_up_item_view'
                    ],
                    'submenu' => [
                        [
                            'text' => 'Lokasi Area',
                            'url' => '/security/master-data/area/location',
                            'module_key' => 'sub_kategori_aset_view',
                            'icon' => 'fas fa-fw fa-map-marker-alt',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/master-data/area/location']
                        ],
                        [
                            'text' => 'List Area',
                            'url' => '/security/master-data/area',
                            'module_key' => 'security_area_view',
                            'icon' => 'fas fa-fw fa-list-ul', 
                            'is_submenu' => 'true', 
                            'submenu_level' => '2', 
                            'active' => ['security/master-data/area']
                        ],
                        [
                            'text' => 'List Pengecekan Item',
                            'url' => '/security/master-data/check-up-item',
                            'module_key' => 'security_check_up_template_view',
                            'icon' => 'fas fa-fw fa-clipboard-check',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/master-data/check-up-item']
                        ],
                        [
                            'text' => 'Template Pengecekan',
                            'url' => '/security/master-data/check-up-template',
                            'module_key' => 'security_check_up_item_view',
                            'icon' => 'fas fa-fw fa-file-alt',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/master-data/check-up-template']
                        ],
                    ],
                ],
                [
                    'text'    => 'Guest Book',
                    'icon'    => 'fas fa-fw fa-address-book',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'security_visitor_card_view',
                        'security_visitor_view'
                    ],
                    'submenu' => [
                        [
                            'text' => 'Kartu Pengunjung',
                            'url' => '/security/guest-book/visitor-card',
                            'module_key' => 'security_area_view',
                            'icon' => 'fas fa-fw fa-user-friends', 
                            'is_submenu' => 'true', 
                            'submenu_level' => '2', 
                            'active' => ['security/guest-book/visitor-card']
                        ],
                        [
                            'text' => 'Pengunjung',
                            'url' => '/security/guest-book/visitor',
                            'module_key' => 'sub_kategori_aset_view',
                            'icon' => 'fas fa-fw fa-id-card',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/guest-book/visitor']
                        ],
                    ],
                ], 
                // [
                //     'text'=> 'Reminder',
                //     'url' => '/maintenance-reminder',
                //     'module_key' => 'reminder_view',
                //     'icon' => 'fas fa-fw fa-calendar-plus',
                //     'is_submenu' => 'true',
                //     'submenu_level' => '1',
                //     'active' => ['maintenance-reminder*']
                // ],
                [
                    'text'=> 'Jadwal Patroli',
                    'url' => '/security/patrol-schedule',
                    'module_key' => 'patrol_schedule_view',
                    'icon' => 'fas fa-fw fa-calendar-check',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['security/patrol-schedule*']
                ],
                [
                    'text'=> 'Komplain',
                    'url' => '/security/complaint',
                    'module_key' => 'security_complaint_view',
                    'icon' => 'fas fa-fw fa-headset',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['security/complaint']
                ],
                [
                    'text'    => 'Laporan',
                    'icon'    => 'fas fa-fw fa-file-alt',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'security_attendance_report_view',
                        'incident_report_view',
                    ],
                    'submenu' => [
                        [
                            'text' => 'Kehadiran',
                            'url' => '/security/attendance-report',
                            'module_key' => 'security_attendance_report_view',
                            'icon' => 'fas fa-fw fa-user-check',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/attendance-report*']
                        ],
                        [
                            'text' => 'Kejadian',
                            'url' => '/security/incident-report',
                            'module_key' => 'incident_report_view',
                            'icon' => 'fas fa-fw fa-exclamation-triangle',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['security/incident-report*']
                        ],
                    ],
                ],
            ]
        ],
        
        //Housekeeping
        [
            'text' => 'Housekeeping',
            'icon' => ' ',
            'class' => 'nav-main-header',
            'manager_table' => 'hsk_st_site_managers',
            'module_key' => [
                'dashboard_view',
                'housekeeping_site_manager_add_remove_housekeeping_site_manager',
                'site_housekeeping_add_remove_site_housekeeping',
                'housekeeping_area_view', 
                'housekeeping_area_location_view',
                'housekeeping_check_up_template_view',
                'housekeeping_check_up_item_view',
                'reminder_view',
                'upkeep_schedule_view',
                'housekeeping_complaint_view',
                'housekeeping_attendance_report_view',
                'incident_report_view',
            ],
            'submenu' => [
                [
                    'text'=> 'Dashboard',
                    'url' => '/housekeeping/dashboard',
                    'module_key' => 'dashboard_view',
                    'icon' => 'fas fa-fw fa-cogs',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['housekeeping/dasboard']
                ],
                [
                    'text'    => 'Site Access',
                    'icon'    => 'fas fa-fw fa-key',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'housekeeping_site_manager_add_remove_housekeeping_site_manager',
                        'site_housekeeping_add_remove_site_housekeeping',
                    ],
                    'submenu' => [
                        [
                            'text' => 'Manager',
                            'url' => '/housekeeping/site/manager',
                            'module_key' => 'housekeeping_site_manager_add_remove_housekeeping_site_manager',
                            'icon' => 'fas fa-fw fa-user-tie',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/site/manager*']
                        ],
                        [
                            'text' => 'Housekeeping',
                            'url' => '/housekeeping/site/housekeeping',
                            'module_key' => 'site_housekeeping_add_remove_site_housekeeping',
                            'icon' => 'fas fa-fw fa-user-cog',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/site/housekeeping*']
                        ],
                    ],
                ],
                [
                    'text'    => 'Area',
                    'icon'    => 'fas fa-fw fa-map-marked-alt',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'housekeeping_area_view', 
                        'housekeeping_area_location_view',
                        'housekeeping_check_up_template_view',
                        'housekeeping_check_up_item_view'
                    ],
                    'submenu' => [
                        [
                            'text' => 'Lokasi Area',
                            'url' => '/housekeeping/master-data/area/location',
                            'module_key' => 'sub_kategori_aset_view',
                            'icon' => 'fas fa-fw fa-map-marker-alt',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/master-data/area/location*']
                        ],
                        [
                            'text' => 'List Area',
                            'url' => '/housekeeping/master-data/area',
                            'module_key' => 'housekeeping_area_view',
                            'icon' => 'fas fa-fw fa-list-ul', 
                            'is_submenu' => 'true', 
                            'submenu_level' => '2', 
                            'active' => ['housekeeping/master-data/area']
                        ],
                        [
                            'text' => 'List Pengecekan Item',
                            'url' => '/housekeeping/master-data/check-up-item',
                            'module_key' => 'housekeeping_check_up_template_view',
                            'icon' => 'fas fa-fw fa-clipboard-check',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/master-data/check-up-item']
                        ],
                        [
                            'text' => 'Template Pengecekan',
                            'url' => '/housekeeping/master-data/check-up-template',
                            'module_key' => 'housekeeping_check_up_item_view',
                            'icon' => 'fas fa-fw fa-file-alt',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/master-data/check-up-template*']
                        ],
                    ],
                ],
                [
                    'text'    => 'Guest Book',
                    'icon'    => 'fas fa-fw fa-address-book',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'housekeeping_visitor_card_view',
                        'housekeeping_visitor_view'
                    ],
                    'submenu' => [
                        [
                            'text' => 'Visitor Card',
                            'url' => '/housekeeping/guest-book/visitor-card',
                            'module_key' => 'housekeeping_area_view',
                            'icon' => 'fas fa-fw fa-user-friends', 
                            'is_submenu' => 'true', 
                            'submenu_level' => '2', 
                            'active' => ['housekeeping/guest-book/visitor-card']
                        ],
                        [
                            'text' => 'Lokasi Area',
                            'url' => '/housekeeping/guest-book/visitor',
                            'module_key' => 'sub_kategori_aset_view',
                            'icon' => 'fas fa-fw fa-id-card',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/guest-book/visitor']
                        ],
                    ],
                ], 
                [
                    'text'=> 'Reminder',
                    'url' => '/maintenance-reminder',
                    'module_key' => 'reminder_view',
                    'icon' => 'fas fa-fw fa-calendar-plus',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['maintenance-reminder*']
                ],
                [
                    'text'=> 'Jadwal Pemeliharaan',
                    'url' => '/housekeeping/upkeep-schedule',
                    'module_key' => 'upkeep_schedule_view',
                    'icon' => 'fas fa-fw fa-calendar-check',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['housekeeping/upkeep-schedule*']
                ],
                [
                    'text'=> 'Komplain',
                    'url' => '/housekeeping/complaint',
                    'module_key' => 'housekeeping_complaint_view',
                    'icon' => 'fas fa-fw fa-headset',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'active' => ['housekeeping/complaint*']
                ],
                [
                    'text'    => 'Laporan',
                    'icon'    => 'fas fa-fw fa-file-alt',
                    'is_submenu' => 'true',
                    'submenu_level' => '1',
                    'module_key' => [
                        'housekeeping_attendance_report_view',
                        'incident_report_view',
                    ],
                    'submenu' => [
                        [
                            'text' => 'Kehadiran',
                            'url' => '/housekeeping/attendance-report',
                            'module_key' => 'housekeeping_attendance_report_view',
                            'icon' => 'fas fa-fw fa-user-check',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/attendance-report*']
                        ],
                        [
                            'text' => 'Kejadian',
                            'url' => '/housekeeping/incident-report',
                            'module_key' => 'incident_report_view',
                            'icon' => 'fas fa-fw fa-exclamation-triangle',
                            'is_submenu' => 'true',
                            'submenu_level' => '2',
                            'active' => ['housekeeping/incident-report*']
                        ],
                    ],
                ],        
            ]
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'Datatables' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    |
    | Here we change the IFrame mode configuration. Note these changes will
    | only apply to the view that extends and enable the IFrame mode.
    |
    | For detailed instructions you can look the iframe mode section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/IFrame-Mode-Configuration
    |
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Livewire support.
    |
    | For detailed instructions you can look the livewire here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'livewire' => false,
];
