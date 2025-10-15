<?php
use Config\Services;
use CodeIgniter\Controller;
if ( ! function_exists('lightenColor')){
 // Function to lighten or darken the color
 function lightenColor($main_color, $percent) {
    // Validate input
    if (!preg_match('/^#[a-f0-9]{6}$/i', $main_color)) {
        echo "Invalid color code";
        return false; // Invalid color code
    }

    // Remove the '#' from the beginning
    $hexColor = substr($main_color, 1);

    // Convert hex to RGB
    $rgb = sscanf($hexColor, "%02x%02x%02x");
    $percent = $percent / 100;

    // Adjust RGB values
    $rgb[0] = max(0, min(255, $rgb[0] + ($percent * (255 - $rgb[0]))));
    $rgb[1] = max(0, min(255, $rgb[1] + ($percent * (255 - $rgb[1]))));
    $rgb[2] = max(0, min(255, $rgb[2] + ($percent * (255 - $rgb[2]))));

    // Convert back to hex
    $adjustedColor = sprintf("#%02x%02x%02x", $rgb[0], $rgb[1], $rgb[2]);

    return $adjustedColor;
}

// Lighten and darken the color by 20%

// $darkenedColor = lightenColor($selectedColor, 10); // 20% darker
// $lightenedColor = lightenColor($selectedColor, 80); // 20% lighter


}
