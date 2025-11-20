<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WC_Shipping_Balikovna' ) ) {

    class WC_Shipping_Balikovna extends WC_Shipping_Method {

        /**
         * Constructor.
         *
         * @param int $instance_id
         */
        public function __construct( $instance_id = 0 ) {
            $this->id                 = 'balikovna';
            $this->instance_id        = absint( $instance_id );
            $this->method_title       = __( 'Balíkovna pickup', 'wp-balikovna' );
            $this->method_description = __( 'Delivery to Balíkovna pickup point.', 'wp-balikovna' );

            // IMPORTANT: instance-based method for shipping zones.
            $this->supports = array(
                'shipping-zones',
                'instance-settings',
                'instance-settings-modal',
            );

            $this->init();
        }

        public function init() {
            // Define fields for the **instance** (per-zone settings).
            $this->init_form_fields();

            // Load the saved settings (for this specific instance).
            $this->init_settings();

            $this->enabled = $this->get_option( 'enabled', 'yes' );
            $this->title   = $this->get_option( 'title', __( 'Balíkovna pickup', 'wp-balikovna' ) );
            $this->cost    = $this->get_option( 'cost', '0' );

            // Save settings.
            add_action(
                'woocommerce_update_options_shipping_' . $this->id,
                array( $this, 'process_admin_options' )
            );
        }

        /**
         * Instance settings fields (what you see when editing the method in a zone).
         */
        public function init_form_fields() {
            // ⚠️ KEY POINT: use $this->instance_form_fields here.
            $this->instance_form_fields = array(
                'enabled' => array(
                    'title'   => __( 'Enable/Disable', 'wp-balikovna' ),
                    'type'    => 'checkbox',
                    'label'   => __( 'Enable Balíkovna shipping', 'wp-balikovna' ),
                    'default' => 'yes',
                ),
                'title'   => array(
                    'title'       => __( 'Method title', 'wp-balikovna' ),
                    'type'        => 'text',
                    'description' => __( 'Visible to customers at checkout.', 'wp-balikovna' ),
                    'default'     => __( 'Balíkovna pickup', 'wp-balikovna' ),
                    'desc_tip'    => true,
                ),
                'cost'    => array(
                    'title'       => __( 'Cost', 'wp-balikovna' ),
                    'type'        => 'price',
                    'description' => __( 'Shipping cost for this method.', 'wp-balikovna' ),
                    'default'     => '0',
                    'desc_tip'    => true,
                ),
            );
        }

        /**
         * Calculate shipping rate.
         */
        public function calculate_shipping( $package = array() ) {
            $rate = array(
                'id'    => $this->id . ':' . $this->instance_id,
                'label' => $this->title,
                'cost'  => (float) $this->get_option( 'cost', 0 ),
            );

            $this->add_rate( $rate );
        }
    }
}
