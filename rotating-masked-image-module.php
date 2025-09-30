<?php
/*
Plugin Name: Rotating Masked Image Module for Divi
Plugin URI: 
Description: A Divi module that displays rotating images with SVG mask, synchronized with Pixel Fancy Text
Version: 1.0.0
Author: JB&B Innovation
Author URI: 
License: GPL2
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class JBBI_Rotating_Masked_Image_Module {
    
    public function __construct() {
        add_action('et_builder_ready', array($this, 'register_module'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }
    
    public function register_module() {
        if (class_exists('ET_Builder_Module')) {
            require_once plugin_dir_path(__FILE__) . 'includes/modules/RotatingMaskedImage/RotatingMaskedImage.php';
        }
    }
    
    public function enqueue_scripts() {
        wp_enqueue_style('jbbi-rotating-masked-image-style', plugin_dir_url(__FILE__) . 'assets/css/style.css', array(), '1.0.0');
        wp_enqueue_script('jbbi-rotating-masked-image-script', plugin_dir_url(__FILE__) . 'assets/js/script.js', array('jquery'), '1.0.0', true);
        
        // Add specific script for Visual Builder
        if (et_core_is_fb_enabled()) {
            wp_enqueue_script('jbbi-rotating-masked-image-vb-script', plugin_dir_url(__FILE__) . 'assets/js/vb-script.js', array('jquery', 'jbbi-rotating-masked-image-script'), '1.0.0', true);
        }
    }
}

new JBBI_Rotating_Masked_Image_Module();