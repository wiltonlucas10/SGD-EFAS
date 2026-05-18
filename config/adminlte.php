<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#61-title
    |
    */

    'title' => 'Sistema de Gestão de Discentes',
    'title_prefix' => 'SGD - ',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#62-favicon
    |
    */

    'use_ico_only' => true,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#63-logo
    |
    */

    'logo' => '<b>SGD - EFAS</b>',
    'logo_img' => 'img/brasao_sgd.png',
    'logo_img_class' => 'brand-image  elevation-0',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    // 'logo_img_alt' => 'SGD',

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#64-user-menu
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => true,
    'usermenu_desc' => true,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#65-layout
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,

    /*
    |--------------------------------------------------------------------------
    | Extra Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#66-classes
    |
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_header' => 'container-fluid',
    'classes_content' => 'container-fluid',
    'classes_sidebar' => 'sidebar-light-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-blue navbar-light',
    'classes_topnav_nav' => 'navbar-expand-md',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#67-sidebar
    |
    */

    'sidebar_mini' => true, //STI 2024
    'sidebar_collapse' => true,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_aacordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#68-control-sidebar-right-sidebar
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'light',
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
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#69-urls
    |
    */

    'use_route_url' => false,

    'dashboard_url' => 'home',

    'logout_url' => 'logout',

    'login_url' => 'login',

    // 'register_url' => 'register',

    // 'password_reset_url' => 'password/reset',

    // 'password_email_url' => 'password/email',

    'profile_url' => 'profile',

    /*
    |--------------------------------------------------------------------------
    | Laravel Mix
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Mix option for the admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#610-laravel-mix
    |
    */

    'enabled_laravel_mix' => false,

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#611-menu
    |
    */

    'menu' => [
        [
            'text' => 'Início',
            'url' => 'home',
            'icon' => 'fas fa-home',
        ],
        [
            'key' => 'menu-cfa',
            'text' => 'CFA',
            'url' => 'admin/pages',
            'icon' => 'fas fa-exclamation',
            'can' => 'read-fato',
            'submenu' => [
                [
                    'text' => 'Cadastrar',
                    'route'   => 'new-fato',
                    'can'  => 'create-fato',
                    'icon' => 'fas fa-plus'
                ],
                [
                    'text' => 'Listar',
                    'route' => 'fatos',
                    'can'  => 'read-fato',
                    'icon' => 'fas fa-clipboard-list'
                ],
                [
                    'text' => 'Validar Fatos Acadêmicos',
                    'route' => 'validar-fato',
                    'can'  => 'validar-fato',
                    'icon' => 'fas fa-check-double'
                ],
                // [
                //     'text' => 'Validar de todos os CAs',
                //     'route' => 'validar-fato-cas',
                //     'can'  => 'validar-fato-cas',
                //     'icon' => 'fas fa-check-double'
                // ],
                [
                    'text' => 'Lista de CFAs Abonadas',
                    'route' => 'lista-abonadas-aac',
                    'can'  => 'read-aac-abonadas',
                    'icon' => 'far fa-times-circle'
                ],
            ],
        ],
        
        [
            'text' => 'Discentes',
            'route' => 'lista-discentes',
            'icon' => 'fas fa-user-friends',
            'can' => 'read-discentes'
        ],
        [
            'icon' => 'fas fa-users',
            'text' => 'Pelotões',
            'route' => 'turmas',
            'can'  => 'ver-todas-turmas'
        ],
        [
            'text' => 'ACAc',
            'icon' => 'fas fa-clipboard',
            'can' => 'read-aac',
            'submenu' => [
                [
                    'icon' => 'fas fa-plus',
                    'text' => 'Cadastrar',
                    'route' => 'new-aac',
                    'can'  => 'create-aac'
                ],
                [
                    'icon' => 'fas fa-clipboard-list',
                    'text' => 'Listar',
                    'route' => 'aacs',
                    'can'  => 'read-aac'
                ],
                // [
                //     'text' => 'Abonar ACAc',
                //     'can'  => 'abonar-aac',
                //     'icon' => 'fas fa-times-circle',
                //     'route' => 'lista-devendo-aac'
                // ],
                [
                    'text' => 'Discentes c/ ACAc',
                    'can'  => 'read-aac',
                    'icon' => 'fas fa-file-pdf',
                    'route' => 'pdf-devendo-acac',
                    'target' => '_blank',
                ]

            ],
        ],
        [
            'text' => 'Viagens',
            'url' => 'admin/pages',
            'icon' => 'fas fa-map-marked-alt',
            'can' => 'viagem-acesso',
            'submenu' => [
                [
                  'text' => 'Listar',
                  'can' => 'validar-viagem',
                  'route' =>  'viagens',
                  'icon' => 'fas fa-folder-open'
                ],
                [
                  'text' => 'Validar viagens',
                  'can' => 'validar-viagem',
                  'route' =>  'validar-viagens',
                  'icon' => 'far fa-calendar-check'
                ],
                // [
                //   'text' => 'Validar todas as Viagens',
                //   'can' => 'validar-viagem',
                //   'route' =>  'validar-viagens-todas',
                //   'icon' => 'far fa-calendar-check'
                // ],
                [
                  'text' => 'Solicitar Viagem',
                  'can' => 'solicitar-viagem',
                  'route' =>  'new-viagem',
                  'icon' => 'fas fa-car-side'
                ],
                [
                  'text' => 'Minhas solicitações',
                  'can' => 'solicitar-viagem',
                  'route' =>  'viagens',
                  'icon' => 'fas fa-folder-open'
                ]
            ]
        ],
        [
            'text' => 'Relatórios',
            'key' => 'menu-relatorios',
            'icon' => 'fas fa-file-alt',
            'can' =>  'read-relatorios',
            'submenu' => [
                [
                  'text' => 'Painel Geral FA',
                  // 'can'   => 'relatorio-positivas',
                  'route' => 'relatorio-positivas',
                  'icon' => 'fa fa-list'
                ],
                [
                  'text' => 'Painel de Negativas',
                  // 'can'   => 'relatorio-positivas',
                  'route' => 'relatorio-negativas',
                  'icon' => 'fa fa-minus-circle'
                ],
                [
                  'text' => 'Fatos por discente',
                  // 'can'   => 'relatorio-fatos-discente',
                  'route' => 'relatorio-fatos-discente',
                  'icon'  => 'fa fa-address-card',
                ],
                [
                  'text' => 'CFAs por Sargentos',
                  'can' => 'relatorio-cfas-monitores',
                  'route' => 'relatorio-cfas-monitores',
                  'icon' => 'fa fa-address-book',
                ],
                [
                    'text' => 'Relatório de viagens',
                    'can' => 'viagem-acesso',
                    'route' => 'relatorio-viagens',
                    'icon' => 'fa fa-suitcase',
                ]
            ]
        ],
        [
            'text' => 'Atas',
            'icon' => 'fas fa-clipboard',
            'can' => 'read-ata',
            'submenu' => [
                [
                    'icon' => 'fas fa-plus',
                    'text' => 'Cadastrar',
                    'route' => 'new-ata',
                    'can' => 'create-ata'
                ],
                [
                    'icon' => 'fas fa-clipboard-list',
                    'text' => 'Listar',
                    'route' => 'atas',
                    'can' => 'read-ata'
                ]              
            ]
        ],
        [
            'text' => 'Área de atividade P3',
            'icon' => 'fas fa-user-cog',
            'can' => 'read-gde',
            'submenu' => [
                [
                    'text' => 'GDE',
                    'can' => 'gestao-gde',
                    'route' =>  'adpes',
                    'icon' => 'fas fa-chart-line'
                ],
                [
                  'text' => 'Avaliação de fatos',
                  'can' => 'avaliar-fatos-gde',
                  'route' =>  'avaliar-fatos-gde',
                  'icon' => 'fas fa-check'
                ],
            ]
        ],
        [
            'text' => 'Justiça e Disciplina',
            'icon' => 'fas fa-balance-scale',
            'can' => 'exportar-csv-justica',
            'submenu' => [
            
                [
                    'icon' => 'fas fa-download',
                    'text' => 'Gerar CSV',
                    'route' => 'gerar-csv-justica',
                    'can'  => 'exportar-csv-justica'
                ]               
            ]
       ],
       [
            'text' => 'Tutoriais',
           // 'can' => 'tutoriais',
            'route' => 'tutoriais',
            'icon' => 'fas fa-question'
        ],
        [
            'text' => 'Alterar Senha',
            'url' => 'home/settings',
            'icon' => 'fas fa-unlock-alt'
        ],
        [
            'text' => 'Sair',
            'route' => 'logoff',
            'icon' => 'fas fa-power-off',
            'key' => 'menu-logoff'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#612-menu-filters
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SubmenuFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For more detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/#613-plugins
    |
    */
// https://cdnjs.cloudflare.com/ajax/libs/bootstrap-switch/3.3.4/js/bootstrap-switch.min.js
    'plugins' => [
        [
            'name' => 'Bootstrap',
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/bootstrap-switch/3.3.4/js/bootstrap-switch.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/bootstrap-switch/3.3.4/css/bootstrap3/bootstrap-switch.min.css',
                ],
            ],
        ],
        [
            'name' => 'Datatables',
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
                [
                    'type' => 'json',
                    'asset' => true,
                    'location' => '//cdn.datatables.net/plug-ins/1.10.20/i18n/Portuguese-Brasil.json',
                ],

            ],
        ],
        [
            'name' => 'Select2',
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/bootstrap4-duallistbox/4.0.2/jquery.bootstrap-duallistbox.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/bootstrap4-duallistbox/4.0.2/bootstrap-duallistbox.min.css',
                ],
            ],
        ],
        [
            'name' => 'Chartjs',
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.bundle.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdn.jsdelivr.net/npm/chartjs-plugin-stacked100@0.7.1/src/index.min.js',
                ],
            ],
        ],
        [
            'name' => 'Sweetalert2',
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@10',
                ],
            ],
        ],
        [
            'name' => 'Pace',
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-simple.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
        [
            'name' => 'SummerNote',
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js',
                ],
            ],
        ]
    ],
];