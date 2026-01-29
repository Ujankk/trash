<?php

use Kastanaz\Lutility\Enums\SettingTypeEnum;

return [
    'permission' => [

        /*
        |--------------------------------------------------------------------------
        | Role
        |--------------------------------------------------------------------------
        |
        | This value contain the role configuration of the application. You can
        | determine value like model, level and many more configuration.
        |
        */

        'role' => [
            'model' => \Kastanaz\Lutility\Models\Role::class,
            'level' => [
                'superadmin' => 1,
                'admin' => 2,
                'user' => 3
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | Permission
        |--------------------------------------------------------------------------
        |
        | This value contain the permission configuration of the application.
        | determine value like model, list permission, and other config.
        |
        */

        'permission' => [
            'model' => \Kastanaz\Lutility\Models\Permission::class,
            'list' => [
                [
                    'name' => 'profile',
                    'alias' => 'Profile',
                    'actions' => ['read', 'update'],
                ],
                [
                    'name' => 'user',
                    'alias' => 'User',
                    'actions' => ['create', 'read', 'update', 'delete', 'restore', 'manage_all']
                ]
            ]
        ]
    ],

    'setting'  => [
        'upload_disk' => [
            'image' => 'public'
        ],

        'list' => [
            'site_name' => [SettingTypeEnum::String, env('APP_NAME', 'Laravel')],
            'site_logo' => [SettingTypeEnum::Image],
            'favicon' => [SettingTypeEnum::Image],
        ]
    ],

    'menu' => [
        'model' => \Kastanaz\Lutility\Models\Menu::class,

        'guards' => [
            'user' => \App\Models\User::class,
            // 'member' => \App\Models\Member::class,
        ],

        'list' => [
            'user' => [
                [
                    'name' => 'dashboard',
                    'alias' => 'Dashboard',
                    'icon' => 'bi bi-speedometer',
                    'route' => 'dashboard.index',
                ],
                [
                    'name' => 'website',
                    'alias' => 'Website',
                    'icon' => 'bi bi-globe',
                    'route' => 'website.index',
                ],
                [
                    'name' => 'post',
                    'alias' => 'Post',
                    'icon' => 'bi bi-newspaper',
                    'route' => 'post.index',
                ],
                [
                    'name' => 'widget',
                    'alias' => 'Widget',
                    'icon' => 'bi bi-plugin',
                    'route' => 'widget.index',
                ],
                [
                    'name' => 'plugin',
                    'alias' => 'Plugin',
                    'icon' => 'bi bi-plugin',
                    'route' => 'plugin.index',
                ],
                [
                    'name' => 'theme',
                    'alias' => 'Theme',
                    'icon' => 'bi bi-palette',
                    'route' => 'theme.index',
                ],
                [
                    'name' => 'keywords',
                    'alias' =>'Keywords',
                    'icon' => 'bi bi-palette',
                    'route' => 'keywords.index',
                ],
                [
                    'name' => 'schduler',
                    'alias' => 'Scheduler',
                    'icon' => 'bi bi-calendar',
                    'route' => 'scheduler.index',
                ],
                [
                    'name' => 'user',
                    'alias' => 'User',
                    'icon' => 'bi bi-person',
                    'route' => 'user.index',
                ],
                [
                    'name' => 'info-plugin',
                    'alias' => 'Plugin Info',
                    'icon' => 'bi bi-info-square',
                    'route' => 'info-plugin.index',
                ],
            ],
            // 'member' => [
            //     [
            //         'name' => 'dashboard',
            //         'alias' => 'Dashboard',
            //         'icon' => 'pi pi-fw pi-home',
            //         'route' => 'member.dashboard',
            //         'group' => 'Home'
            //     ],
            // ]
        ]
    ],
];
