<?php

namespace App\Modules\StandardManagement\Controllers;
use App\Modules\StandardManagement\Controllers\BaseController;
use App\Modules\StandardManagement\Models\Standard_generator_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\StandardManagement\Helpers;
use App\Modules\StandardManagement\Libraries\MA_Upload;
use App\Modules\StandardManagement\Libraries\MA_Email;
use App\Modules\StandardManagement\Models\SearchModel;
use App\Modules\StandardManagement\Libraries\SearchLibrary;
use App\Modules\StandardManagement\Libraries\HtmlToJpeg;
use App\Modules\StandardManagement\Libraries\Generator;
use App\Modules\StandardManagement\Controllers\VQR; // Import the VQR controller
use App\Modules\StandardManagement\Libraries\QueryEncrypt;
require_once APPPATH . 'ThirdParty/phpqrcode/qrlib.php'; 

/**
 * Class User
 *
 * Displays Fees list, add, edit fees.
 *
 * @package     CodeIgniter
 * @subpackage  Controller
 * @category    Controller
 */
class Standard_generator extends BaseController
{
    /**
     * 
     * @var	array       $common_top_views_conf          array of Common top view files for layout
     * @var      array       $common_bottom_views_conf       array of Common bottom view files for layout
     * @var      array       $data                           data required for layout elements
     * @var      array       $form_values                    Form post value array
     */

    private $common_top_views_conf;
    private $common_bottom_views_conf;
    private $data;
    private $form_values = array();
    private $logged_in_fees = array();
    private $page_reference;
    private $type_arr = array();

    private $generator;
    /**
     * Constructor - Initialize member variables
     * calls the parent Constructor
     *
     * @param	void
     * @return	void
     */
    function __construct()
    {
        helper('user_validation', 'url', 'form');
        $charset = config(App::class)->charset;
        $this->logged_in_user = ValidateUser("Standard_generator");
        $request = service('request');
        $this->page_reference = $request->uri->getPath();
        $this->common_top_views_conf = array(
            'html' => TRUE,
            'meta' => TRUE,
            'jquery' => TRUE,
            'bootstrap' => TRUE,
            'font_awesome' => TRUE,
            'theme' => TRUE,
            'custom_js' => TRUE,
            'editor_tinymce' => TRUE,
            'body' => TRUE,
            'header' => TRUE,
            'container_start' => FALSE,
            'breadcrumb' => TRUE
        );
        $this->common_bottom_views_conf = array(
            'container_end' => TRUE,
            'footer' => TRUE,
            'popup' => TRUE,
            'close_body' => TRUE,
            'close_html' => TRUE
        );
        $this->data = array(
            'title' => "Admin Dashboard ",
            'metadata' => array("description" => "Dashboard"),
            'charset' => $charset,
            // 'class_name' =>  $router->controllerName(),

            'class_name' => $request->uri->getPath(),
            'logged_in_user' => $this->logged_in_user,
            'breadcrumb_links' => array("Dashboard" => "")
        );
        $this->m_obj = new Standard_generator_model();
        $this->generator = new Generator();
        $this->session = \Config\Services::session();
    }

    /**
     * Default function  display list of Workshop
     *
     * @param	void
     * @return	void
     */


