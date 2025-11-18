<?php
/**
 * Plugin Name: WP Balikovna
 * Description: Balikovna pickup point selector using React + Vite.
 * Version: 1.0.0
 * Author: You
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Shortcode: [wp_balikovna]
 * Renders the container where the React app will mount.
 */
function wp_balikovna_shortcode() {
    return '<div id="balikovna-root"></div>';
}
add_shortcode('wp_balikovna', 'wp_balikovna_shortcode');

/**
 * Enqueue the built React bundle.
 */
function wp_balikovna_enqueue_scripts() {
    // Adjust the path if you change the output file name/location
    $script_url = plugins_url('build/balikovna-frontend.js', __FILE__);

    wp_enqueue_script(
        'wp-balikovna-frontend',
        $script_url,
        array(),   // no dependencies (React is bundled)
        null,
        true       // in footer
    );
}
add_action('wp_enqueue_scripts', 'wp_balikovna_enqueue_scripts');
