<?php
/**
 * Plugin Name: My WP Plugin
 * Description: A minimal WordPress plugin with a focus on JavaScript.
 * Version: 1.0.0
 * Author: Your Name
 */

defined( 'ABSPATH' ) || exit;

function my_wp_plugin_enqueue_scripts() {
    wp_enqueue_script(
        'my-wp-plugin-script',
        plugins_url( '../src/index.js', __FILE__ ),
        array( 'wp-element' ),
        null,
        true
    );
}

add_action( 'admin_enqueue_scripts', 'my_wp_plugin_enqueue_scripts' );
?>