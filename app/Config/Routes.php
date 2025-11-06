<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->options('(:any)', function() {
    header("Access-Control-Allow-Origin: *"); // Cambia '*' por el dominio de tu frontend si es necesario
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE, PATCH");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    header("Access-Control-Max-Age: 86400");
    exit;
});

// RUTAS PARA GESTIONAR DATOSD DE USUARIO
//$routes->get('login/(:any)', 'UserController::login/$1');
$routes->post('login', 'UserController::login');
$routes->post('insertUser', 'UserController::registerUser');
$routes->get('getAllUsers', 'UserController::getAllUsers');
$routes->get('getAllRoles', 'UserController::getAllRoles'); 
$routes->post('user/email', 'UserController::getUserEmail'); 
$routes->post('user/documento', 'UserController::getUserDocumento'); 
$routes->post('user/(:num)', 'UserController::update/$1');
$routes->options('userDelete/(:num)', 'OptionsController::options'); // esta ruta siempre debe ir, es requerido para que funcione el metodo delete
$routes->delete('userDelete/(:num)', 'UserController::delete/$1');


// FORMULARIO DE CURSOS, MANEJO DE DATOS 
$routes->get('cursos', 'CourseController::index');
$routes->get('cursos/(:num)', 'CourseController::show/$1');
$routes->post('cursos', 'CourseController::create');
$routes->post('cursos/(:num)', 'CourseController::update/$1');
$routes->options('cursos/(:num)', 'OptionsController::options'); // esta ruta siempre debe ir, es requerido para que funcione el metodo delete
$routes->delete('cursos/(:num)', 'CourseController::delete/$1');


// FORMULARIO DE CURSOS, MANEJO DE DATOS 
$routes->get('enrollment', 'EnrollmentController::index');
$routes->get('enrollment/(:num)', 'EnrollmentController::show/$1');
$routes->post('enrollment', 'EnrollmentController::create');
$routes->post('enrollment/(:num)', 'EnrollmentController::update/$1');
$routes->options('enrollment/(:num)', 'OptionsController::options'); // esta ruta siempre debe ir, es requerido para que funcione el metodo delete
$routes->delete('enrollment/(:num)', 'EnrollmentController::delete/$1');
$routes->get('enrollment/by-user/(:num)', 'EnrollmentController::getByUserId/$1');



