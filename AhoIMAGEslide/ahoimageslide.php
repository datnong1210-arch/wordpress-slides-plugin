<?php
/*
Plugin Name: AhoIMAGEslide
Description: A simple WordPress plugin for image slider functionality.
Version: 1.0
Author: datnong1210-arch
*/

// Register and enqueue styles and scripts.
function ahoimageslide_enqueue_assets() {
    wp_enqueue_style('ahoimageslide-style', plugins_url('/css/style.css', __FILE__));
    wp_enqueue_script('ahoimageslide-script', plugins_url('/js/script.js', __FILE__), array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'ahoimageslide_enqueue_assets');

// Shortcode for the image slider.
function ahoimageslide_shortcode($atts) {
    $html = '<div class="aho-imageslider">';
    $html .= '<div class="slide">Slide 1</div>';
    $html .= '<div class="slide">Slide 2</div>';
    $html .= '<div class="slide">Slide 3</div>';
    $html .= '</div>';

    return $html;
}
add_shortcode('ahoimageslide', 'ahoimageslide_shortcode');