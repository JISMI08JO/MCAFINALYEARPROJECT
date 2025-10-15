<?php

namespace App\Modules\StandardManagement\Controllers;
use App\Modules\StandardManagement\Controllers\BaseController;
use App\Modules\StandardManagement\Models\About_Us_model;
use CodeIgniter\Controller;
use Config\App;
use Config\Session;
use App\Modules\StandardManagement\Helpers;
use App\Modules\StandardManagement\Libraries\MA_Upload;
use App\Modules\StandardManagement\Models\SearchModel;
use App\Modules\StandardManagement\Libraries\SearchLibrary;
use App\Modules\StandardManagement\Libraries\QueryEncrypt;

class AboutUs extends Controller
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
        helper(['array_helper', 'form', 'page_view', 'session', 'db', 'user_validation', 'array', 'cookie']);
        $charset = config(App::class)->charset;

         $this->logged_in_user = ValidateUser("Standard_generator");
         $request = service('request');
         $this->validation = \Config\Services::validation();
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
         $this->session = \Config\Services::session();   
         $this->m_obj = new About_Us_model();

     }
 
     /**
      * Default function  display list of Workshop
      *
      * @param	void
      * @return	void
      */
    public function getAboutUs($id = "",$layout_name="")
    {
        $data['layout_name']=$layout_name;
        if(!empty($id)){
        $data=$this->m_obj->getDetails($id);
        $data['id']=$id;
        }
        if(empty($data['About_Id'])){
            echo view('App\Modules\StandardManagement\Views\AboutUs\form\AboutUs_form',$data);
        }else{
            $data['about_details']=$this->m_obj->getAboutDetails($data['id']);
           
            echo view('App\Modules\StandardManagement\Views\AboutUs\details\content',$data);
        }
    }

    public function submitImage($feildName=""){
        $image = $this->request->getFile('image');
        if ($image->isValid() && !$image->hasMoved()) {
                $newName = $image->getRandomName();
                $image->move('images/About_Us', $newName);          
                $form_values['image'] = $newName;
            }
            $path= SAMPLEPATH.'About_Us/';
            echo $form_values['image'].",".$path;
    }

    public function saveAboutUs()
    {
        $form_values = $this->request->getPost();
        $layout_name = $form_values['layout_name'];
        switch ($layout_name) {
            case 'layout-1':
                $this->submit_layout1($form_values);
                break;
    
            case 'layout-2':
            case 'layout-9':
            case 'layout-10':
                $this->submit_layout2($form_values);
                break;
    
            case 'layout-3':
                $this->submit_layout3($form_values);
                break;
    
            case 'layout-4':
            case 'layout-7':
            case 'layout-8':
                $this->submit_layout4($form_values);
                break;
    
            case 'layout-5':
                $this->submit_layout5($form_values);
                break;
    
            case 'layout-6':
                $this->submit_layout6($form_values);
                break;
    
            default:
                throw new \Exception("Invalid layout name: {$layout_name}");
        }
    }

   public function submit_layout1($form_values)
{
    if (!empty($_FILES)) {
        $uploadedFiles = []; // Array to hold the names of the uploaded files
        foreach ($_FILES['image']['tmp_name'] as $key => $tmpName) {
            $fileName = $_FILES['image']['name'][$key];
            $fileTmpName = $_FILES['image']['tmp_name'][$key];
            $fileError = $_FILES['image']['error'][$key];

            if ($fileError === UPLOAD_ERR_OK) {
                // Generate a random name for the file
                $newName = uniqid() . "_" . $fileName;

                $destination = 'images/About_Us/' . $newName;
                if (move_uploaded_file($fileTmpName, $destination)) {
                    $uploadedFiles[] = $newName;
                } else {
                    echo "Error moving file: " . $fileName;
                }
            }
        }

        // Convert the array of file names into a comma-separated string
        $form_values['image'] = implode(',', $uploadedFiles);
    }

    $this->validation->setRules([
        'title.*' => [
            'label' => 'Title',
            'rules' => 'required'
        ],
        'description.*' => [
            'label' => 'Description',
            'rules' => 'required'
        ],
        'layout_name' => [
            'label' => 'Layout Name',
            'rules' => 'required'
        ],
        'features' => [
            'label' => 'Features',
            'rules' => 'required'
        ],
    ]);

    // Run the validation
    if ($this->validation->run($form_values)) {
        if (!empty($form_values['About_Id'])) {
            // Call update method
            $this->m_obj->updateLayout1($form_values);
        } else {
            // Call save method
            $this->m_obj->addLayout1($form_values);
        }

        $url = base_url('StandardCard');
        $this->build_responce_array($url);
    } else {
        $this->getAboutUs($form_values['id'], $form_values['layout_name']);
    }
}


    public function submit_layout2($form_values)
    {
        $this->validation->setRules([
            'description' => [
                  'label' => 'Description',
                  'rules' => 'required'
              ],
        ]);

        // Run the validation
        if ($this->validation->run($form_values)) {
            if (!empty($form_values['About_Id'])) {
                // Call update method
                $this->m_obj->updateLayout1($form_values);
            } else {
                // Call save method
                $this->m_obj->addLayout1($form_values);
            }

            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        }else{
            $this->getAboutUs($form_values['id'],$form_values['layout_name']);
        }
    }

    public function submit_layout3($form_values)
    {
        if (!empty($_FILES)) {
    $uploadedFiles = []; // Array to hold the names of the uploaded files
    foreach ($_FILES['image']['tmp_name'] as $key => $tmpName) {
        $fileName = $_FILES['image']['name'][$key];
        $fileTmpName = $_FILES['image']['tmp_name'][$key];
        $fileError = $_FILES['image']['error'][$key];

        if ($fileError === UPLOAD_ERR_OK) {
            // Generate a random name for the file
            $newName = uniqid() . "_" . $fileName;

            $destination = 'images/About_Us/' . $newName;
            if (move_uploaded_file($fileTmpName, $destination)) {
                $uploadedFiles[] = $newName;
            } else {
                echo "Error moving file: " . $fileName;
            }
        } 
    }

    // Convert the array of file names into a comma-separated string
    $form_values['image'] = implode(',', $uploadedFiles);
}

        
            
        $this->validation->setRules([
            'description' => [
                  'label' => 'Description',
                  'rules' => 'required'
              ],
              'image' => [
                  'label' => 'Image',
                  'rules' => 'required'
              ],
        ]);

        // Run the validation
        if ($this->validation->run($form_values)) {
            if (!empty($form_values['About_Id'])) {
                // Call update method
                $this->m_obj->updateLayout1($form_values);
            } else {
                // Call save method
                $this->m_obj->addLayout1($form_values);
            }

            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        }else{
            $this->getAboutUs($form_values['id'],$form_values['layout_name']);
        }
    }

    public function submit_layout4($form_values)
    {
        $this->validation->setRules([
            'description' => [
                  'label' => 'Description',
                  'rules' => 'required'
              ],
        ]);

        // Run the validation
        if ($this->validation->run($form_values)) {
            if (!empty($form_values['About_Id'])) {
                // Call update method
                $this->m_obj->updateLayout1($form_values);
            } else {
                // Call save method
                $this->m_obj->addLayout1($form_values);
            }

            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        }else{
            $this->getAboutUs($form_values['id'],$form_values['layout_name']);
        }
    }

