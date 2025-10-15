<?php
use CodeIgniter\Config\App;
use CodeIgniter\Services;
/**
 * Add the log data to insert record array
 * @access  public
 * @param   array
 * @return  array
 */
if (!function_exists('insert_log')) {

    function insert_log($record = array()) {
        helper("session");
        $encrypter = \Config\Services::encrypter();
        $user_details = get_session(config("login_session_name"));
        $curr_date_time = date('Y-m-d H:i:s');
        $log = array();
        $log['created_by'] = $user_details['user_id'];
        $log['created_at'] = $curr_date_time;
        $log['last_modified_by'] = $user_details['user_id'];
        $log['last_modified_at'] = $curr_date_time;
      $log['ip_address'] = $CI->$encrypter->encrypt($_SERVER["REMOTE_ADDR"]);
        return array_merge($record, $log);
    }

}
/**
 * Add the log data to update record array
 * @access  public
 * @param   array
 * @return  array
 */
if (!function_exists('update_log')) {

    function update_log($record = array()) {
        helper("session");
        $encrypter = \Config\Services::encrypter();
        $login_session_name = config('App')->login_session_name;
        $user_details = getSession($login_session_name);
        $curr_date_time = date('Y-m-d H:i:s');
        $log = array();
        $log['last_modified_by'] = $user_details['user_id'];
        $log['last_modified_at'] = $curr_date_time;
        $log['ip_address'] = $encrypter->encrypt($_SERVER["REMOTE_ADDR"]);

        return array_merge((array)$record, (array)$log);
    }

}

/**
 * function set_pagination() accepts pagination class object and db object.
 * It gets the list url and total number of records using select query built by businuess logic model and set it to paggination class.
 * It sets the limit clause for select query built by businuess logic model.
 * @access  public
 * @param   array
 * @return  array
 */
if (!function_exists('set_pagination')) {

  function set_pagination($tbl_name, $db_obj,$p_obj, array $qstr_param = [], int $uri_segment = 0)
    {
        helper('url');
        $session = config\Services::session();
        $db = db_connect();
        $start = $session->get("page") ?? 0;
        $rpp = $session->get("rec_per_page") ?? 10;

        $db_total_rec_obj = clone $db_obj;

        // Get total count of records on given criteria
    
        // Create a new BaseBuilder instance using the database connection and table name
        $db_total_rec_obj = $db_obj->table($tbl_name);

        // Get total count of records on given criteria
        $total_records = $db_total_rec_obj->countAllResults();


        // Apply Limit for current SQL
        $db_total_rec_obj->limit($rpp, $start);

        $qstr_param_str = (count($qstr_param) > 0) ? "/" . implode("/", $qstr_param) : "";
        $request = service('request');
        // Set Pagination Param
        // $config = [
        //     'baseURL' => site_url($request->uri->getSegment(1) . '/set_page' . $qstr_param_str),
        //     'totalRows' => $total_records,
        //     'perPage' => $rpp,
        //     'uriSegment' => $uri_segment,
        //     'numLinks' => 3,
        //     'firstLink' => 'First',
        //     'lastLink' => 'Last',
        //     'nextLink' => 'Next',
        //     'prevLink' => 'Previous',
        //     'fullTagOpen' => '<ul class="pagination">',
        //     'fullTagClose' => '</ul>',
        //     'firstTagOpen' => '<li>',
        //     'firstTagClose' => '</li>',
        //     'lastTagOpen' => '<li>',
        //     'lastTagClose' => '</li>',
        //     'curTagOpen' => '<li class="active"><a href="#">',
        //     'curTagClose' => '</a></li>',
        //     'nextTagOpen' => '<li>',
        //     'nextTagClose' => '</li>',
        //     'prevTagOpen' => '<li>',
        //     'prevTagClose' => '</li>',
        //     'numTagOpen' => '<li>',
        //     'numTagClose' => '</li>',
        // ];
     
        // return paginate();
           $pager = config\Services::pager($tbl_name, [
            'baseURL' => site_url($request->uri->getSegment(1) . '/set_page' . $qstr_param_str),
            'perPage' => $rpp,
            'totalRows' => $total_records,
            'currentPage' => ($start / $rpp) + 1, // Adjust for zero-based indexing
            'uriSegment' => $uri_segment,
            'templates' => [
                'item' => '<li class="page-item active"><a class="page-link" href="{href}"> {current} </a></li>',
                'page' => '<li class="page-item">{first} {prev} {numbers} {next} {last}</li>',
                'first' => '<li class="page-item">' . anchor('', 'First', ['class' => 'page-link']) . '</li>',
                'last' => '<li class="page-item">' . anchor('', 'Last', ['class' => 'page-link']) . '</li>',
                'prev' => '<li class="page-item">' . anchor('', '&laquo;', ['class' => 'page-link']) . '</li>',
                'next' => '<li class="page-item">' . anchor('', '&raquo;', ['class' => 'page-link']) . '</li>',
                'number' => '<li class="page-item">' . anchor('{href}', '{number}', ['class' => 'page-link']) . '</li>',
                'current' => '', // No styling for current page
            ],
        ]);

        return $pager;
    }
}

if(!function_exists('GetConfigSettings')){
     function GetConfigSettings(){
        $default_config = [
            'config_id' => 1,
            'record_per_page' => 10,
            'from_mail_name' => '',
            'from_email' => '',
            'record_status' => 'Active',
            'change_pass_validity' => 90 // Default 90 days password validity
        ];

        try {
            $db = \Config\Database::connect();
            $builder = $db->table('ap_config');
            $builder->select('config_id, record_per_page, from_mail_name, from_email, record_status, change_pass_validity');
            $query = $builder->get();
            $result_array = $query->getResultArray();
            
            if (!empty($result_array)) {
                // Merge with default config to ensure all keys exist
                return array_merge($default_config, $result_array[0]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Failed to get config settings: ' . $e->getMessage());
        }

        return $default_config;
    }
}