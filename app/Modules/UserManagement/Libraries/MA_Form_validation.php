<?php 
namespace App\Libraries;        
class MA_Form_validation {    
    function __construct($config = array()){
        // parent::__construct($config);
    }

    /* string contins html validation */
    function no_html($string, $allowed_tags = "") {
       $str_len = strlen($string);
       $str_stripped = strip_tags($string, $allowed_tags);
       $str_stripped_len = strlen($str_stripped);
       if($str_len <> $str_stripped_len){
           return FALSE;
       }
       return TRUE;
    }
    
    /* iframe code validations */
    function gmap_iframe($string){
        $gmap_iframe_regex = '#<iframe\s*src="https:\/\/www\.google\.com\/maps\/embed\?[^"]+"*\s*[^>]+>*<\/iframe>#';
        if($this->no_html($string, "<iframe>")) {
            return $this->regex_match($string, $gmap_iframe_regex);
        }
        return FALSE;
    }
    
    function youtube_iframe($string){
        $youtube_iframe_regex = '#<iframe.+?src="https?://www.youtube.com/embed/([a-zA-Z0-9_-]{11})"[^>]+?></iframe>#';
        if($this->no_html($string, "<iframe>")) {
            return $this->regex_match($string, $youtube_iframe_regex);
        }
        return FALSE;
    }
    
    /* date time validation */
    public function is_date($str) {
        if (false === strtotime($str)) {
            return false;
        } else {
            $inputDate = date('d-m-Y', strtotime($str));
            list($day, $month, $year) = explode('-', $inputDate);
            if (false === checkdate((int) $month, (int) $day, (int) $year)) {
                return false;
            }
        }
        return TRUE;
    }
}