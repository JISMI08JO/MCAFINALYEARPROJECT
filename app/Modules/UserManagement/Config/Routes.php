<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->post('Login/manageOTP', 'App\Modules\UserManagement\Controllers\Login::manageOTP');
$routes->get('Login/viewOtpForm/(:any)/(:any)', 'App\Modules\UserManagement\Controllers\Login::viewOtpForm/$1/$2');
// $routes->get('Login/sendOTPR', 'App\Modules\UserManagement\Controllers\Login::sendOTPR');
$routes->get('Login/regenerateOTP/(:any)', 'App\Modules\UserManagement\Controllers\Login::regenerateOTP/$1');

$routes->post('Login/LoginToSystem', 'App\Modules\UserManagement\Controllers\Login::postLoginToSystem');
$routes->get('Login/ForgotPasswordForm', 'App\Modules\UserManagement\Controllers\Login::getForgotPasswordForm');
$routes->post('Login/ForgotPwd', 'App\Modules\UserManagement\Controllers\Login::postForgotPwd');
$routes->get('Login/ResetPwd', 'App\Modules\UserManagement\Controllers\Login::getResetPwd');
$routes->post('Login/ResetUserPwd', 'App\Modules\UserManagement\Controllers\Login::postResetUserPwd');
$routes->get('Login/Logout', 'App\Modules\UserManagement\Controllers\Login::Logout');


// change pass 
$routes->get('change_password', 'App\Modules\UserManagement\Controllers\Change_password::getIndex');
$routes->match(['get', 'post'], 'Change_password/reset_user_pwd', 'App\Modules\UserManagement\Controllers\Change_password::reset_user_pwd');
$routes->get('change_password/oldPassValidation', 'App\Modules\UserManagement\Controllers\Change_password::oldPassValidation');
$routes->get('change_password/set_record_per_page', 'App\Modules\UserManagement\Controllers\Change_password::set_record_per_page');

// ConfigSettings
$routes->get('ConfigSettings', 'App\Modules\UserManagement\Controllers\ConfigSettings::getIndex');
$routes->get('ConfigSettings/ConfigSettingsForm', 'App\Modules\UserManagement\Controllers\ConfigSettings::ConfigSettingsForm');
$routes->post('ConfigSettings/SubmitConfigSettings', 'App\Modules\UserManagement\Controllers\ConfigSettings::SubmitConfigSettings');
$routes->get('ConfigSettings/SetRecordPerPage', 'App\Modules\UserManagement\Controllers\ConfigSettings::SetRecordPerPage');

// User
$routes->get('User', 'App\Modules\UserManagement\Controllers\User::getIndex');
$routes->get('User/form', 'App\Modules\UserManagement\Controllers\User::view_project_form');
$routes->get('User/user_details/(:any)', 'App\Modules\UserManagement\Controllers\User::user_details/$1');
$routes->get('User/user_search_topic', 'App\Modules\UserManagement\Controllers\User::user_search_topic');
$routes->get('User/user_search_by_all', 'App\Modules\UserManagement\Controllers\User::user_search_by_all');
$routes->get('User/Export', 'App\Modules\UserManagement\Controllers\User::Export');

#Email 
$routes->get('Email', 'App\Modules\UserManagement\Controllers\Email::index');

#Dashboard

$routes->get('Dashboard', 'App\Modules\UserManagement\Controllers\Dashboard::getIndex');
#vcard
$routes->get('Vcard', 'App\Modules\UserManagement\Controllers\Vcard_generator::getIndex');
$routes->get('Vcard/Form', 'App\Modules\UserManagement\Controllers\Vcard_generator::getVcardForm');
$routes->get('Vcard/EditForm/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::getVcardForm/$1');
$routes->post('Vcard/AddVcard', 'App\Modules\UserManagement\Controllers\Vcard_generator::add_vcard');
$routes->post('Vcard/DeleteType', 'App\Modules\UserManagement\Controllers\Vcard_generator::delete_type');
$routes->get('Vcard/Delete/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::dtype/$1');
$routes->get('Vcard/download/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::downloadVcard/$1');
$routes->get('Vcard/upload/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::Upload/$1');
$routes->post('Vcard/saveUploadForm', 'App\Modules\UserManagement\Controllers\Vcard_generator::saveUploadForm');
$routes->post('Vcard/saveUploadImage/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::saveUploadImage/$1');
$routes->post('Vcard/saveAboutUs', 'App\Modules\UserManagement\Controllers\Vcard_generator::saveAboutUs');
$routes->get('Vcard/getAboutUs/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::getAboutUs/$1');
$routes->get('Vcard/getProductForm/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::getProductForm/$1');
$routes->post('Vcard/saveProductDetails', 'App\Modules\UserManagement\Controllers\Vcard_generator::saveProductDetails');
$routes->get('Vcard/socialMediaForm/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::socialMediaForm/$1');
$routes->post('Vcard/saveSocialMedia', 'App\Modules\UserManagement\Controllers\Vcard_generator::saveSocialMedia');
$routes->get('Vcard/Details/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::getDetails/$1');



$routes->post('Vcard/generator/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::generator/$1');
$routes->get('Vcard/preview/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::preview/$1');


#QR
$routes->get('Vcard/downloadqtqr/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::downloadQRQT/$1');

$routes->get('Vcard/downloadwbqr/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::downloadWBQR/$1');

$routes->post('Vcard/DeleteFile', 'App\Modules\UserManagement\Controllers\Vcard_generator::deleteFile');

$routes->get('Vcard/GenerateForm/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::generateform/$1');

#Download Folder 

$routes->get('Vcard/DownloadFile/(:any)', 'App\Modules\UserManagement\Controllers\Vcard_generator::downloadFile/$1');
