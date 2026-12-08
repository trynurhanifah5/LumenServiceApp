<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

// Data dummy pengguna
$users = [
    [
        "id"      => 1,
        "name"    => "Sumatrana",
        "email"   => "sumatrana@gmail.com",
        "address" => "Padang",
        "gender"  => "Laki-laki",
    ],
    [
        "id"      => 2,
        "name"    => "Jawarianto",
        "email"   => "jawarianto@gmail.com",
        "address" => "Cimahi",
        "gender"  => "Laki-laki",
    ],
    [
        "id"      => 3,
        "name"    => "Kalimantanio",
        "email"   => "kalimantanio@gmail.com",
        "address" => "Samarinda",
        "gender"  => "Laki-laki",
    ],
    [
        "id"      => 4,
        "name"    => "Sulawesiani",
        "email"   => "sulawesiani@gmail.com",
        "address" => "Makasar",
        "gender"  => "Perempuan",
    ],
    [
        "id"      => 5,
        "name"    => "Papuani",
        "email"   => "papuani@gmail.com",
        "address" => "Jayapura",
        "gender"  => "Perempuan",
    ],
];

// 0. Endpoint Root / (Cek Status Service)
$router->get('/', function () {
    return response()->json([
        "service_name" => "PHP Service App",
        "status"       => "Running",
    ]);
});

// 1. Endpoint GET /users (Menggunakan data dummy)
$router->get('/users', function () use ($users) {
    return response()->json($users);
});

// 2. Endpoint GET /users/{userId} (Menggunakan data dummy berdasarkan ID)
$router->get('/users/{userId}', function ($userId) use ($users) {
    foreach ($users as $user) {
        if ($user['id'] == $userId) {
            return response()->json($user);
        }
    }

    return response()->json([
        "message" => "User tidak ditemukan",
    ], 404);
});

// Authentication
$router->group(['prefix' => 'auth'], function () use ($router) {
    $router->post('/register', 'AuthController@register');
    $router->post('/login', 'AuthController@login');
});

// Public Posts & Comments (Tanpa middleware auth)
$router->get('/public/posts', 'PublicController\PostsController@index');
$router->get('/public/post/{id}', 'PublicController\PostsController@show');
$router->get('/public/post/{id}/comments', 'CommentsController@indexByPost');

// Public User Profile (One-to-One)
$router->get('/public/users/{id}/profile', 'ProfilesController@show');

// Authenticated Routes (JWT)
$router->group(['middleware' => 'auth'], function () use ($router) {
    // Posts
    $router->get('/posts', 'PostsController@index');
    $router->post('/posts', 'PostsController@store');
    $router->post('/post', 'PostsController@store');
    $router->get('/posts/{id}', 'PostsController@show');
    $router->get('/post/{id}', 'PostsController@show');
    $router->put('/posts/{id}', 'PostsController@update');
    $router->put('/post/{id}', 'PostsController@update');
    $router->delete('/posts/{id}', 'PostsController@destroy');
    $router->delete('/post/{id}', 'PostsController@destroy');

    // Comments (One-to-Many)
    $router->post('/posts/{id}/comments', 'CommentsController@store');

    // Profile (One-to-One)
    $router->post('/profile', 'ProfilesController@upsert');
});