    public function generator($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $data= $this->m_obj->generatorDetails($eid);
        // Check if required images are missing
            if (empty($data['logo']) || empty($data['profile'])) {
                return "Logo and profile image are required.";
            }
        $org_name = strtolower(str_replace(' ', '-', $data['org_name']));
        $basePath = S_ROOTPATH;
        $orgFolderPath = $basePath . '/standard/' . $org_name;
        $name = strtolower(str_replace(' ', '-', $data['name']));
        $logo = $data['logo'];
        $profile = $data['profile'];
        $background_img_1 = $data['background_img_1'];
        $clientFolderPath = $orgFolderPath . '/' . $name;
        $clientFolderPathCss = $orgFolderPath . '/ezycrd-files/css';
        $aufilePath = $orgFolderPath . '/ezycrd-files/includes';
        $nameFolderPath = $orgFolderPath . '/' . $name;
        if (!is_dir($orgFolderPath)) {
            mkdir($orgFolderPath, 0777, true);
        }
        if (!is_dir($nameFolderPath)) {
            mkdir($nameFolderPath, 0777, true);
        }
        $sourcePath = S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/contact_details/".$data['layout'].'/ezycrd-files';
        $destinationFolder = $orgFolderPath . '/ezycrd-files';
        $this->copyFolder($sourcePath, $destinationFolder);
        $logoSourcePath = $basePath . "/images/" . $logo; 
        $logoDestinationPath = $destinationFolder . '/images/' . $logo;
        $profileSourcePath = $basePath . "/images/" . $profile;
        $profileDestinationPath = $destinationFolder . '/images/' . $profile; 
        $backgroundSourcePath = $basePath . "/images/" . $background_img_1; 
        $backgroundDestinationPath = $destinationFolder . '/images/' . $background_img_1; 
        if(!empty($logo)){
        if (file_exists($logoSourcePath)) {
            if (!is_dir($destinationFolder . '/images')) {
                mkdir($destinationFolder . '/images', 0777, true); 
            }
            copy($logoSourcePath, $logoDestinationPath);
        }
        }
        if(!empty($profile)){
        if (file_exists($profileSourcePath)) {
            if (!is_dir($destinationFolder . '/images')) {
                mkdir($destinationFolder . '/images', 0777, true);
            }
            copy($profileSourcePath, $profileDestinationPath);
        }
    }
        if(!empty($background_img_1)){
        if (file_exists($backgroundSourcePath)) {
            if (!is_dir($destinationFolder . '/images')) {
                mkdir($destinationFolder . '/images', 0777, true); 
            }
            copy($backgroundSourcePath, $backgroundDestinationPath);
        }
    }
        $this->createContactDetails($data,$clientFolderPath,$clientFolderPathCss);
        $this->createAboutUs($eid,$aufilePath,$orgFolderPath,$clientFolderPathCss);
        $this->createProductService($eid,$aufilePath,$clientFolderPathCss,$orgFolderPath);
        $redirect= 'StandardCard';
       $this->build_responce_array($redirect);
    }

