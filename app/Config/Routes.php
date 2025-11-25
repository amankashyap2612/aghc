<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
//$routes->get('default_controller', 'login');
//Customer Panel Routes
$routes->get('/product_detail/(:any)', 'Product_detail::index/$1');
$routes->post('/form/(:any)','Form::action_update/$1');
$routes->post('/feedback/(:any)','Feedback::action_update/$1');
//Admin Panel Routes
$routes->get('/crm_event', 'CrmMail::crm_event');
$routes->get('/catch_captcha', 'AdminHome::catch_captcha');
$routes->get('/web-admin', 'AdminHome::index');
$routes->get('/crm-login', 'CrmHome::index');
$routes->post("admin-login","Login::signin");
$routes->post("crmlogin","Login::crmsignin");
//event routes
$routes->get('event/(:any)','Event_Pages::view/$1'); 
$routes->get('hospitals/(:any)','Hospitals::view/$1'); 
$routes->get('specialties/(:any)','Specialties::view/$1'); 

$routes->group('',['filter'=>'CrmAuthCheck'], function($routes){
	$routes->get('/crm/user/user_access', 'Crm_user::view');
	$routes->post('/crm/client/(:any)', 'CrmClient::action_update/$1');
	$routes->post('/crm/expense/(:any)', 'CrmExpense::action_update/$1');
	$routes->post('/crm/user/(:any)', 'Crm_user::action_update/$1');
	$routes->match(["get","post"],'/crm/(:any)', 'Crm::view/$1');
});

$routes->group('',['filter'=>'AuthCheck'], function($routes){
    $routes->get('/web-admin/user/user_access', 'Admin_user::view');
    $routes->get('/web-admin/web_pages/addpage', 'Web_pages::addpage/$1');
	$routes->post('/web-admin/faq/(:any)', 'AdminFaq::action_update/$1');
	$routes->post('/web-admin/nav_bar/(:any)', 'AdminNavBar::action_update/$1');
	$routes->get('/web-admin/web_pages/editpage/(:any)', 'Web_pages::editpage/$1');
    $routes->post('/web-admin/user/(:any)', 'Admin_user::action_update/$1');
    $routes->post('/web-admin/form/(:any)', 'Form_contact::action_update/$1');
	$routes->post('/web-admin/settings/(:any)', 'Setting::action_update/$1');
	$routes->post('/web-admin/web_pages/(:any)', 'Web_pages::action_update/$1');
	$routes->post('/web-admin/products/(:any)', 'Products::action_update/$1');
	$routes->post('/web-admin/doctor/(:any)', 'Doctor::action_update/$1');
	$routes->post('/web-admin/hospitals/(:any)', 'Hospitals::action_update/$1');
	$routes->post('/web-admin/hospital_category/(:any)', 'HospitalCategory::action_update/$1');
	$routes->post('/web-admin/board_member/(:any)', 'Board_Member::action_update/$1');
	$routes->post('/web-admin/service/(:any)', 'Service::action_update/$1');
	$routes->post('/web-admin/logo/(:any)', 'Logo::action_update/$1');
	$routes->post('/web-admin/slider/(:any)', 'Slider::action_update/$1');
	$routes->post('/web-admin/events/(:any)', 'Event_Gallery::action_update/$1');
	$routes->post('/web-admin/news/(:any)', 'News_and_update::action_update/$1');
	$routes->post('/web-admin/gallery_images/(:any)', 'Gallery::action_update/$1');
	$routes->post('/web-admin/gallery_videos/(:any)','Videos::action_update/$1');
    $routes->match(["get","post"],'/web-admin/(:any)', 'Admin::view/$1');
});

$routes->get('/', 'Home::index');
$routes->get('/(:any)', 'Pages::view/$1');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
