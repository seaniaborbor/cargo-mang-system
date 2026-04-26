<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::login');
$routes->get('/auth/login', 'Auth::login');
$routes->post('/auth/dologin', 'Auth::doLogin');
$routes->get('/auth/logout', 'Auth::logout');
$routes->get('/auth/profile', 'Auth::profile');
$routes->post('/auth/updateProfile', 'Auth::updateProfile');
$routes->post('/auth/changePassword', 'Auth::changePassword');
$routes->get('/dashboard/getStats', 'Dashboard::getStats');

$routes->get('/auth/forgotPassword', 'Auth::forgotPassword');
$routes->post('/auth/sendResetLink', 'Auth::sendResetLink');
$routes->get('/auth/resetPassword/(:any)', 'Auth::resetPassword/$1');
$routes->post('/auth/updatePassword', 'Auth::updatePassword');

$routes->get('/dashboard', 'Dashboard::index');

// User management routes (admin only)
$routes->get('/users', 'Users::index');
$routes->get('/users/create', 'Users::create');
$routes->post('/users/store', 'Users::store');
$routes->get('/users/edit/(:num)', 'Users::edit/$1');
$routes->post('/users/update/(:num)', 'Users::update/$1');
$routes->get('/users/delete/(:num)', 'Users::delete/$1');

$routes->post('/auth/uploadProfilePicture', 'Auth::uploadProfilePicture');
$routes->get('/auth/removeProfilePicture', 'Auth::removeProfilePicture');

// Container routes
$routes->get('/containers', 'Containers::index');
$routes->get('/containers/create', 'Containers::create');
$routes->post('/containers/store', 'Containers::store');
$routes->get('/containers/view/(:num)', 'Containers::view/$1');
$routes->get('/containers/edit/(:num)', 'Containers::edit/$1');
$routes->post('/containers/update/(:num)', 'Containers::update/$1');
$routes->post('/containers/updateStatus/(:num)', 'Containers::updateStatus/$1');
$routes->get('/containers/delete/(:num)', 'Containers::delete/$1');
$routes->get('/containers/json', 'Containers::getContainersJson');
$routes->get('/containers/print/(:num)', 'Containers::printView/$1');

// Customer routes
$routes->get('/customers', 'Customers::index');
$routes->get('/customers/create', 'Customers::create');
$routes->post('/customers/store', 'Customers::store');
$routes->get('/customers/view/(:num)', 'Customers::view/$1');
$routes->get('/customers/edit/(:num)', 'Customers::edit/$1');
$routes->post('/customers/update/(:num)', 'Customers::update/$1');
$routes->get('/customers/delete/(:num)', 'Customers::delete/$1');
$routes->get('/customers/json', 'Customers::getCustomersJson');

// Cargo routes
$routes->get('/cargo', 'Cargo::index');
$routes->get('/cargo/add/(:num)', 'Cargo::add/$1');
$routes->post('/cargo/store', 'Cargo::store');
$routes->get('/cargo/edit/(:num)', 'Cargo::edit/$1');
$routes->post('/cargo/update/(:num)', 'Cargo::update/$1');
$routes->get('/cargo/delete/(:num)', 'Cargo::delete/$1');
$routes->post('/cargo/updateStatus/(:num)', 'Cargo::updateStatus/$1');
$routes->get('/cargo/getPricing/(:num)', 'Cargo::getPricing/$1');
$routes->get('/cargo/show/(:num)', 'Cargo::show/$1');
$routes->get('cargo/getReceipt/(:num)', 'Cargo::getReceipt/$1');

// Payment routes
$routes->get('/payments', 'Payments::index');
$routes->get('/payments/create', 'Payments::create');
$routes->get('/payments/create/(:num)', 'Payments::create/$1');
$routes->post('/payments/store', 'Payments::store');
$routes->get('/payments/edit/(:num)', 'Payments::edit/$1');
$routes->post('/payments/update/(:num)', 'Payments::update/$1');
$routes->get('/payments/delete/(:num)', 'Payments::delete/$1');
$routes->get('/payments/receipt/(:num)', 'Payments::receipt/$1');
$routes->get('/payments/getUnpaidCargos', 'Payments::getUnpaidCargos');

// Report routes
$routes->get('/reports', 'Reports::index');
$routes->get('/reports/revenue', 'Reports::revenue');
$routes->get('/reports/containers', 'Reports::containers');
$routes->get('/reports/customers', 'Reports::customers');
$routes->get('/reports/payments', 'Reports::payments');
$routes->get('/reports/export/(:any)', 'Reports::exportExcel/$1');

$routes->get('/settings', 'Settings::index');
$routes->post('/settings/update', 'Settings::update');
$routes->get('/settings/backup', 'Settings::backup');
$routes->post('/settings/testApi', 'Settings::testApi');


// Activity Log routes (admin only)
$routes->get('/activity', 'ActivityLog::index');
$routes->post('/activity/clear', 'ActivityLog::clear');

$routes->get('/guide', 'Guide::index');
$routes->post('/guide/getHelp', 'Guide::getHelp');