    public function createContactDetails($data, $clientFolderPath, $clientFolderPathCss) {
        $name = strtolower(str_replace(' ', '-', $data['name']));
        $org_name = strtolower(str_replace(' ', '-', $data['org_name']));
        $basePath = S_ROOTPATH;
        $aufilePath = $basePath . '/standard/' . $org_name . '/ezycrd-files/includes';
    
        $placeholders = [
            'NAME' => $data['name'] ?? '',
            'EMAIL' => $data['email'] ?? '',
            'PHONE' => $data['phone'] ?? '',
            'ORG_NAME' => $data['org_name'] ?? '',
            'ADDRESS' => $data['address'] ?? '',
            'DESIGNATION' => $data['designation'] ?? '',
            'WEBSITE' => $data['website'] ?? '',
            'LINKDEIN' => $data['linkedin'] ?? '',
            'FACEBOOK' => $data['facebook'] ?? '',
            'YOUTUBE' => $data['youtube'] ?? '',
            'INSTAGRAM' => $data['instagram'] ?? '',
            'TITLE' => $data['title'] ?? '',
            'LOGO' => $data['logo'] ?? '',
            'PROFILE' => $data['profile'] ?? '',
            'MAIN_COLOR' => $data['main_color'] ?? '',
            'SECOND_COLOR' => $data['second_color'] ?? '',
            'THIRD_COLOR' => $data['third_color'] ?? '',
            'BACKGROUND_IMG_1' => $data['background_img_1'] ?? '',
            'MAP_LINK' => $data['MAP_LINK'] ?? '',
            'VCFNAME' => $name,
            'ORG' => $org_name,
            'DOMAINPATH' => $data['domainpath'] ?? '',
            'ROOTPATH' => $data['rootpath'] ?? '',
            'SELF_ORG'=>$data['domainpath'].$org_name,
        ];
        $DOWNLOAD_LINKS = '';
        if (!empty($data['website']) && filter_var($data['website'], FILTER_VALIDATE_URL)) {
            $DOWNLOAD_LINKS = '
                <section class="p-0 pb-2 mb-4" id="download-sec">
                    <h2 class="text-center d-block mx-auto my-2 mb-3">Downloads</h2>
                    <button class="btn mb-2 d-flex align-items-start download-brochure">
                        <a href="' . htmlspecialchars($data['website']) . '" download target="_blank" class="d-flex align-items-center">
                            <i class="fa fa-download"></i> Brochure
                        </a>
                    </button>
                </section>';
        }
        $placeholders['DOWNLOAD_LINKS'] = $DOWNLOAD_LINKS;

    
        $layout = $data['layout'];
        $templatePaths = [];
        $outputPaths = [];
    
        switch ($layout) {
            case 'Layout-1':
            case 'Layout-2':
            case 'Layout-3':
            case 'Layout-4':
            case 'Layout-5':
            case 'Layout-6':
            case 'Layout-7':
            case 'Layout-8':
            case 'Layout-9':
            case 'Layout-10':
                $templatePaths = [
                    'index' =>S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/contact_details/{$layout}/index.inc",
                    'vcf' =>S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/contact_details/vcf.inc",
                    'whatsapp' => S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/contact_details/whatsapp.inc",
                    'config' => S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/contact_details/{$layout}/ezycrd-files/includes/config.php",
                ];
                $outputPaths = [
                    'index' => $clientFolderPath . '/index.php',
                    'vcf' => $clientFolderPath . '/' . $name . '.vcf',
                    'whatsapp' => $clientFolderPath . '/whatsapp.php',
                    'config' => $aufilePath . '/config.php',
                ];
                break;
            default:
                return redirect()->to(base_url('ErrorPage'))->with('error', 'Invalid layout selected');
        }
      // Check if website links exist
   $websiteLinkHtml = '';
    if (!empty($data['website'])) {
        $websiteLinkHtml = '
                 <li><a href="' . htmlspecialchars($data['website']) . '" target="_blank">
                    <img class="img-fluid rounded-circle me-3 ms-4" src="../ezycrd-files/images/cd_' . strtolower(str_replace('-', '_', $layout)) . '/globe.svg" alt="Website">Website Link</a>
                </li>
            ';
    }
    $placeholders['WEBSITE_SECTION'] = $websiteLinkHtml;
     // Check if Google Location links exist
   $MAP_LinkHtml = '';
    if (!empty($data['MAP_LINK'])) {
        $MAP_LinkHtml = '
                 <li><a href="' . htmlspecialchars($data['MAP_LINK']) . '" target="_blank">
                                 <img class="img-fluid rounded-circle me-3 ms-4" src="../ezycrd-files/images/cd_' . strtolower(str_replace('-', '_', $layout)) . '/map-location-icon.svg" alt="Website">View Location</a>
                    </li>
            ';
            
    }
    $placeholders['MAP_LINK_SECTION'] = $MAP_LinkHtml;
    // array_print($data,true);
      // Check if social media links exist
    $socialLinksExist = !empty($data['facebook']) || !empty($data['instagram']) || !empty($data['linkedin']) || !empty($data['youtube']);
    $placeholders['SOCIAL_MEDIA_SECTION'] = $socialLinksExist ? '
                        ' . (!empty($data['facebook']) ? '<div>
                            <a href="' . htmlspecialchars($data['facebook']) . '" target="_blank">
                            <img src="../ezycrd-files/images/cd_' . strtolower(str_replace('-', '_', $layout)) . '/facebook-icon.svg" class="img-fluid" alt="Facebook">
                            </a>
                        </div>' : '') . '
                        ' . (!empty($data['instagram']) ? '<div>
                            <a href="' . htmlspecialchars($data['instagram']) . '" target="_blank">
                            <img src="../ezycrd-files/images/cd_' . strtolower(str_replace('-', '_', $layout)) . '/instagram-icon.svg" class="img-fluid" alt="Instagram">
                            </a>
                        </div>' : '') . '
                        ' . (!empty($data['linkedin']) ? '<div>
                            <a href="' . htmlspecialchars($data['linkedin']) . '" target="_blank">
                            <img src="../ezycrd-files/images/cd_' . strtolower(str_replace('-', '_', $layout)) . '/linkedin-icon.svg" class="img-fluid" alt="LinkedIn">
                            </a>
                        </div>' : '') . '
                         ' . (!empty($data['youtube']) ? '<div>
                            <a href="' . htmlspecialchars($data['youtube']) . '" target="_blank">
                            <img src="../ezycrd-files/images/cd_' . strtolower(str_replace('-', '_', $layout)) . '/youtube-icon.svg" class="img-fluid" alt="youtube">
                            </a>
                        </div>' : '') . '
    ' : '';

        foreach ($templatePaths as $key => $templatePath) {
            if (file_exists($templatePath)) {
                $templateContent = file_get_contents($templatePath);
                foreach ($placeholders as $placeholder => $value) {
                    $templateContent = str_replace("{{" . $placeholder . "}}", $value, $templateContent);
                }
                file_put_contents($outputPaths[$key], $templateContent);
            }
        }
    }
    
    

