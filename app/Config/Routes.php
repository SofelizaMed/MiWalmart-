<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('movimientos', 'MovimientosStockController::verMovimientos');
$routes->get('movimientos/formularioNuevo', 'MovimientosStockController::formularioNuevoMovimiento');
$routes->post('movimientos/guardar', 'MovimientosStockController::guardarMovimiento');
$routes->get('movimientos/eliminar/(:num)', 'MovimientosStockController::eliminarMovimiento/$1');
$routes->get('movimientos/editar/(:num)', 'MovimientosStockController::localizarMovimiento/$1');
$routes->post('movimientos/modificar', 'MovimientosStockController::modificarMovimiento');
$routes->get('movimientos/buscar', 'MovimientosStockController::buscarMovimiento');

$routes->get('clientes', 'ClientesController::verClientes');
$routes->get('clientes/formularioNuevo', 'ClientesController::formularioNuevoCliente');
$routes->post('clientes/guardar', 'ClientesController::guardarCliente');
$routes->get('clientes/eliminar/(:num)', 'ClientesController::eliminarCliente/$1');
$routes->get('clientes/editar/(:num)', 'ClientesController::localizarCliente/$1');
$routes->post('clientes/modificar', 'ClientesController::modificarCliente');
$routes->get('clientes/buscar', 'ClientesController::buscarCliente');

$routes->get('ventas', 'VentasController::verVentas');
$routes->get('ventas/formularioNuevo', 'VentasController::formularioNuevaVenta');
$routes->post('ventas/guardar', 'VentasController::guardarVenta');
$routes->get('ventas/eliminar/(:num)', 'VentasController::eliminarVenta/$1');
$routes->get('ventas/editar/(:num)', 'VentasController::localizarVenta/$1');
$routes->post('ventas/modificar', 'VentasController::modificarVenta');
$routes->get('ventas/buscar', 'VentasController::buscarVenta');

