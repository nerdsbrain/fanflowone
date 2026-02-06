<?php
/**
 * FanFlow Stripe Integration Class
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_Stripe {
    /**
     * Stripe API key
     */
    private static $stripe_key;

    /**
     * Initialize Stripe
     */
    public static function init() {
        self::$stripe_key = get_option( 'fanflow_stripe_secret_key' );

        // Add webhook handler
        add_action( 'wp_ajax_fanflow_stripe_webhook', array( __CLASS__, 'handle_webhook' ) );
        add_action( 'wp_ajax_nopriv_fanflow_stripe_webhook', array( __CLASS__, 'handle_webhook' ) );
    }

    /**
     * Create payment intent
     */
    public static function create_payment_intent( $user_id, $tier ) {
        if ( ! self::$stripe_key ) {
            return new WP_Error( 'stripe_not_configured', 'Stripe is not configured' );
        }

        // Get pricing
        $pricing = self::get_pricing( $tier );

        if ( ! $pricing ) {
            return new WP_Error( 'invalid_tier', 'Invalid subscription tier' );
        }

        // Get user data
        $user = get_userdata( $user_id );

        if ( ! $user ) {
            return new WP_Error( 'user_not_found', 'User not found' );
        }

        try {
            // Create Stripe customer
            $customer_id = self::get_or_create_customer( $user_id, $user->user_email );

            if ( is_wp_error( $customer_id ) ) {
                return $customer_id;
            }

            // Create payment intent
            $response = wp_remote_post( 'https://api.stripe.com/v1/payment_intents', array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . self::$stripe_key,
                    'Content-Type'  => 'application/x-www-form-urlencoded',
                ),
                'body' => array(
                    'amount'               => (int) ( $pricing['amount'] * 100 ),
                    'currency'             => 'usd',
                    'customer'             => $customer_id,
                    'payment_method_types' => array( 'card', 'apple_pay', 'google_pay' ),
                    'metadata'             => array(
                        'user_id' => $user_id,
                        'tier'    => $tier,
                    ),
                ),
            ) );

            if ( is_wp_error( $response ) ) {
                return new WP_Error( 'stripe_error', $response->get_error_message() );
            }

            $body = json_decode( wp_remote_retrieve_body( $response ), true );

            if ( isset( $body['error'] ) ) {
                return new WP_Error( 'stripe_error', $body['error']['message'] );
            }

            return $body;
        } catch ( Exception $e ) {
            return new WP_Error( 'stripe_exception', $e->getMessage() );
        }
    }

    /**
     * Create subscription
     */
    public static function create_subscription( $user_id, $tier, $payment_method_id ) {
        if ( ! self::$stripe_key ) {
            return new WP_Error( 'stripe_not_configured', 'Stripe is not configured' );
        }

        $pricing = self::get_pricing( $tier );

        if ( ! $pricing ) {
            return new WP_Error( 'invalid_tier', 'Invalid subscription tier' );
        }

        try {
            $user = get_userdata( $user_id );
            $customer_id = self::get_or_create_customer( $user_id, $user->user_email );

            if ( is_wp_error( $customer_id ) ) {
                return $customer_id;
            }

            // Create subscription
            $response = wp_remote_post( 'https://api.stripe.com/v1/subscriptions', array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . self::$stripe_key,
                    'Content-Type'  => 'application/x-www-form-urlencoded',
                ),
                'body' => array(
                    'customer'        => $customer_id,
                    'items'           => array(
                        array(
                            'price' => $pricing['stripe_price_id'],
                        ),
                    ),
                    'payment_method'  => $payment_method_id,
                    'default_payment_method' => $payment_method_id,
                    'off_session'     => true,
                    'metadata'        => array(
                        'user_id' => $user_id,
                        'tier'    => $tier,
                    ),
                ),
            ) );

            if ( is_wp_error( $response ) ) {
                return new WP_Error( 'stripe_error', $response->get_error_message() );
            }

            $body = json_decode( wp_remote_retrieve_body( $response ), true );

            if ( isset( $body['error'] ) ) {
                return new WP_Error( 'stripe_error', $body['error']['message'] );
            }

            // Save subscription to database
            FanFlow_Database::create_subscription( $user_id, array(
                'tier'                    => $tier,
                'stripe_subscription_id'  => $body['id'],
                'status'                  => $body['status'],
                'amount'                  => $pricing['amount'],
                'current_period_start'    => date( 'Y-m-d H:i:s', $body['current_period_start'] ),
                'current_period_end'      => date( 'Y-m-d H:i:s', $body['current_period_end'] ),
            ) );

            // Update member
            FanFlow_Database::upsert_member( $user_id, array(
                'subscription_tier'       => $tier,
                'subscription_status'     => $body['status'],
                'stripe_customer_id'      => $customer_id,
                'stripe_subscription_id'  => $body['id'],
            ) );

            return $body;
        } catch ( Exception $e ) {
            return new WP_Error( 'stripe_exception', $e->getMessage() );
        }
    }

    /**
     * Get or create Stripe customer
     */
    private static function get_or_create_customer( $user_id, $email ) {
        $member = FanFlow_Database::get_member( $user_id );

        if ( $member && $member->stripe_customer_id ) {
            return $member->stripe_customer_id;
        }

        // Create customer
        $response = wp_remote_post( 'https://api.stripe.com/v1/customers', array(
            'headers' => array(
                'Authorization' => 'Bearer ' . self::$stripe_key,
                'Content-Type'  => 'application/x-www-form-urlencoded',
            ),
            'body' => array(
                'email'    => $email,
                'metadata' => array(
                    'user_id' => $user_id,
                ),
            ),
        ) );

        if ( is_wp_error( $response ) ) {
            return new WP_Error( 'stripe_error', $response->get_error_message() );
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $body['error'] ) ) {
            return new WP_Error( 'stripe_error', $body['error']['message'] );
        }

        return $body['id'];
    }

    /**
     * Get pricing for tier
     */
    private static function get_pricing( $tier ) {
        $pricing = array(
            'starter' => array(
                'amount'           => 1.00,
                'stripe_price_id'  => get_option( 'fanflow_stripe_price_starter' ),
            ),
            'premium' => array(
                'amount'           => 7.00,
                'stripe_price_id'  => get_option( 'fanflow_stripe_price_premium' ),
            ),
        );

        return isset( $pricing[ $tier ] ) ? $pricing[ $tier ] : null;
    }

    /**
     * Handle Stripe webhook
     */
    public static function handle_webhook() {
        $input = file_get_contents( 'php://input' );
        $event = json_decode( $input, true );

        if ( ! isset( $event['type'] ) ) {
            wp_die( 'Invalid webhook' );
        }

        switch ( $event['type'] ) {
            case 'payment_intent.succeeded':
                self::handle_payment_succeeded( $event['data']['object'] );
                break;

            case 'customer.subscription.updated':
                self::handle_subscription_updated( $event['data']['object'] );
                break;

            case 'customer.subscription.deleted':
                self::handle_subscription_deleted( $event['data']['object'] );
                break;

            case 'invoice.paid':
                self::handle_invoice_paid( $event['data']['object'] );
                break;
        }

        wp_die( 'OK' );
    }

    /**
     * Handle payment succeeded
     */
    private static function handle_payment_succeeded( $payment_intent ) {
        $user_id = isset( $payment_intent['metadata']['user_id'] ) ? $payment_intent['metadata']['user_id'] : null;
        $tier = isset( $payment_intent['metadata']['tier'] ) ? $payment_intent['metadata']['tier'] : null;

        if ( ! $user_id || ! $tier ) {
            return;
        }

        // Update member status
        FanFlow_Database::upsert_member( $user_id, array(
            'subscription_tier'   => $tier,
            'subscription_status' => 'active',
        ) );

        // Add notification
        FanFlow_Database::add_notification(
            $user_id,
            'payment_success',
            'Payment Successful',
            'Your subscription payment has been processed successfully.'
        );
    }

    /**
     * Handle subscription updated
     */
    private static function handle_subscription_updated( $subscription ) {
        $user_id = isset( $subscription['metadata']['user_id'] ) ? $subscription['metadata']['user_id'] : null;

        if ( ! $user_id ) {
            return;
        }

        // Update subscription
        $sub = FanFlow_Database::get_subscription( $user_id );

        if ( $sub ) {
            FanFlow_Database::update_subscription( $sub->id, array(
                'status'               => $subscription['status'],
                'current_period_start' => date( 'Y-m-d H:i:s', $subscription['current_period_start'] ),
                'current_period_end'   => date( 'Y-m-d H:i:s', $subscription['current_period_end'] ),
            ) );
        }
    }

    /**
     * Handle subscription deleted
     */
    private static function handle_subscription_deleted( $subscription ) {
        $user_id = isset( $subscription['metadata']['user_id'] ) ? $subscription['metadata']['user_id'] : null;

        if ( ! $user_id ) {
            return;
        }

        // Update member status
        FanFlow_Database::upsert_member( $user_id, array(
            'subscription_status' => 'canceled',
        ) );

        // Add notification
        FanFlow_Database::add_notification(
            $user_id,
            'subscription_canceled',
            'Subscription Canceled',
            'Your subscription has been canceled.'
        );
    }

    /**
     * Handle invoice paid
     */
    private static function handle_invoice_paid( $invoice ) {
        $user_id = isset( $invoice['metadata']['user_id'] ) ? $invoice['metadata']['user_id'] : null;

        if ( ! $user_id ) {
            return;
        }

        // Add notification
        FanFlow_Database::add_notification(
            $user_id,
            'invoice_paid',
            'Invoice Paid',
            'Your monthly invoice has been paid.'
        );
    }

    /**
     * Create payment via REST API
     */
    public static function create_payment( $request ) {
        $user_id = get_current_user_id();
        $tier = $request->get_param( 'tier' );

        $result = self::create_payment_intent( $user_id, $tier );

        if ( is_wp_error( $result ) ) {
            return new WP_REST_Response( array(
                'success' => false,
                'error'   => $result->get_error_message(),
            ), 400 );
        }

        return new WP_REST_Response( array(
            'success'       => true,
            'client_secret' => $result['client_secret'],
            'payment_intent_id' => $result['id'],
        ) );
    }
}
