<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

$dummyUsers = [
    [
        'id'      => 1,
        'name'    => 'Sumatrana',
        'email'   => 'sumatrana@gmail.com',
        'address' => 'Padang',
        'gender'  => 'Laki-laki',
    ],
    [
        'id'      => 2,
        'name'    => 'Jawarianto',
        'email'   => 'jawarianto@gmail.com',
        'address' => 'Cimahi',
        'gender'  => 'Laki-laki',
    ],
    [
        'id'      => 3,
        'name'    => 'Kalimantanio',
        'email'   => 'kalimantanio@gmail.com',
        'address' => 'Samarinda',
        'gender'  => 'Laki-laki',
    ],
    [
        'id'      => 4,
        'name'    => 'Sulawesiani',
        'email'   => 'sulawesiani@gmail.com',
        'address' => 'Makasar',
        'gender'  => 'Perempuan',
    ],
    [
        'id'      => 5,
        'name'    => 'Papuani',
        'email'   => 'papuani@gmail.com',
        'address' => 'Jayapura',
        'gender'  => 'Perempuan',
    ],
];

// Status service
$router->get('/', function () {
    return response()->json([
        'service_name' => 'PHP Service App',
        'status'       => 'Running',
    ]);
});

// Dummy users
$router->get('/users', function () use ($dummyUsers) {
    return response()->json($dummyUsers);
});

$router->get('/users/{userId}', function ($userId) use ($dummyUsers) {
    foreach ($dummyUsers as $user) {
        if ((int) $user['id'] === (int) $userId) {
            return response()->json($user);
        }
    }

    return response()->json([
        'message' => 'User tidak ditemukan',
    ], 404);
});

// Authentication
$router->group(['prefix' => 'auth'], function () use ($router) {
    $router->post('/register', 'AuthController@register');
    $router->post('/login', 'AuthController@login');
});

// Public endpoints
$router->get('/public/posts', 'PublicController\PostsController@index');
$router->get('/public/post/{id}', 'PublicController\PostsController@show');
$router->get('/public/post/{id}/comments', 'CommentsController@indexByPost');
$router->get('/public/users/{id}/profile', 'ProfilesController@show');

// Authenticated JWT endpoints
$router->group(['middleware' => 'auth'], function () use ($router) {
    // Posts
    $router->get('/posts', 'PostsController@index');
    $router->post('/posts', 'PostsController@store');
    $router->post('/post', 'PostsController@store');
    $router->get('/posts/{id}', 'PostsController@show');
    $router->get('/post/{id}', 'PostsController@show');
    $router->put('/posts/{id}', 'PostsController@update');
    $router->delete('/posts/{id}', 'PostsController@destroy');

    // Comments
    $router->post('/posts/{id}/comments', 'CommentsController@store');

    // Profile
    $router->post('/profiles', 'ProfilesController@store');
    $router->post('/profile', 'ProfilesController@upsert');
});

// profile routing
$router->get('/profile/{userId}', 'ProfilesController@show');
$router->get('/profile/image/{imageName}', 'ProfilesController@image');

// post image routing
$router->get('/post/image/{imageName}', 'PostsController@image');
$router->get('/posts/image/{imageName}', 'PostsController@image');