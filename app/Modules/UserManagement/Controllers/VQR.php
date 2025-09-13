<?php

namespace App\Modules\UserManagement\Controllers;

use CodeIgniter\Controller;
require_once APPPATH . 'ThirdParty/phpqrcode/qrlib.php'; // Ensure you're loading phpqrcode

class VQR extends Controller
{
    public function getGenerate($form_values)
    {
        // array_print($form_values,true);
        // Extract form values
        $name = $form_values['name'];
        $org_name = $form_values['org_name'];
        $phone = $form_values['phone'];
        // $mob_no = $form_values['mob_no'];
        $email = $form_values['email'];
        $website = $form_values['website'];
        $address = $form_values['address'];
        $designation = $form_values['designation'];
        $sector = $form_values['sector'];
        // $sm_1 = $form_values['sm_1'];
        // $sm_2 = $form_values['sm_2'];
        // $sm_3 = $form_values['sm_3']; 
        // $sm_4 = $form_values['sm_4']; 
        // $sm_5 = $form_values['sm_5'];    
        // $sm_6 = $form_values['sm_6']; 


        // Prepare the vCard content
        $vCard = "BEGIN:VCARD\n";
        $vCard .= "VERSION:3.0\n";
        $vCard .= "FN:$name\n";
        $vCard .= "ORG:$org_name\n";
        $vCard .= "TITLE:$designation\n";
        $vCard .= "ADR:;;$address;;;;;\n";
        $vCard .= "TEL;TYPE=work:$phone\n";
        // $vCard .= "TEL;TYPE=cell:$mob_no\n";
        $vCard .= "EMAIL:$email\n";
        $vCard .= "URL;TYPE=WORK:$website\n";
        $vCard .= "NOTE:Sector - $sector\n";

        // $vCard .= "URL;TYPE=WORK:$sm_1\n";
        // $vCard .= "URL;TYPE=WORK:$sm_2\n";
        // $vCard .= "URL;TYPE=WORK:$sm_3\n";
        // $vCard .= "URL;TYPE=WORK:$sm_4\n";
        // $vCard .= "URL;TYPE=WORK:$sm_5\n";
        // $vCard .= "URL;TYPE=WORK:$sm_6\n";

        $vCard .= "END:VCARD";
        $qrCodePath = WRITEPATH . 'uploads/QR/' . $name . '.png';
        helper(['filesystem']);
        if (!is_dir(WRITEPATH . 'uploads/QR/')) {
            mkdir(WRITEPATH . 'uploads/QR/', 0777, true);
        }

        $errorCorrectionLevel = 'H';
        $matrixPointSize = 3;

        \QRcode::png($vCard, $qrCodePath, $errorCorrectionLevel, $matrixPointSize, 2);

        return 'QR code generated and saved successfully!';
    }

}
