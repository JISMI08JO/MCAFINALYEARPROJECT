<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->post('Login/manageOTP', 'App\Modules\StandardManagement\Controllers\Login::manageOTP');
$routes->get('Login/viewOtpForm/(:any)/(:any)', 'App\Modules\StandardManagement\Controllers\Login::viewOtpForm/$1/$2');
// $routes->get('Login/sendOTPR', 'App\Modules\StandardManagement\Controllers\Login::sendOTPR');
$routes->get('Login/regenerateOTP/(:any)', 'App\Modules\StandardManagement\Controllers\Login::regenerateOTP/$1');

$routes->post('Login/LoginToSystem', 'App\Modules\StandardManagement\Controllers\Login::postLoginToSystem');
$routes->get('Login/ForgotPasswordForm', 'App\Modules\StandardManagement\Controllers\Login::getForgotPasswordForm');
$routes->post('Login/ForgotPwd', 'App\Modules\StandardManagement\Controllers\Login::postForgotPwd');
$routes->get('Login/ResetPwd', 'App\Modules\StandardManagement\Controllers\Login::getResetPwd');
$routes->post('Login/ResetUserPwd', 'App\Modules\StandardManagement\Controllers\Login::postResetUserPwd');
$routes->get('Login/Logout', 'App\Modules\StandardManagement\Controllers\Login::Logout');


// change pass 
$routes->get('change_password', 'App\Modules\StandardManagement\Controllers\Change_password::getIndex');
$routes->match(['get', 'post'], 'Change_password/reset_user_pwd', 'App\Modules\StandardManagement\Controllers\Change_password::reset_user_pwd');
$routes->get('change_password/oldPassValidation', 'App\Modules\StandardManagement\Controllers\Change_password::oldPassValidation');
$routes->get('change_password/set_record_per_page', 'App\Modules\StandardManagement\Controllers\Change_password::set_record_per_page');

// ConfigSettings
$routes->get('ConfigSettings', 'App\Modules\StandardManagement\Controllers\ConfigSettings::getIndex');
$routes->get('ConfigSettings/ConfigSettingsForm', 'App\Modules\StandardManagement\Controllers\ConfigSettings::ConfigSettingsForm');
$routes->post('ConfigSettings/SubmitConfigSettings', 'App\Modules\StandardManagement\Controllers\ConfigSettings::SubmitConfigSettings');
$routes->get('ConfigSettings/SetRecordPerPage', 'App\Modules\StandardManagement\Controllers\ConfigSettings::SetRecordPerPage');

// User
$routes->get('User', 'App\Modules\StandardManagement\Controllers\User::getIndex');
$routes->get('User/form', 'App\Modules\StandardManagement\Controllers\User::view_project_form');
$routes->get('User/user_details/(:any)', 'App\Modules\StandardManagement\Controllers\User::user_details/$1');
$routes->get('User/user_search_topic', 'App\Modules\StandardManagement\Controllers\User::user_search_topic');
$routes->get('User/user_search_by_all', 'App\Modules\StandardManagement\Controllers\User::user_search_by_all');
$routes->get('User/Export', 'App\Modules\StandardManagement\Controllers\User::Export');

#Email 
$routes->get('Email', 'App\Modules\StandardManagement\Controllers\Email::index');

#Dashboard

$routes->get('Dashboard', 'App\Modules\StandardManagement\Controllers\Dashboard::getIndex');
#Standard
$routes->get('StandardCard', 'App\Modules\StandardManagement\Controllers\Contact_section::getIndex');
$routes->get('Standard/Form', 'App\Modules\StandardManagement\Controllers\Contact_section::getStandardForm');
$routes->get('Standard/EditForm/(:any)', 'App\Modules\StandardManagement\Controllers\Contact_section::getStandardForm/$1');
$routes->post('Standard/AddStandard', 'App\Modules\StandardManagement\Controllers\Contact_section::add_Standard');
$routes->post('Standard/DeleteType', 'App\Modules\StandardManagement\Controllers\Contact_section::delete_type');
$routes->get('Standard/download/(:any)', 'App\Modules\StandardManagement\Controllers\Contact_section::downloadStandard/$1');
$routes->get('Standard/upload/(:any)', 'App\Modules\StandardManagement\Controllers\Contact_section::Upload/$1');
$routes->post('Standard/saveUploadForm', 'App\Modules\StandardManagement\Controllers\Contact_section::saveUploadForm');
$routes->post('Standard/saveUploadImage/(:any)', 'App\Modules\StandardManagement\Controllers\Contact_section::saveUploadImage/$1');
$routes->post('Contact_section/SubmitImage/(:any)', 'App\Modules\StandardManagement\Controllers\Contact_section::submitImage/$1');


#About Us 
$routes->post('AboutUs/saveForm', 'App\Modules\StandardManagement\Controllers\AboutUs::saveAboutUs');
$routes->get('AboutUs/getAboutUs/(:any)', 'App\Modules\StandardManagement\Controllers\AboutUs::getAboutUs/$1');
$routes->post('AboutUs/SubmitImage/(:any)', 'App\Modules\StandardManagement\Controllers\AboutUs::submitImage/$1');
// $routes->get('Standard/getProductForm/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::getProductForm/$1');
// $routes->post('Standard/saveProductDetails', 'App\Modules\StandardManagement\Controllers\Standard_generator::saveProductDetails');
$routes->get('Standard/socialMediaForm/(:any)', 'App\Modules\StandardManagement\Controllers\Contact_section::socialMediaForm/$1');
$routes->post('Standard/saveSocialMedia', 'App\Modules\StandardManagement\Controllers\Contact_section::saveSocialMedia');
$routes->get('Standard/Details/(:any)', 'App\Modules\StandardManagement\Controllers\Contact_section::getDetails/$1');


#Product services
$routes->get('Standard/getProductForm/(:any)', 'App\Modules\StandardManagement\Controllers\Product_services::getProductForm/$1');
$routes->post('Standard/saveProductDetails', 'App\Modules\StandardManagement\Controllers\Product_services::saveProductServices');
$routes->post('Standard/saveIcon/(:any)', 'App\Modules\StandardManagement\Controllers\Product_services::submitIcon/$1');
$routes->post('product_services/saveUploadImage/(:any)', 'App\Modules\StandardManagement\Controllers\Product_services::submitImage/$1');

$routes->post('Standard/generator/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::generator/$1');


#QR
$routes->get('Standard/downloadqr/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::downloadWBQR/$1');


$routes->get('Standard/json/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::downloadJson/$1');
$routes->get('Standard/QT-QR/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::downloadQRQT/$1');
$routes->get('Standard/confirmation/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::getConfirmationForm/$1');
$routes->get('Standard/DeleteConfirmation/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::getDeleteForm/$1');
$routes->post('Standard/DeleteFile', 'App\Modules\StandardManagement\Controllers\Standard_generator::deleteFile');
$routes->get('Standard/DownloadFile/(:any)', 'App\Modules\StandardManagement\Controllers\Standard_generator::downloadFile/$1');