public function submit_layout5($form_values)
    {
        if (!empty($_FILES)) {
        $uploadedFiles = []; // Array to hold the names of the uploaded files
        foreach ($_FILES['image']['tmp_name'] as $key => $tmpName) {
            $fileName = $_FILES['image']['name'][$key];
            $fileTmpName = $_FILES['image']['tmp_name'][$key];
            $fileError = $_FILES['image']['error'][$key];
    
            if ($fileError === UPLOAD_ERR_OK) {
                // Generate a random name for the file
                $newName = uniqid() . "_" . $fileName;
                
                $destination = 'images/About_Us/' . $newName;
                if (move_uploaded_file($fileTmpName, $destination)) {
                    $uploadedFiles[] = $newName;
                } else {
                    echo "Error moving file: " . $fileName;
                }
            } 
        }
            $form_values['image'] = $uploadedFiles; 
    }
        
        $this->validation->setRules([
            'title.*' => [
                  'label' => 'Title',
                  'rules' => 'required'
              ],
            'description.*' => [
                  'label' => 'Description',
                  'rules' => 'required'
              ],
              'layout_name' => [
                  'label' => 'Layout Name',
                  'rules' => 'required'
              ],
        ]);
    
        // Run the validation
        if ($this->validation->run($form_values)) {
            if (!empty($form_values['About_Id'])) {
                // Call update method
                $this->m_obj->updateLayout1($form_values);
            } else {
                // Call save method
                $this->m_obj->addLayout5($form_values);
            }

            $url = base_url('StandardCard');
             $this->build_responce_array($url);
        }else{
            $this->getAboutUs($form_values['id'],$form_values['layout_name']);
        }
    }

   public function submit_layout6($form_values)
{
    if (!empty($_FILES['image']['name'][0])) {
        $uploadedFiles = []; // Array to hold the names of the uploaded files
        foreach ($_FILES['image']['tmp_name'] as $key => $tmpName) {
            $fileName = $_FILES['image']['name'][$key];
            $fileTmpName = $_FILES['image']['tmp_name'][$key];
            $fileError = $_FILES['image']['error'][$key];

            if ($fileError === UPLOAD_ERR_OK) {
                // Generate a random name for the file
                $newName = uniqid() . "_" . $fileName;

                $destination = 'images/About_Us/' . $newName;
                if (move_uploaded_file($fileTmpName, $destination)) {
                    $uploadedFiles[] = $newName;
                } else {
                    echo "Error moving file: " . $fileName;
                }
            }
        }

        // Convert the array of file names into a comma-separated string
        $form_values['image'] = implode(',', $uploadedFiles);
    }

    $this->validation->setRules([
        'vision_descp' => [
            'label' => 'Vision',
            'rules' => 'required'
        ],
        'description' => [
            'label' => 'Description',
            'rules' => 'required'
        ],
        'mission_descp' => [
            'label' => 'Mission',
            'rules' => 'required'
        ],
    ]);

    // Run the validation
    if ($this->validation->run($form_values)) {
        if (!empty($form_values['About_Id'])) {
            // Call update method
            $this->m_obj->updateLayout1($form_values);
        } else {
            // Call save method
            $this->m_obj->addLayout1($form_values);
        }

        $url = base_url('StandardCard');
        $this->build_responce_array($url);
    } else {
        $this->getAboutUs($form_values['id'], $form_values['layout_name']);
    }
}


    private function build_responce_array($redirect)
    {
        $resp_arr["code"] = 1;
        $resp_arr["redirectPath"] = $redirect;
        echo json_encode($resp_arr);
    }
}