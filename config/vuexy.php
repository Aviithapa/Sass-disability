<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    */

    'title' => 'Disability Management Software',
    'title_prefix' => '',
    'title_postfix' => '- AD Facility',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    */

    'use_ico_only' => true,
    'use_full_favicon' => false,
    /*


    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    */

    'logo' => '<b class="logo-text-color">AD Facility</b>Nepal',
    'logo_img' => 'vendor/img/logo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_nav_full' => false,
    'logo_img_alt' => 'AD Facility',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    */

    'use_route_url' => false,
    'dashboard_url' => false,
    'logout_url' => '/logout',
    'login_url' => '/login',
    'register_url' => false,
    'password_reset_url' => '/forgot-password',
    'password_email_url' => '/forgot-password',
    'profile_url' => true,

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    */

    'menu' => [
        [
            'text' => 'dashboard',
            'icon' => 'home',
            'active' => 'dashboard',
            'route' => 'dashboard',
        ],
        [
            'text' => 'customers',
            'icon' => 'users',
            'can' => 'view_customers',
            'active' => ['dashboard.customers.*'],
            'route' => 'dashboard.customers.index',
        ],

        ['header' => 'disability.identity_details', 'can' => 'view_disability_applicants'],

        [
            'text' => 'disability.details',
            'icon' => 'user',
            'can' => 'view_disable_applicants',
            'active' => ['dashboard.disability.applicant.*'],
            'route' => 'dashboard.disability.applicant.index',
        ],
        [
            'text' => 'disability.type',
            'icon' => 'list',
            'active' => ['dashboard.disability.type'],
            'can' => 'view_disable_type',
            'route' => 'dashboard.disability.type',
        ],
        [
            'text' => 'disability.group',
            'icon' => 'users', // group of people
            'can' => 'view_disable_group',
            'active' => ['dashboard.disability.group'],
            'route' => 'dashboard.disability.group',
        ],

        ['header' => 'admin.settings', 'can' => 'view_profile'],
        [
            'text' => 'provinces',
            'icon' => 'map',
            'can' => 'view_provinces',
            'active' => ['dashboard.province'],
            'route' => 'dashboard.province',
        ],
        [
            'text' => 'districts',
            'icon' => 'map-pin',
            'can' => 'view_districts',
            'active' => ['dashboard.district'],
            'route' => 'dashboard.district',
        ],
        [
            'text' => 'municipalities',
            'icon' => 'home',
            'can' => 'view_municipalities',
            'active' => ['dashboard.municipality'],
            'route' => 'dashboard.municipality',
        ],
        [
            'text' => 'wards',
            'icon' => 'grid',
            'can' => 'view_wards',
            'active' => ['dashboard.ward'],
            'route' => 'dashboard.ward',
        ],
        [
            'text'   => 'users',
            'icon'   => 'user',
            'can'    => 'view_users',
            'active' => ['dashboard.users.*'],
            'route'  => 'dashboard.users.index',
        ],
        [
            'text'   => 'roles',
            'icon'   => 'user-check',
            'can'    => 'view_roles',
            'active' => ['dashboard.role'],
            'route'  => 'dashboard.role',
        ],
    ],
];
