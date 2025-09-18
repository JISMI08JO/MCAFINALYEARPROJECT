<?php
/*
    FileName : config
    Function : Contains default settings for site
*/
//Replace ezycrd to actual site name
if(strpos($_SERVER['SERVER_NAME'], 'localhost') !== false){
	//---- SEO Path settings-----
  define('S_EZYCRDPATH', 'https://www.imaginewebtech.com/');//Don't change
  define('S_DOMAINPATH','http://localhost/ezycrd-tool/standard/m.-s.-shelters-&-infrastructures-pvt.-ltd./');//Replace local folder neme
  define('S_ROOTPATH', 'C:/wamp64/www/ezycrd-tool/standard/m.-s.-shelters-&-infrastructures-pvt.-ltd./');//Replace local folder neme width path
  define('S_IMGPATH',S_DOMAINPATH.'ezycrd-files/images/');//Don't change
  define('S_CSSPATH', S_DOMAINPATH . 'ezycrd-files/css/'); //Don't change
  define('S_JSPATH',S_DOMAINPATH.'ezycrd-files/js/');//Don't change
  define('S_INCLUDESPATH',S_ROOTPATH.'ezycrd-files/includes/');//Don't change
}elseif(strpos($_SERVER['SERVER_NAME'], 'imaginewebtech.com') !== false){
	//---- SEO Path settings-----
  define('S_EZYCRDPATH','https://imaginewebtech.com/');//Don't change
define('S_DOMAINPATH','https://ezycrd.com/m.-s.-shelters-&-infrastructures-pvt.-ltd./');//Replace ezycrd to actual site name
  define('S_ROOTPATH','/home1/ezycrd/public_html//m.-s.-shelters-&-infrastructures-pvt.-ltd./');//Don't change
  define('S_IMGPATH',S_DOMAINPATH.'ezycrd-files/images/');//Don't change
  define('S_CSSPATH', S_DOMAINPATH . 'ezycrd-files/css/'); //Don't change
  define('S_JSPATH',S_DOMAINPATH.'ezycrd-files/js/');//Don't change
  define('S_INCLUDESPATH',S_ROOTPATH.'ezycrd-files/includes/');//Don't change
}
?>
