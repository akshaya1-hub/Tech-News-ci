
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// TechNews routes
$routes->get('/news', 'News::index');
$routes->get('/news/view/(:num)', 'News::view/$1');
$routes->get('/news/add', 'News::add');
$routes->post('/news/save', 'News::save');

$routes->get('/news/manage', 'News::manage');

$routes->get('/news/edit/(:num)', 'News::edit/$1');
$routes->post('/news/update/(:num)', 'News::update/$1');
$routes->post('/news/delete/(:num)', 'News::delete/$1');
// Authentication routes
$routes->get('/signup', 'Auth::signup');
$routes->post('/register', 'Auth::register');

$routes->get('/login', 'Auth::login');
$routes->post('/authenticate', 'Auth::authenticate');

$routes->get('/logout', 'Auth::logout');
// Admin Dashboard
$routes->get('/admin/dashboard', 'Admin::dashboard');
// Subscribe route
$routes->post('/subscribe', 'News::subscribe');
$routes->get('/forgot-password', 'Auth::forgot');
$routes->post('/forgot-password', 'Auth::sendResetLink');
$routes->get('/reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('/reset-password', 'Auth::updatePassword');