        public function createAboutUs($id, $clientFolderPath, $orgFolderPath,$clientFolderPathCss)
        {
        
            $dataList = $this->m_obj->getAboutDetails($id); 
            if (!empty($dataList)) {
            $basePath = S_ROOTPATH;
            $destinationFolder = $orgFolderPath . '/ezycrd-files';
            foreach($dataList as $details){
                if(!empty($details['image'])){
                $logoSourcePath = $basePath . "/images/About_Us/" . $details['image']; 
                $logoDestinationPath = $destinationFolder . '/images/' . $details['image'];
                if (file_exists($logoSourcePath)) {
                    copy($logoSourcePath, $logoDestinationPath);
                }
            }
            }
          
            $layout = $dataList[0]['layout_name'];
            
            $templatePaths = [];
            $outputPaths = [];
            
            switch ($layout) {
                case 'layout-1':
                case 'layout-2':
                case 'layout-3':
                case 'layout-4':
                case 'layout-5':
                case 'layout-6':
                case 'layout-7':
                case 'layout-8':
                case 'layout-9':
                case 'layout-10':
                    $templatePaths = [
                        
                        'index' =>   S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/about_us/{$layout}/index.inc",
                        'au_style' => S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/about_us/{$layout}/au_style.css",
                    ];
                    $templateimage=[
                        $layout_name = str_replace('-', '_', $layout),
                        'au_layout' => S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/about_us/{$layout}/au_{$layout_name}/",
                    ];
                    $outputPaths = [
                        'index' => $clientFolderPath . '/au.php',
                        'au_style' => $clientFolderPathCss . '/au_style.css',
                    ];
                    $outputimage = [
                        $layout_name = str_replace('-', '_', $layout),
                        'au_layout' => $destinationFolder . "/images/au_{$layout_name}/",
                    ];
                    break;
                default:
                    echo 'Invalid layout selected'; exit();
            }
            $sourceFolder = $templateimage['au_layout'];
            $destinationFolder = $outputimage['au_layout'];
            if (is_dir($sourceFolder)) {
                $this->copyFolder($sourceFolder, $destinationFolder);
            }
            foreach ($templatePaths as $key => $templatePath) {
                if (file_exists($templatePath)) {
                    $templateContent = file_get_contents($templatePath);
                    ob_start();
                    include $templatePath;
                    $templateContent = ob_get_clean();
                    $outputFile = $outputPaths[$key];
                    if (!file_exists($outputFile)) {
                        file_put_contents($outputFile, $templateContent);
                    } else {
                        file_put_contents($outputFile, $templateContent);
                    }
                } else {
                    return redirect()->to(base_url('ErrorPage'))->with('error', "Template file not found: {$templatePath}");
                }
            }
        }
        }
    
