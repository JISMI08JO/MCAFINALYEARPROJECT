<?php

namespace App\Modules\StandardManagement\Controllers;

use CodeIgniter\Controller;
require_once APPPATH . 'ThirdParty/phpqrcode/qrlib.php'; // Ensure you're loading phpqrcode

class VQR extends Controller
{
    public function getGenerate($form_values)
{
    // Extract form values
    $name_up = strtolower(str_replace(' ', '-', $form_values['name']));
    $org_name_up = strtolower(str_replace(' ', '-', $form_values['org_name']));
    $name = $form_values['name'];
    $org_name = $form_values['org_name'];
    $phone = $form_values['phone'];
    // $mob_no = $form_values['mob_no'];
    $email = $form_values['email'];
    $website = $form_values['website'];
    $address = $form_values['address'];
    $designation = $form_values['designation'];
    $sector = $form_values['sector'];
  
    $Standard = "http://localhost/ezycrd-tool/standard/" . $org_name_up . "/" . $name_up;
    $qrCodePath = WRITEPATH . 'uploads/QR/' . $name . '.png';
    helper(['filesystem']);
    if (!is_dir(WRITEPATH . 'uploads/QR/')) {
        mkdir(WRITEPATH . 'uploads/QR/', 0777, true);
    }

    $errorCorrectionLevel = 'H';
    $matrixPointSize = 3; 

    \QRcode::png($Standard, $qrCodePath, $errorCorrectionLevel, $matrixPointSize, 2);

    return 'QR code generated and saved successfully!';
}

}
