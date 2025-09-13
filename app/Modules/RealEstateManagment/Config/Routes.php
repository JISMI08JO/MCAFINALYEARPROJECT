<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

#Email 
$routes->get('Email', 'App\Modules\RealEstateManagment\Controllers\Email::index');

#Dashboard
 $routes->get('card/(:any)/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::member/$1/$2');
$routes->get('generate_vcf/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::generate_vcf/$1');
$routes->get('generate_whatsapp/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::generate_whatsapp/$1');

$routes->get('Dashboard', 'App\Modules\RealEstateManagment\Controllers\Dashboard::getIndex');
#vcard
$routes->get('Rcard', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::getIndex');
$routes->get('RealEstate', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::getIndex');

$routes->get('Rcard/Form', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::getVcardForm');
$routes->get('Rcard/EditForm/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::getVcardForm/$1');
$routes->post('Rcard/AddVcard', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::add_vcard');
$routes->post('Rcard/DeleteType/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::delete_type/$1');
$routes->get('Rcard/Delete/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::dtype/$1');
$routes->get('Rcard/download/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::downloadVcard/$1');
$routes->get('Rcard/upload/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::Upload/$1');
$routes->post('Rcard/saveUploadForm', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::saveUploadForm');
$routes->post('Rcard/saveUploadImage/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::saveUploadImage/$1');
$routes->post('Rcard/saveAboutUs', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::saveAboutUs');
$routes->get('Rcard/getAboutUs/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::getAboutUs/$1');
$routes->get('Rcard/getWhyUsForm/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::getWhyUsForm/$1');
$routes->post('Rcard/whyus', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::saveWhyus');
$routes->get('Rcard/socialMediaForm/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::socialMediaForm/$1');
$routes->post('Rcard/saveSocialMedia', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::saveSocialMedia');
$routes->get('Rcard/Details/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::getDetails/$1');

$routes->get('Ongoing_projects/(:any)', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::getIndex/$1');
$routes->get('Ongoing_project_Form/(:any)', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::getOngoingForm/$1');
$routes->post('Ongoing_projects/Add', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::add_project');
$routes->get('Ongoing/EditOngoingForm/(:any)/(:any)', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::EditOngoingForm/$1/$2');
$routes->get('upload/(:any)/', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::Upload_image/$1');
$routes->post('Upload/saveForm/(:any)', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::saveForm/$1');
$routes->post('Upload/saveFileForm', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::saveUploadForm');
$routes->get('Ongoing/Delete_form/(:any)', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::getDelete/$1');
$routes->post('Ongoing/Delete', 'App\Modules\RealEstateManagment\Controllers\Ongoing_project::delete');

$routes->get('Completed_projects/(:any)', 'App\Modules\RealEstateManagment\Controllers\Completed_project::getIndex/$1');
$routes->get('Completed_project_Form/(:any)', 'App\Modules\RealEstateManagment\Controllers\Completed_project::getCompletedForm/$1');
$routes->post('Completed_projects/addProject', 'App\Modules\RealEstateManagment\Controllers\Completed_project::add_completedproject');
$routes->get('Completed/EditCompletedForm/(:any)/(:any)', 'App\Modules\RealEstateManagment\Controllers\Completed_project::EditCompletedForm/$1/$2');
$routes->get('imageUpload/(:any)/', 'App\Modules\RealEstateManagment\Controllers\Completed_project::image/$1');
$routes->post('Upload/saveImagesForm/(:any)', 'App\Modules\RealEstateManagment\Controllers\Completed_project::saveImagesForm/$1');
$routes->post('Upload/saveFile', 'App\Modules\RealEstateManagment\Controllers\Completed_project::saveFile');
$routes->get('Completed/DeleteForm/(:any)', 'App\Modules\RealEstateManagment\Controllers\Completed_project::DeleteForm/$1');
$routes->post('Completed/Delete', 'App\Modules\RealEstateManagment\Controllers\Completed_project::deleteRecord');

$routes->get('Rcard/generator/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::generator/$1');

#QR
$routes->get('Rcard/downloadqr/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::downloadQRCode/$1');
$routes->get('Rcard/downloadqrWeb/(:any)', 'App\Modules\RealEstateManagment\Controllers\Vcard_generator::downloadQRCodeWeb/$1');

