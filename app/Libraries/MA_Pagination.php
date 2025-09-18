<?php
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP
 *
 * This content is released under the MIT License (MIT)
 *
 * Copyright (c) 2014 - 2018, British Columbia Institute of Technology
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 *
 * @package	CodeIgniter
 * @author	EllisLab Dev Team
 * @copyright	Copyright (c) 2008 - 2014, EllisLab, Inc. (https://ellislab.com/)
 * @copyright	Copyright (c) 2014 - 2018, British Columbia Institute of Technology (http://bcit.ca/)
 * @license	http://opensource.org/licenses/MIT	MIT License
 * @link	https://codeigniter.com
 * @since	Version 1.0.0
 * @filesource
 */
// defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pagination Class
 *
 * @package		CodeIgniter
 * @subpackage	Libraries
 * @category	Pagination
 * @author		EllisLab Dev Team
 * @link		https://codeigniter.com/user_guide/libraries/pagination.html
 */
namespace App\Libraries;

use CodeIgniter\Pager\Pager;
class MA_Pagination extends Pager {

   
     /**
	 * Data page attribute
	 *
	 * @var	string
	 */
	protected $start_record = 0;
        
        /**
	 * Record per page URL
	 *
	 * The page that we're linking to
	 *
	 * @var	string
	 */
	protected $rpp_url		= '';
	/**
	 * CI Singleton
	 *
	 * @var	object
	 */

        
	// --------------------------------------------------------------------

	/**
	 * Constructor
	 *
	 * @param	array	$params	Initialization parameters
	 * @return	void
	 */
	public function __construct()
	{  
        $this->total = isset($config['total']) ? $config['total'] : 0;
        // parent::__construct($start_record,$rpp_url);
	}
        
        public function create_showing_records() {
            if ($this->total === 0 OR $this->perPage === 0)
            {
                    return '';
            }
            $total_no_of_records = $total;
            $start_record_no = $this->start_record + 1;
            $end_record = (($this->start_record + $this->perPage) < $total_no_of_records) ? $this->start_record + $this->perPage : $total_no_of_records;
            $showing_str = "Showing ".$start_record_no." to ".$end_record." of ".$total_no_of_records;
            return $showing_str;
        }
        
        public function create_record_perPage() {
            if ($this->total === 0 OR $this->perPage === 0)
            {
                    return '';
            }
            $url = $this->rpp_url;
            $options = array('2' => '2', '10' => '10', '20' => '20', '30' => '30', '40' => '40', '50' => '50');
            $record_perPage_str = '';
            
            $record_perPage_str .= '<select name="perPage" class="form-control form-control-sm" onchange="set_rec_perPage(\''.base_url().'change_password/set_record_perPage/\''.'+this.value, \''.$url.'\');">';
            foreach ($options as $value=>$label){
                $selected = $this->perPage == $value ? 'selected' : '';
                $record_perPage_str .= '<option value="'.$value.'" '.$selected.'>'.$label.'</option>';
            }
            $record_perPage_str .= '</select> rec./pg.';                    
            return $record_perPage_str;
        }
        
        public function get_page_record_start_index(){
            // current page start record index calculation
            $recStartIndex = $this->start_record;
            return $recStartIndex;
        }
        
        public function get_pagination(){
            $pager = \Config\Services::pager();   
            $data = array();
            $data['rec_index'] = $this->get_page_record_start_index();
            $data['links_html'] = $pager->links();
            $data['showing_records_html'] = ($data['links_html'] != "") ? $this->create_showing_records() : "";
            $data['set_record_perPage_html'] = $this->create_record_perPage();
            return $data;
        }
}
