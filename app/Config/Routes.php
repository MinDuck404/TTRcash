<?php

//e tự tạo route restapi để có được endpoint có dạng,

//admin/system-settings

$routes->group('admin', function ($routes) {
    $routes->resource('system-settings', ['controller' => 'Admin\SystemSettingController']);
});

$routes->group('admin', function ($routes) {
    $routes->resource('email-histories', ['controller' => 'Admin\EmailHistoryController']);
});

$routes->post('admin/login', 'AuthController::login');