    public function createProductService($id, $clientFolderPath, $clientFolderPathCss,$orgFolderPath)
    {
        $dataList = $this->m_obj->getProductDetails($id); 
        if (!empty($dataList)) {
        $basePath = S_ROOTPATH;
        $destinationFolder = $orgFolderPath . '/ezycrd-files';
        foreach($dataList as $details){
            if(!empty($details['image'])){
            $logoSourcePath = $basePath . "/images/Product_service/" . $details['image']; 
            $logoDestinationPath = $destinationFolder . '/images/' . $details['image'];
         
            if (file_exists($logoSourcePath)) {
                copy($logoSourcePath, $logoDestinationPath);
            }
         }
        }

        $basePath = S_ROOTPATH;
        $destinationFolder = $orgFolderPath . '/ezycrd-files';
        foreach($dataList as $details){
            if(!empty($details['icon'])){
            $logoSourcePath = $basePath . "/images/Product_service/" . $details['icon']; 
            $logoDestinationPath = $destinationFolder . '/images/' . $details['icon'];
            if (file_exists($logoSourcePath)) {
                copy($logoSourcePath, $logoDestinationPath);
            }
         }
        }
       
        $layout = $dataList[0]['layout_no'];
        $templatePaths = [];
        $outputPaths = [];
        switch ($layout) {
            case 'Layout-1':
            case 'Layout-2':
            case 'Layout-3':
            case 'Layout-4':
            case 'Layout-5':
            case 'Layout-6':
            case 'Layout-7':
            case 'Layout-8':
            case 'Layout-9':
            case 'Layout-10':
                $templatePaths = [
                    'index' =>S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/product_services/{$layout}/index.inc",
                    'ps_style' => S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/product_services/{$layout}/ps_style.css",
                ];
                $templateimage=[
                    $layout_name = strtolower(str_replace('-', '_', $layout)),
                    'ps_layout' => S_ROOTPATH."/app/Modules/StandardManagement/Views/Standard/product_services/{$layout}/ps_{$layout_name}",
                ];
                $outputPaths = [
                    'index' => $clientFolderPath . '/ps.php',
                    'ps_style' => $clientFolderPathCss . '/ps_style.css',
                ];
                $outputimage = [
                    $layout_name = strtolower(str_replace('-', '_', $layout)),
                    'ps_layout' => $destinationFolder . "/images/ps_{$layout_name}/",
                ];
                break;
            default:
              echo "No Layout Selected"; 
        }
        $sourceFolder = $templateimage['ps_layout'];
        $destinationFolder = $outputimage['ps_layout'];
        if (is_dir($sourceFolder)) {
            $this->copyFolder($sourceFolder, $destinationFolder);
        }
      
        // array_print($dataList,true);
        foreach ($templatePaths as $key => $templatePath) {
            if (file_exists($templatePath)) {
                $templateContent = file_get_contents($templatePath);
                ob_start();
                include $templatePath;
                $templateContent = ob_get_clean();
                $outputFile = $outputPaths[$key];
                if (!file_exists($outputFile)) {
                    file_put_contents($outputFile, $templateContent);
                } else {
                    file_put_contents($outputFile, $templateContent);
                }
            } else {
                return redirect()->to(base_url('ErrorPage'))->with('error', "Template file not found: {$templatePath}");
            }
        }
        }
    }

    private function copyFolder($source, $destination)
    {
        $directory = opendir($source);
        if (!is_dir($destination)) {
            mkdir($destination, 0777, true);
        }
        while (($file = readdir($directory)) !== false) {
            if ($file !== '.' && $file !== '..') {
                $sourceFile = $source . DIRECTORY_SEPARATOR . $file;
                $destinationFile = $destination . DIRECTORY_SEPARATOR . $file;

                if (is_dir($sourceFile)) {
                    $this->copyFolder($sourceFile, $destinationFile);
                } else {
                    // echo $sourceFile."test".$destinationFile;exit();
                    copy($sourceFile, $destinationFile);
                }
            }
        }
        closedir($directory);
    }


    public function generateJson($id){
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $dataList = $this->m_obj->generatorDetails($eid);
        $name = $dataList['name'];
        $org_name = $dataList['org_name'];
        $address = $dataList['address'];
        $phone = $dataList['phone'];
        $email = $dataList['email'];
        $website = $dataList['website'];
        $sector = $dataList['sector'];
        $designation = $dataList['designation'];
        $vcard_content = "BEGIN:VCARD\nVERSION:3.0\nFN:$name\nORG:$org_name\nADR:;;$address;;;;;\nTEL:$phone\nEMAIL:$email\nURL:$website\nTITLE:$designation\nNOTE:$sector\nEND:VCARD";
        $data = [
            [
                "tag.profile.name" => $name,
                "tag.profile.date" => date('Ymd\THis'),
                "tag.profile.length" => 1,
                "tag.profile.size" => 172,
                "tag.profile.data" => [
                    [
                        "tag.profile.fields" => [
                            "field1" => $name,
                            "field2" => $org_name,
                            "field3" => $phone,
                            "field4" => $email,
                            "field5" => $website,
                            "field6" => $address,
                            "field7" => $sector,
                            "field8" => $designation, 
                        ],
                        "tag.profile.config" => [
                            "requestType" => "5",
                            "itemRecordExtra" => "",
                            "itemDescription" => "$name\n$org_name\n$address\n$phone\n$email\n$website\n$designation\n$sector\n",
                            "itemRecord" => $vcard_content,
                        ]
                    ]
                ]
            ]
        ];
        $fileName = $dataList['name'] . '.json';
        $filePath = JSON_PATH . 'QT_JSON/' . $fileName;
        if (!is_dir(JSON_PATH . 'QT_JSON/')) {
            mkdir(JSON_PATH . 'QT_JSON/', 0777, true);
        }
        $jsonData = json_encode($data, JSON_PRETTY_PRINT);
        file_put_contents($filePath, $jsonData);
        return $filePath;
    }


