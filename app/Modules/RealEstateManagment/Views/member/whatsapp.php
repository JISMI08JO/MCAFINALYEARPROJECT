<?php
// Fix Api Whatsapp on Desktops
// Dev: Jean Livino

$iphone = strpos($_SERVER['HTTP_USER_AGENT'], "iPhone");
$android = strpos($_SERVER['HTTP_USER_AGENT'], "Android");
$palmpre = strpos($_SERVER['HTTP_USER_AGENT'], "webOS");
$berry = strpos($_SERVER['HTTP_USER_AGENT'], "BlackBerry");
$ipod = strpos($_SERVER['HTTP_USER_AGENT'], "iPod");
$Chrome = strpos($_SERVER['HTTP_USER_AGENT'], "Chrome");

// check if it is a mobile
if ($iphone || $android || $palmpre || $ipod || $berry == true) {
    $wp_number = set_value('wp_number', $wp_number);
    $redirect_url = "https://api.whatsapp.com/send?phone=+91" . $wp_number . "&text=I am connecting you through ezycrd - Your Digital Identity! I am interested in creating my own Single page online profile using ezycrd.";
    header("Location: $redirect_url");
    exit;
} else {
    $wp_number = set_value('wp_number', $wp_number);
    $redirect_url = "https://web.whatsapp.com/send?phone=+91" . $wp_number . "&text=I am connecting you through ezycrd - Your Digital Identity! I am interested in creating my own Single page online profile using ezycrd.";
    header("Location: $redirect_url");
    exit;
}
?>