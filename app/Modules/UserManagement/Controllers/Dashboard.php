<?php

namespace App\Modules\UserManagement\Controllers;
use App\Modules\UserManagement\Controllers\BaseController;
use App\Modules\UserManagement\Models\Event_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\UserManagement\Helpers;
use App\Modules\UserManagement\Libraries\MA_Upload;
use App\Modules\UserManagement\Libraries\MA_Email;
use App\Modules\UserManagement\Models\SearchModel;
use App\Modules\UserManagement\Libraries\SearchLibrary;
use App\Modules\UserManagement\Libraries\HtmlToJpeg;


/**
 * Class User
 *
 * Displays Fees list, add, edit fees.
 *
 * @package     CodeIgniter
 * @subpackage  Controller
 * @category    Controller
 */
class Dashboard extends BaseController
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
    /**
     * Constructor - Initialize member variables
     * calls the parent Constructor
     *
     * @param	void
     * @return	void
     */
    function __construct()
    {
        helper('user_validation','url', 'form');
        $charset = config(App::class)->charset;
        $this->logged_in_user = ValidateUser("Dashboard");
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
            'breadcrumb' => FALSE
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
        // $this->m_obj = new Event_model();

    }

    /**
     * Default function  display list of Workshop
     *
     * @param	void
     * @return	void
     */
    public function getIndex()
    {
        // echo "user is : "; print_r( $this->data['logged_in_user']); exit;
        helper(['array_helper', 'form', 'page_view', 'session', 'db', 'user_validation', 'array', 'cookie']);
        $pager = \Config\Services::pager();
        $session = \Config\Services::session();
    
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\UserManagement\Views\Dashboard");
        set_common_views($this->common_bottom_views_conf, $this->data);
    }


       
    }
