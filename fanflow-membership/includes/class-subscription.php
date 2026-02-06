<?php
/**
 * FanFlow Subscription Class
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_Subscription {
    /**
     * Initialize subscription system
     */
    public static function init() {
        // Setup scheduled tasks
        if ( ! wp_next_scheduled( 'fanflow_check_subscriptions' ) ) {
            wp_schedule_event( time(), 'hourly', 'fanflow_check_subscriptions' );
        }

        add_action( 'fanflow_check_subscriptions', array( __CLASS__, 'check_subscriptions' ) );
    }

    /**
     * Count active subscriptions
     */
    public static function count_active() {
        global $wpdb;

        return (int) $wpdb->get_var(
            "SELECT COUNT(*) FROM {$wpdb->prefix}fanflow_subscriptions WHERE status IN ('active', 'trialing')"
        );
    }

    /**
     * Get monthly revenue
     */
    public static function get_monthly_revenue() {
        global $wpdb;

        $result = $wpdb->get_var(
            "SELECT SUM(amount) FROM {$wpdb->prefix}fanflow_subscriptions WHERE status IN ('active', 'trialing') AND MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())"
        );

        return $result ? $result : 0;
    }

    /**
     * Get subscription by user ID
     */
    public static function get( $user_id ) {
        return FanFlow_Database::get_subscription( $user_id );
    }

    /**
     * Create subscription
     */
    public static function create( $user_id, $tier, $payment_method_id ) {
        return FanFlow_Stripe::create_subscription( $user_id, $tier, $payment_method_id );
    }

    /**
     * Cancel subscription
     */
    public static function cancel( $user_id ) {
        $subscription = self::get( $user_id );

        if ( ! $subscription ) {
            return new WP_Error( 'subscription_not_found', 'Subscription not found' );
        }

        $stripe_key = get_option( 'fanflow_stripe_secret_key' );

        if ( ! $stripe_key ) {
            return new WP_Error( 'stripe_not_configured', 'Stripe is not configured' );
        }

        // Cancel subscription in Stripe
        $response = wp_remote_post( 
            'https://api.stripe.com/v1/subscriptions/' . $subscription->stripe_subscription_id . '/cancel',
            array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . $stripe_key,
                ),
            )
        );

        if ( is_wp_error( $response ) ) {
            return new WP_Error( 'stripe_error', $response->get_error_message() );
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $body['error'] ) ) {
            return new WP_Error( 'stripe_error', $body['error']['message'] );
        }

        // Update subscription status
        FanFlow_Database::update_subscription( $subscription->id, array(
            'status'      => 'canceled',
            'canceled_at' => date( 'Y-m-d H:i:s' ),
        ) );

        // Update member status
        FanFlow_Database::upsert_member( $user_id, array(
            'subscription_status' => 'canceled',
        ) );

        // Add notification
        FanFlow_Database::add_notification(
            $user_id,
            'subscription_canceled',
            'Subscription Canceled',
            'Your subscription has been canceled. You can reactivate it anytime.'
        );

        return true;
    }

    /**
     * Reactivate subscription
     */
    public static function reactivate( $user_id ) {
        $subscription = self::get( $user_id );

        if ( ! $subscription ) {
            return new WP_Error( 'subscription_not_found', 'Subscription not found' );
        }

        $stripe_key = get_option( 'fanflow_stripe_secret_key' );

        if ( ! $stripe_key ) {
            return new WP_Error( 'stripe_not_configured', 'Stripe is not configured' );
        }

        // Update subscription in Stripe
        $response = wp_remote_post( 
            'https://api.stripe.com/v1/subscriptions/' . $subscription->stripe_subscription_id,
            array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . $stripe_key,
                    'Content-Type'  => 'application/x-www-form-urlencoded',
                ),
                'body' => array(
                    'cancel_at_period_end' => 'false',
                ),
            )
        );

        if ( is_wp_error( $response ) ) {
            return new WP_Error( 'stripe_error', $response->get_error_message() );
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );

        if ( isset( $body['error'] ) ) {
            return new WP_Error( 'stripe_error', $body['error']['message'] );
        }

        // Update subscription status
        FanFlow_Database::update_subscription( $subscription->id, array(
            'status'      => 'active',
            'canceled_at' => null,
        ) );

        // Update member status
        FanFlow_Database::upsert_member( $user_id, array(
            'subscription_status' => 'active',
        ) );

        // Add notification
        FanFlow_Database::add_notification(
            $user_id,
            'subscription_reactivated',
            'Subscription Reactivated',
            'Your subscription has been reactivated. Welcome back!'
        );

        return true;
    }

    /**
     * Upgrade subscription
     */
    public static function upgrade( $user_id, $new_tier ) {
        $subscription = self::get( $user_id );

        if ( ! $subscription ) {
            return new WP_Error( 'subscription_not_found', 'Subscription not found' );
        }

        // TODO: Implement upgrade logic with Stripe
        // This would involve updating the subscription in Stripe and prorating charges

        return true;
    }

    /**
     * Check subscriptions status
     */
    public static function check_subscriptions() {
        global $wpdb;

        // Get all active subscriptions
        $subscriptions = $wpdb->get_results(
            "SELECT * FROM {$wpdb->prefix}fanflow_subscriptions WHERE status = 'active' AND current_period_end <= DATE_ADD(NOW(), INTERVAL 7 DAY)"
        );

        foreach ( $subscriptions as $subscription ) {
            // Send renewal reminder
            FanFlow_Database::add_notification(
                $subscription->user_id,
                'subscription_renewing',
                'Subscription Renewing Soon',
                'Your subscription will renew on ' . date( 'M d, Y', strtotime( $subscription->current_period_end ) )
            );
        }
    }

    /**
     * Get subscription status
     */
    public static function get_subscription_status( $request ) {
        $user_id = get_current_user_id();

        if ( ! $user_id ) {
            return new WP_REST_Response( array(
                'success' => false,
                'error'   => 'User not logged in',
            ), 401 );
        }

        $subscription = self::get( $user_id );
        $member = FanFlow_Database::get_member( $user_id );

        return new WP_REST_Response( array(
            'success'       => true,
            'subscription'  => $subscription,
            'member'        => $member,
            'is_member'     => fanflow_is_member( $user_id ),
            'tier'          => fanflow_get_subscription_tier( $user_id ),
            'status'        => fanflow_get_subscription_status( $user_id ),
        ) );
    }
}
