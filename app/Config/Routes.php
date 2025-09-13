<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Load the system's routing file first, so that the app and ENVIRONMENT can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes = \CodeIgniter\Config\Services::routes();

// Default route
// $routes->get('/', 'App\Modules\RealEstateManagment\Controllers\Login::index');
$routes->get('/', 'App\Modules\UserManagement\Controllers\Login::index');
$routes->get('/', 'App\Modules\StandardManagement\Controllers\Login::index');

// Include module-specific routes
if (file_exists(APPPATH . 'Modules/UserManagement/Config/Routes.php')) {
    require APPPATH . 'Modules/UserManagement/Config/Routes.php';
}

if (file_exists(APPPATH . 'Modules/StandardManagement/Config/Routes.php')) {
    require APPPATH . 'Modules/StandardManagement/Config/Routes.php';
}

if (file_exists(APPPATH . 'Modules/RealEstateManagment/Config/Routes.php')) {
    require APPPATH . 'Modules/RealEstateManagment/Config/Routes.php';
}
// Include module-specific routes
// if (file_exists(APPPATH . 'Modules/User/Config/Routes.php')) {
//     require APPPATH . 'Modules/User/Config/Routes.php';
// }

// if (file_exists(APPPATH . 'Modules/Change_password/Config/Routes.php')) {
//     require APPPATH . 'Modules/Change_password/Config/Routes.php';
// }

// if (file_exists(APPPATH . 'Modules/ConfigSettings/Config/Routes.php')) {
//     require APPPATH . 'Modules/ConfigSettings/Config/Routes.php';
// }