    public function downloadJson($id)
    {
        $path = $this->generateJson($id);
        if ($path) {
            if (file_exists($path)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/json');
                header('Content-Disposition: attachment; filename="' . basename($path) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($path));
                flush();
                readfile($path);
                exit;
            } else {
                return redirect()->back()->with('error', 'File not found!');
            }
        } else {
            return redirect()->back()->with('error', 'Record not found!');
        }
    }



    public function generateQTQR($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $form_values = $this->m_obj->generatorDetails($eid);
    
        $name = $form_values['name'];
        $name_N_value = $this->getStructuredName($name);
        $org_name = $form_values['org_name'];
        $phone = $form_values['phone'];
        $email = $form_values['email'];
        $website = $form_values['website'];
        $address = $form_values['Location_City'];
        

        $designation = $form_values['designation'];
        $sector = $form_values['sector'];

        $vCard = "BEGIN:VCARD\n";
        $vCard .= "VERSION:3.0\n";
        $vCard .= $name_N_value."\n";
        $vCard .= "FN:$name\n";
        $vCard .= "ORG:$org_name\n";
        $vCard .= "TITLE:$designation\n";
        $vCard .= "ADR:;;$address;;;;;\n";
        $vCard .= "TEL;TYPE=work:$phone\n";
        $vCard .= "EMAIL:$email\n";
        $vCard .= "URL;TYPE=WORK:$website\n";
        $vCard .= "NOTE:Sector - $sector\n";
        
        $vCard .= "END:VCARD";

        $qrCodePath = JSON_PATH . 'QT_QR/' . $name . '.png';
        helper(['filesystem']);
        if (!is_dir(JSON_PATH . 'QT_QR/')) {
            mkdir(JSON_PATH . 'QT_QR/', 0777, true);
        }

        $errorCorrectionLevel = 'H';
        $matrixPointSize = 3; 

        \QRcode::png($vCard, $qrCodePath, $errorCorrectionLevel, $matrixPointSize, 2);

        return $qrCodePath;

    }

    public function generateWBQR($id)
    {
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($id);
        $form_values = $this->m_obj->generatorDetails($eid);
        // array_print($form_values,true);
        $name = strtolower(str_replace(' ', '-', $form_values['name']));
        $org_name = strtolower(str_replace(' ', '-', $form_values['org_name']));
        $wb_link = $form_values['domainpath'].$org_name.'/'.$name;
        $qrCodePath = JSON_PATH . 'WB_QR/' . $name . '.png';
        
        helper(['filesystem']);
        if (!is_dir(JSON_PATH . 'WB_QR/')) {
            mkdir(JSON_PATH . 'WB_QR/', 0777, true);
        }
        $errorCorrectionLevel = 'H';
        $matrixPointSize = 3; 
        \QRcode::png($wb_link, $qrCodePath, $errorCorrectionLevel, $matrixPointSize, 2);
        return $qrCodePath;

    }

    public function downloadQRQT($id)
    {
        $qrCodePath = $this->generateQTQR($id);
        if ($qrCodePath) {
            if (file_exists($qrCodePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: image/png');
                header('Content-Disposition: attachment; filename="' . basename($qrCodePath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($qrCodePath));
                flush();
                readfile($qrCodePath);
                exit;
            } else {
                return redirect()->back()->with('error', 'QR Code file not found!');
            }
        } else {
            return redirect()->back()->with('error', 'Record not found!');
        }
    }

    public function downloadWBQR($id)
        {
            $qrCodePath = $this->generateWBQR($id);
            if ($qrCodePath) {
                if (file_exists($qrCodePath)) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: image/png');
                    header('Content-Disposition: attachment; filename="' . basename($qrCodePath) . '"');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($qrCodePath));
                    flush();
                    readfile($qrCodePath);
                    exit;
                } else {
                    return redirect()->back()->with('error', 'QR Code file not found!');
                }
            } else {
                return redirect()->back()->with('error', 'Record not found!');
            }
        }

    public function getConfirmationForm($id = "")
    {
        $data['id']=$id;
        echo view('App\Modules\StandardManagement\Views\ContactSection\form\confirmation_form',$data);
    }

