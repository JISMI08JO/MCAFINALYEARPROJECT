<?php
namespace App\Modules\RealEstateManagment\Libraries;
use Config\App;
use Config\Session;
use App\Modules\RealEstateManagment\Helpers;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
class Generator {
    

    function __construct(){
        // $this->request = $request;
       
    }
function replacePlaceholders($templatePath, $outputPath, $placeholders) {
    $content = file_get_contents($templatePath);

    foreach ($placeholders as $placeholder => $value) {
        $content = str_replace("{{$placeholder}}", $value, $content);
    }

    file_put_contents($outputPath, $content);
    echo "Successful<br>";
}
}