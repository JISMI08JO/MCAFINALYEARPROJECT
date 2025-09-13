<?php  //if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
 * this helper contains functions related to array handling
 */



/**
* checks whether the variable given is an array
* if its an array then return the size of the array
*
* @param	array       $array_variable             array variable
* @return	interger                                the size of the array 
*/
if ( ! function_exists('array_count')){
    function array_count($array_variable){
        
        // if array_variable is not set return 0
        if (!isset($array_variable)){
            return 0;
        }        
        
        // if array_variable is not a variable of type array return 0
        if (!is_array($array_variable)){
            return 0;
        }
        else{        
        // if array_variable is a variable of type array return array size
            return count($array_variable);
        }
       
    }
}
