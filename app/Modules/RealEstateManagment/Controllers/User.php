<?php
namespace App\Modules\RealEstateManagment\Controllers;
use App\Modules\RealEstateManagment\Controllers\BaseController;
use App\Modules\RealEstateManagment\Models\User_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\RealEstateManagment\Helpers;
use App\Modules\RealEstateManagment\Libraries\MA_Upload;
use App\Modules\RealEstateManagment\Libraries\MA_Email;
use App\Modules\RealEstateManagment\Models\SearchModel;
use App\Modules\RealEstateManagment\Libraries\SearchLibrary;
use App\Modules\RealEstateManagment\Libraries\HtmlToJpeg;

require '/opt/lampp/htdocs/ci-4-standardization-csp/app/Modules/RealEstateManagment/ThirdParty/dompdf-master/autoload.inc.php';

use Dompdf\Dompdf;

/**
 * Class User
 *
 * Displays Fees list, add, edit fees.
 *
 * @package     CodeIgniter
 * @subpackage  Controller
 * @category    Controller
 */
class User extends BaseController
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
        $this->logged_in_user = ValidateUser("User");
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
            'container_start' => TRUE,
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
            'title' => "User Details ",
            'metadata' => array("description" => "Dashboard"),
            // 'class_name' =>  $router->controllerName(),

            'class_name' => $request->uri->getPath(),
            'logged_in_user' => $this->logged_in_user,
            'breadcrumb_links' => array("User-Details" => "")
        );
        $this->m_obj = new User_model();

    }

    /**
     * Default function  display list of Workshop
     *
     * @param	void
     * @return	void
     */
    public function getIndex()
    {
        helper(['array_helper', 'form', 'page_view', 'session', 'db', 'user_validation', 'array', 'cookie']);
        $pager = \Config\Services::pager();
        $session = \Config\Services::session();
        $session->set("user_search_topic", "");
        if (!is_same_page_referer($this->page_reference)) {
            $session->set("previous_url", $this->page_reference);
        }
        session()->remove("user_details");
        $rec_per_page = $this->m_obj->ConfigSettingsDetails();
        $data = [
            'user' => $this->m_obj->paginate($rec_per_page),
            'pager' => $this->m_obj->pager,
        ];
        $data['user_list'] = $this->m_obj->getUserlist($data['user'],$this->logged_in_user);
        $this->data['breadcrumb_links'] = [
            "home" => "User",
            "links" => [
                "User-Details" => ' '
            ]
        ];
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\RealEstateManagment\Views\User\list\Filter", $data);
        echo view("App\Modules\RealEstateManagment\Views\User\list\Table", $data);
        echo view("App\Modules\RealEstateManagment\Views\User\list\pagination", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }
   
    public function user_details($id = "")
    {
        helper(['form', 'page_view', 'session']);
        $this->data['breadcrumb_links'] = [
            "home" => "User",
            "links" => []
        ];
        $pager = \Config\Services::pager();
        session()->remove("user_details");
        $userDetails = $this->m_obj->get_user_details_list($id);
        if (!empty($userDetails['name'])) {
            $userName = $userDetails['name'];
            $this->data['breadcrumb_links']['links'][$userName] = "";
        }

        set_common_views($this->common_top_views_conf, $this->data);

        // Pass data to views
        $data = [
            'user_details' => $userDetails,
            'type_arr' => $this->type_arr,
            'pager' => $pager // Assuming you might need pagination in the future
        ];
        // Load views
        echo view("App\Modules\RealEstateManagment\Views\User\details\user_panel", $data);
        echo view("App\Modules\RealEstateManagment\Views\User\details\content");

        // Load bottom views
        set_common_views($this->common_bottom_views_conf, $this->data);
    }

    public function user_search_topic($search_string = "")
        {
            $session = session();
            $search_string = urldecode(trim($search_string));
            $session->set('user_search_topic', $search_string);
            $resp_arr = ['redirect_path' => base_url('User')];
            return $this->response->setJSON($resp_arr);
        }
    
    public function user_search_by_all()
    {
        $request = \Config\Services::request();
        $session = \Config\Services::session();
        $pager = \Config\Services::pager();

        $name = $request->getPost('name');
        $email = $request->getPost('email');
        $type = $request->getPost('type');
        $designation = $request->getPost('designation');
        $created_at = $request->getPost('created_at');

        helper(['array_helper', 'form', 'page_view', 'session', 'db']);

        if (!$session->has('previous_url') || $session->get('previous_url') !== $request->uri->getPath()) {
            $session->set('previous_url', $request->uri->getPath());
        }
        session()->remove("user_details");
        if (!is_same_page_referer($this->page_reference)) {
            $session->set("previous_url", $this->page_reference);
        }
        
        // Fetch the user list with search filters
        $projectData = $this->m_obj->paginate(10);
        $user_list = $this->m_obj->getSearchByAll($projectData, $name, $email, $type, $designation, $created_at);
        
        $data = [
            'user' => $projectData,
            'pager' => $this->m_obj->pager,
            'user_list' => $user_list
        ];

        $this->data['breadcrumb_links'] = [
            "home" => "User",
            "links" => [
                "User-Details" => ' '
            ]
        ];
        
        set_common_views($this->common_top_views_conf, $this->data);
        echo view("App\Modules\RealEstateManagment\Views\User\list\Filter", $data);
        echo view("App\Modules\RealEstateManagment\Views\User\list\Table", $data);
        echo view("App\Modules\RealEstateManagment\Views\User\list\pagination", $data);
        set_common_views($this->common_bottom_views_conf, $this->data);
    }
    
    public function view_project_form(){
        //   return view('react_view');
            echo view('App\Modules\RealEstateManagment\Views\User\form\project_form');
    }
    
    public function Export()
    {
         $dompdf = new DOMPDF;
        $html = '
        <!DOCTYPE html>
        <head>
        <title>User List</title>
            <h2>User List</h2>
            <style>
                table {
                    border-collapse: collapse;
                }
                th, td {
                    border: 1px solid #dddddd;
                    text-align: left;
                    padding: 8px;
                }
                th {
                    background-color: #f2f2f2;
                }
                h2{
                    text-align: center;
                }
                
            </style>
        </head>
        <body>
    
        <table>
            <thead>
                <tr>
                   <th style="width: 100px;">User Name</th>
                    <th>Email</th>
                    <th>Type</th>
                    <th>Designation</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>';
        $userDetails = $this->m_obj->get_user_details_list();
       foreach($userDetails as $details) {
        $html .= '<tr>
            <td>' . ($details['name'] ?? '') . '</td>
            <td>' . ($details['email'] ?? '') . '</td>
            <td>' . ($details['type'] ?? '') . '</td>
            <td>' . ($details['designation'] ?? '') . '</td>
            <td>' . ($details['created_at'] ?? '') . '</td>
        </tr>';
    }
        $html .= '</tbody>
                </table>
            </body>
        </html>';
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->set_option('defaultMediaType', 'all');
        $dompdf->set_option('isFontSubsettingEnabled', true);
        $dompdf->set_option('isPhpEnabled', true);
        $dompdf->render();
        $dompdf->stream();
    }
    }

