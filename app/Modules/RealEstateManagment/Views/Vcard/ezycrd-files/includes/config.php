<?php
/*
    FileName : config
    Function : Contains default settings for site
*/
//Replace ezycrd to actual site name
if(strpos($_SERVER['SERVER_NAME'], 'localhost') !== false){
	//---- SEO Path settings-----
  define('S_EZYCRDPATH', 'https://www.ezycrd.com/');//Don't change
  define('S_DOMAINPATHEZY','http://localhost/ezycrd-tool/');//Replace local folder neme
  // define('LINKPATH','https://iiidnashik.in/card/');
  define('S_ROOTPATH', 'C:/wamp64/www/ezycrd-tool/');//Replace local folder neme width path
  define('S_IMGPATH',S_DOMAINPATHEZY.'app/Modules/RealEstateManagment/Views/Vcard/ezycrd-files/images/');//Don't change
  define('QR_PATH',S_ROOTPATH.'app/Modules/RealEstateManagment/Views/Vcard/ezycrd-files/images/QR/');//Don't change
  define('QR_PATH_PHY',S_DOMAINPATHEZY.'app/Modules/RealEstateManagment/Views/Vcard/ezycrd-files/images/QR/');//Don't change
  define('S_CSSPATH', S_DOMAINPATHEZY . 'app/Modules/RealEstateManagment/Views/Vcard/ezycrd-files/css/'); //Don't change
  define('S_JSPATH',S_DOMAINPATHEZY.'app/Modules/RealEstateManagment/Views/Vcard/ezycrd-files/js/');//Don't change
  define('S_INCLUDESPATH',S_ROOTPATH.'app/Modules/RealEstateManagment/Views/Vcard/ezycrd-files/includes/');//Don't change
}elseif(strpos($_SERVER['SERVER_NAME'], 'www.ezycrd.com') !== false){
	//---- SEO Path settings-----
  define('S_EZYCRDPATH','https://www.ezycrd.com/');//Don't change
  define('S_DOMAINPATHEZY','https://www.ezycrd.com/iiid/');//Replace ezycrd to actual site name
  define('S_ROOTPATH','/home1/ezycrd/public_html/iiid/');//Don't change
  define('S_IMGPATH',S_DOMAINPATH.'ezycrd-files/images/');//Don't change
  define('S_CSSPATH', S_DOMAINPATH . 'ezycrd-files/css/'); //Don't change
  define('S_JSPATH',S_DOMAINPATH.'ezycrd-files/js/');//Don't change
  define('S_INCLUDESPATH',S_ROOTPATH.'ezycrd-files/includes/');//Don't change
}
?>
