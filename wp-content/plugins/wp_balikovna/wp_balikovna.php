<?php
/**
 * Plugin Name: WP Balikovna
 * Description: Balikovna pickup point selector using React + Vite.
 * Version: 1.0.0
 * Author: Sander De Bleecker
 */

if (!defined('ABSPATH')) {
    exit;
}


// 1) Load the shipping method and register it with WooCommerce
function wp_balikovna_shipping_method_init() {
    require_once __DIR__ . '/includes/class-wc-shipping-balikovna.php';
}
add_action( 'woocommerce_shipping_init', 'wp_balikovna_shipping_method_init' );
function wp_balikovna_add_shipping_method( $methods ) {
    $methods['balikovna'] = 'WC_Shipping_Balikovna';
    return $methods;
}
add_filter( 'woocommerce_shipping_methods', 'wp_balikovna_add_shipping_method' );


// 2) Show Balíkovna picker under Woo's shipping methods  & force selection of pickuppoint & save selection to order meta
add_action( 'woocommerce_review_order_after_shipping', 'wp_balikovna_checkout_widget' );
function wp_balikovna_checkout_widget() {
    if ( ! is_checkout() || ! WC()->cart || ! WC()->cart->needs_shipping() ) {
        return;
    }

    echo '<div id="balikovna-root" class="balikovna-checkout-widget"></div>';
}
add_action( 'woocommerce_checkout_process', 'wp_balikovna_require_pickup_point' );
function wp_balikovna_require_pickup_point() {
    if ( ! WC()->session ) {
        return;
    }

    $chosen = WC()->session->get( 'chosen_shipping_methods', array() );
    $balikovna_selected = false;

    foreach ( $chosen as $method ) {
        if ( strpos( $method, 'balikovna' ) === 0 ) {
            $balikovna_selected = true;
            break;
        }
    }

    // Only validate if Balíkovna is selected
    if ( ! $balikovna_selected ) {
        return;
    }

    // Hidden field filled by your React component
    if ( empty( $_POST['balikovna_point_json'] ) ) {
        wc_add_notice(
            __( 'Prosím vyberte výdejní místo Balíkovny před odesláním objednávky.', 'wp-balikovna' ),
            'error'
        );
    }
}
add_action( 'woocommerce_checkout_create_order', 'wp_balikovna_save_pickup_point', 10, 2 );
function wp_balikovna_save_pickup_point( $order, $data ) {
    if ( empty( $_POST['balikovna_point_json'] ) ) {
        return;
    }

    $json = wp_unslash( $_POST['balikovna_point_json'] );

    // Optional: basic validation.
    $decoded = json_decode( $json, true );
    if ( json_last_error() !== JSON_ERROR_NONE ) {
        return;
    }

    $order->update_meta_data( '_balikovna_point_json', $json );
}

// 3) Show pickup point in admin order details
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'wp_balikovna_show_pickup_in_admin', 10, 1 );
function wp_balikovna_show_pickup_in_admin( $order ) {
    $json = $order->get_meta( '_balikovna_point_json' );
    if ( ! $json ) {
        return;
    }

    $point = json_decode( $json, true );
    if ( ! is_array( $point ) ) {
        return;
    }

    echo '<div class="address">';
    echo '<h3>' . esc_html__( 'Balíkovna pickup point', 'wp-balikovna' ) . '</h3>';

    if ( ! empty( $point['name'] ) ) {
        echo '<p><strong>' . esc_html( $point['name'] ) . '</strong></p>';
    }

    $parts = array_filter( array(
        $point['street'] ?? '',
        $point['city'] ?? '',
        $point['zip'] ?? '',
    ) );

    if ( $parts ) {
        echo '<p>' . esc_html( implode( ', ', $parts ) ) . '</p>';
    }

    if ( ! empty( $point['id'] ) ) {
        echo '<p>' . esc_html__( 'Pickup ID:', 'wp-balikovna' ) . ' ' . esc_html( $point['id'] ) . '</p>';
    }

    if ( ! empty( $point['phone'] ) ) {
        echo '<p>' . esc_html__( 'Phone:', 'wp-balikovna' ) . ' ' . esc_html( $point['phone'] ) . '</p>';
    }

    echo '</div>';
}
add_filter( 'woocommerce_order_formatted_shipping_address', 'wp_balikovna_override_shipping_address', 10, 2 );
function wp_balikovna_override_shipping_address( $address, $order ) {
    if ( ! $order instanceof WC_Order ) {
        return $address;
    }
    if ( ! wp_balikovna_order_uses_balikovna( $order ) ) {
        return $address; 
    }
    $point = wp_balikovna_get_point_from_order( $order );
    if ( ! $point ) {
        return $address;
    }

    $address['company']   = $point['name'] ?? $point['companyName'] ?? 'Balíkovna pickup';
    $address['address_1'] = $point['street'] ?? '';
    $address['address_2'] = ! empty( $point['id'] ) ? 'ID: ' . $point['id'] : '';
    $address['city']      = $point['city'] ?? '';
    $address['postcode']  = $point['zip'] ?? '';
    return $address;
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



# utility functions
function wp_balikovna_get_point_from_order( WC_Order $order ) {
    $json = $order->get_meta( '_balikovna_point_json' );
    if ( ! $json ) {
        return null;
    }

    $point = json_decode( $json, true );
    if ( ! is_array( $point ) ) {
        return null;
    }

    return $point;
}

function wp_balikovna_order_uses_balikovna( WC_Order $order ) {
    foreach ( $order->get_shipping_methods() as $method ) {
        if ( strpos( $method->get_method_id(), 'balikovna' ) === 0 ) {
            return true;
        }
    }
    return false;
}
