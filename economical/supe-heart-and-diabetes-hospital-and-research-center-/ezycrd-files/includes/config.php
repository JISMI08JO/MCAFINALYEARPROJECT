<?php
/*
    FileName : config
    Function : Contains default settings for site
*/
//Replace ezycrd to actual site name
if(strpos($_SERVER['SERVER_NAME'], 'localhost') !== false){
	//---- SEO Path settings-----
  define('S_EZYCRDPATH', 'https://imaginewebtech.com/');//Don't change
  define('S_ECODOMAINPATH','http://localhost/ezycrd-tool/economical/supe-heart-and-diabetes-hospital-and-research-center-/');//Replace local folder neme
  define('S_ROOTPATH', 'C:/wamp64/www/ezycrd-tool/economical/supe-heart-and-diabetes-hospital-and-research-center-/');//Replace local folder neme width path
  define('S_IMGPATH',S_ECODOMAINPATH.'ezycrd-files/images/');//Don't change
  define('S_CSSPATH', S_ECODOMAINPATH . 'ezycrd-files/css/'); //Don't change
  define('S_JSPATH',S_ECODOMAINPATH.'ezycrd-files/js/');//Don't change
  define('S_INCLUDESPATH',S_ROOTPATH.'ezycrd-files/includes/');//Don't change
}elseif(strpos($_SERVER['SERVER_NAME'], 'imaginewebtech.com') !== false){
	//---- SEO Path settings-----
  define('S_EZYCRDPATH','https://imaginewebtech.com/');//Don't change
  define('S_ECODOMAINPATH','https://imaginewebtech.com/ezycrd-tool/economical/supe-heart-and-diabetes-hospital-and-research-center-/');//Replace ezycrd to actual site name
  define('S_ROOTPATH','/home1/imaginew/public_html/ezycrd-tool/economical/supe-heart-and-diabetes-hospital-and-research-center-/');//Don't change
  define('S_IMGPATH',S_ECODOMAINPATH.'ezycrd-files/images/');//Don't change
  define('S_CSSPATH', S_ECODOMAINPATH . 'ezycrd-files/css/'); //Don't change
  define('S_JSPATH',S_ECODOMAINPATH.'ezycrd-files/js/');//Don't change
  define('S_INCLUDESPATH',S_ROOTPATH.'ezycrd-files/includes/');//Don't change
}
?>
