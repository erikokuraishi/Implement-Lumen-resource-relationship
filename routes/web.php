<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// authentication
$router->group(['prefix' => 'auth'], function () use ($router) {
    $router->post('/register', 'AuthController@register');
    $router->post('/login', 'AuthController@login');
});

// Public (tanpa login): reader bisa lihat post & memberi comment
$router->get('/public/posts', 'Public\PostsController@index');
$router->get('/public/post/{id}', 'Public\PostsController@show');
$router->post('/public/posts', 'Public\PostsController@create');

// Product
$router->get('/products', 'ProductsController@index');
$router->post('/products', 'ProductsController@store');
$router->get('/product/{id}', 'ProductsController@show');
$router->put('/product/{id}', 'ProductsController@update');
$router->delete('/product/{id}', 'ProductsController@destroy');

// Route yang wajib login
$router->group(['middleware' => ['auth']], function () use ($router) {
    $router->delete('/auth/logout', 'AuthController@logout');

    // Post (otorisasi lewat Gate di PostsController: admin & editor)
    $router->get('/posts', 'PostsController@index');
    $router->post('/posts', 'PostsController@store');
    $router->get('/post/{id}', 'PostsController@show');
    $router->put('/post/{id}', 'PostsController@update');
    $router->delete('/post/{id}', 'PostsController@destroy');

    // Notes
    $router->get('/notes', 'NotesController@index');
    $router->post('/notes', 'NotesController@store');
    $router->get('/note/{id}', 'NotesController@show');
    $router->put('/note/{id}', 'NotesController@update');
    $router->delete('/note/{id}', 'NotesController@destroy');
});