    public function getDeleteForm($id = "")
    {
        $data['id']=$id;
        echo view('App\Modules\StandardManagement\Views\ContactSection\form\delete_form',$data);
    }
    

    public function deleteFile(){
        $form_values = $this->request->getPost();
        $queryEncrypt = new QueryEncrypt();
        $eid = $queryEncrypt->decryptQuery($form_values['id']);
        $relativeDirPath = $this->m_obj->getFileName($eid); 
    // echo "<pre>";print_r($relativeDirPath);exit();
        $directoryPath=$relativeDirPath['delete_path'];
        if (is_dir($directoryPath)) {
            $this->deleteDirectoryRecursively($directoryPath);
            if (rmdir($directoryPath)) {
                $redirect= 'StandardCard';
                 $this->build_responce_array($redirect);
            } else {
                echo "Failed to delete the directory.";
            }
        } else {
            echo "Directory not found.";
        }
    }
    private function deleteDirectoryRecursively($dir) {
        $files = array_diff(scandir($dir), array('.', '..')); 
        foreach ($files as $file) {
            $filePath = $dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($filePath)) {
                $this->deleteDirectoryRecursively($filePath);  
                rmdir($filePath); 
            } else {
                unlink($filePath);
            }
        }
    }
    
    private function build_responce_array($redirect)
    {
        $resp_arr["code"] = 1;
        $resp_arr["redirectPath"] = $redirect;
        echo json_encode($resp_arr);
    }
   
    
  public function downloadFile($id = "")
{
    $queryEncrypt = new QueryEncrypt();
    $eid = $queryEncrypt->decryptQuery($id);
    $relativeDirPath = $this->m_obj->getdownloadFileName($eid); 
    $directoryPath = $relativeDirPath['download_path'];
    
    if (is_dir($directoryPath)) {
        $zipFilePath = $this->createZipFromDirectory($directoryPath);

        if ($zipFilePath && file_exists($zipFilePath)) {
            // Clear output buffer to avoid conflicts
            ob_clean();
            flush();

            // Set headers for download
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="' . basename($zipFilePath) . '"');
            header('Content-Length: ' . filesize($zipFilePath));

            // Output the file directly to the response
            readfile($zipFilePath);

            // Optionally, clean up the temporary zip file after download
            unlink($zipFilePath);
            exit; // Ensure no further output
        } else {
            echo "Failed to create or find zip file.";
        }
    } else {
        echo "Directory not found.";
    }
}

private function createZipFromDirectory($dir)
{
    $zip = new \ZipArchive();
    $zipFilePath = $dir . '.zip';

    if ($zip->open($zipFilePath, \ZipArchive::CREATE) === TRUE) {
        $this->addFilesToZip($zip, $dir);
        $zip->close();
    } else {
        return false;
    }

    return $zipFilePath;
}

private function addFilesToZip($zip, $dir, $baseDir = null)
{
    if ($baseDir === null) {
        $baseDir = $dir;
    }

    $files = array_diff(scandir($dir), ['.', '..']);

    foreach ($files as $file) {
        $filePath = $dir . DIRECTORY_SEPARATOR . $file;
        $relativePath = str_replace($baseDir . DIRECTORY_SEPARATOR, '', $filePath);

        if (is_dir($filePath)) {
            $this->addFilesToZip($zip, $filePath, $baseDir);
        } else {
            $zip->addFile($filePath, $relativePath);
        }
    }
}


    
    private function downloadDirectoryRecursively($dir) {
        $files = array_diff(scandir($dir), array('.', '..')); 
        foreach ($files as $file) {
            $filePath = $dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($filePath)) {
                $this->deleteDirectoryRecursively($filePath);  
                rmdir($filePath); 
            } else {
                unlink($filePath);
            }
        }
    }

    private function getStructuredName($name) {
        $parts = explode(' ', trim($name));
        
        $first = $middle = $last = $prefix = $suffix = '';
    
        $count = count($parts);
    
        if ($count === 2) {
            list($first, $last) = $parts;
        } elseif ($count === 3) {
            list($first, $middle, $last) = $parts;
        } elseif ($count === 1) {
            $first = $parts[0];
        } elseif ($count > 3) {
            $first = array_shift($parts);
            $last = array_pop($parts);
            $middle = implode(' ', $parts);
        }
    
        return "N:$last;$first;$middle;$prefix;$suffix";
    }
}
