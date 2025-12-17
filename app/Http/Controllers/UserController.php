<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $user = auth()->user();
        /* $get_functions_access_name = get_functions_access_name($user->role_id, 'users'); */

        $breadscrumb = [
            [
                'name' => __('Usuarios'),
                'url' => '/',
                'current' => false
            ], 
            [
                'name' => __('Lista de usuarios'),
                'url' => null, // No necesita URL porque es el elemento actual
                'current' => true
            ]
        ];

        // Convertimos el array en un objeto para facilitar su uso en Blade
        $breadscrumb = json_decode(json_encode($breadscrumb));

        return view('users.index', [
            'title_page' => "Lista de usuarios",
            'breadscrumb' => $breadscrumb,
            /* 'get_functions_access_name' => $get_functions_access_name, */
        ]);
    }

    public function create()
    {
        $user = auth()->user();
        /* $get_functions_access_name = get_functions_access_name($user->role_id, 'users'); */

        $breadscrumb = [
            [
                'name' => __('Usuarios'),
                'url' => '/user_list',
                'current' => false
            ], [
                'name' => __('Nuevo usuario'),
                'current' => true
            ]
        ];

        // Convertimos el array en un objeto para facilitar su uso en Blade
        $breadscrumb = json_decode(json_encode($breadscrumb));

        return view('users.create', [
            'title_page' => "Nuevo usuario",
            'breadscrumb' => $breadscrumb/* ,
            'get_functions_access_name' => $get_functions_access_name, */
        ]);
    }

    public function edit(Request $request, $uuid)
    {
        $user = auth()->user();
        /* $get_functions_access_name = get_functions_access_name($user->role_id, 'users'); */

        $breadscrumb = [
            [
                'name' => __('Usuarios'),
                'url' => '/user_list',
                'current' => false
            ], [
                'name' => __('Editar Usuario'),
                'current' => true
            ]
        ];

        // Convertimos el array en un objeto para facilitar su uso en Blade
        $breadscrumb = json_decode(json_encode($breadscrumb));

        return view('users.edit', [
            'title_page' => "Editar Usuario",
            'breadscrumb' => $breadscrumb,
            /* 'get_functions_access_name' => $get_functions_access_name, */
            'uuid' => $uuid
        ]);
    }

    public function show(Request $request, $uuid)
    {
        $user = auth()->user();
        /* $get_functions_access_name = get_functions_access_name($user->role_id, 'users'); */

        $breadscrumb = [
            [
                'name' => __('Usuarios'),
                'url' => '/user_list',
                'current' => false
            ], [
                'name' => __('Cliente'),
                'current' => true
            ]
        ];

        // Convertimos el array en un objeto para facilitar su uso en Blade
        $breadscrumb = json_decode(json_encode($breadscrumb));

        return view('users.show', [
            'title_page' => "Cliente",
            'breadscrumb' => $breadscrumb,
            /* 'get_functions_access_name' => $get_functions_access_name, */
            'uuid' => $uuid,
            'admin_role' => $user->role_id
        ]);
    }
}
