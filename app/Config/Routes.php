<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Login::index');
$routes->post('autenticar', 'Login::autenticar'); // El form debe apuntar aquí
$routes->get('dashboard', 'Home::index');      // Esta es la página de bienvenida

$routes->get('salir', 'Login::salir');
$routes->get('productos', 'Productos::index'); // Listado de productos
$routes->post('productos/guardar', 'Productos::guardar');
// El (:num) es un comodín que captura el ID de la URL
$routes->get('productos/eliminar/(:num)', 'Productos::eliminar/$1');
$routes->post('productos/editar', 'Productos::editar');

$routes->get('clientes', 'Clientes::index');
$routes->post('clientes/guardar', 'Clientes::guardar');
$routes->get('clientes/eliminar/(:num)', 'Clientes::eliminar/$1');
$routes->get('ventas', 'Ventas::index');
$routes->post('ventas/guardar', 'Ventas::guardar');
$routes->get('ventas/historial', 'Ventas::historial');
$routes->get('usuarios', 'Usuarios::index');
$routes->post('usuarios/guardar', 'Usuarios::guardar');
$routes->get('usuarios/eliminar/(:num)', 'Usuarios::eliminar/$1');
$routes->get('reportes/pdf', 'Reportes::pdf');
$routes->get('reportes/excel', 'Reportes::excel');