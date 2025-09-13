<?php

namespace App\Modules\RealEstateManagment\Controllers;
use App\Modules\RealEstateManagment\Controllers\BaseController;
use App\Modules\RealEstateManagment\Models\Vcard_generator_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\RealEstateManagment\Helpers;
use App\Modules\RealEstateManagment\Libraries\MA_Upload;
use App\Modules\RealEstateManagment\Libraries\MA_Email;
use App\Modules\RealEstateManagment\Models\SearchModel;
use App\Modules\RealEstateManagment\Libraries\SearchLibrary;
use App\Modules\RealEstateManagment\Libraries\HtmlToJpeg;
use App\Modules\RealEstateManagment\Libraries\Generator;
use App\Modules\RealEstateManagment\Controllers\VQR; // Import the VQR controller
use App\Modules\RealEstateManagment\Libraries\QueryEncrypt;

/**
 * Class User
 *
 * Displays Fees list, add, edit fees.
 *
 * @package     CodeIgniter
 * @subpackage  Controller
 * @category    Controller
 */
class RealEstateController extends BaseController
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
        helper(['session', 'form', 'url', 'db', 'user_validation']);
        $charset = config(App::class)->charset;
        $this->logged_in_user = ValidateUser("Vcard_generator");
        $request = service('request');
        $this->page_reference = $request->uri->getPath();
        $pager = \Config\Services::pager();
        $request = service('request');
        $validation = \Config\Services::validation();
        $session = \Config\Services::session();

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
        $this->m_obj = new Vcard_generator_model();
        $this->generator = new Generator();
    }

    /**
     * Default function  display list of Workshop
     *
     * @param	void
     * @return	void
     */

public function index($orgparam,$nameparam)
    {
        $data = [];
        if (!empty($nameparam)) {
            $data = $this->m_obj->getMemberdetails($orgparam,$nameparam);
            $data['completed'] = $this->m_obj->getCompletedprojects($nameparam);
        }
        //array_print($data,true);
        echo view('App\Modules\RealEstateManagment\Views\member\style.php',$data);
        echo view('App\Modules\RealEstateManagment\Views\member\index.php',$data);
    }
}