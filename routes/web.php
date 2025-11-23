<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () {
    return "Lumen API – Luas Lingkaran";
});

$router->group(['prefix' => 'api'], function () use ($router) {
    $router->post('luas-lingkaran', 'AreaController@calculate');
});
