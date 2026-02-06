<?php
/**
 * FanFlow AJAX Handlers
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_AJAX {
    /**
     * Initialize AJAX handlers
     */
    public static function init() {
        // Subscription actions
        add_action( 'wp_ajax_fanflow_cancel_subscription', array( __CLASS__, 'cancel_subscription' ) );
        add_action( 'wp_ajax_fanflow_reactivate_subscription', array( __CLASS__, 'reactivate_subscription' ) );
        add_action( 'wp_ajax_fanflow_create_subscription', array( __CLASS__, 'create_subscription' ) );
        add_action( 'wp_ajax_fanflow_get_subscription_status', array( __CLASS__, 'get_subscription_status' ) );

        // Notification actions
        add_action( 'wp_ajax_fanflow_mark_notification_read', array( __CLASS__, 'mark_notification_read' ) );
        add_action( 'wp_ajax_fanflow_get_notifications', array( __CLASS__, 'get_notifications' ) );

        // Platform actions
        add_action( 'wp_ajax_fanflow_connect_platform', array( __CLASS__, 'connect_platform' ) );
        add_action( 'wp_ajax_fanflow_disconnect_platform', array( __CLASS__, 'disconnect_platform' ) );
        add_action( 'wp_ajax_fanflow_get_platforms', array( __CLASS__, 'get_platforms' ) );

        // Analytics actions
        add_action( 'wp_ajax_fanflow_get_analytics', array( __CLASS__, 'get_analytics' ) );
    }

    /**
     * Cancel subscription via AJAX
     */
    public static function cancel_subscription() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $result = FanFlow_Subscription::cancel( $user_id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        wp_send_json_success( 'Subscription canceled successfully' );
    }

    /**
     * Reactivate subscription via AJAX
     */
    public static function reactivate_subscription() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $result = FanFlow_Subscription::reactivate( $user_id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        wp_send_json_success( 'Subscription reactivated successfully' );
    }

    /**
     * Create subscription via AJAX
     */
    public static function create_subscription() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $tier = sanitize_text_field( $_POST['tier'] ?? '' );
        $payment_method_id = sanitize_text_field( $_POST['payment_method_id'] ?? '' );

        if ( ! $tier || ! $payment_method_id ) {
            wp_send_json_error( 'Missing required fields' );
        }

        $tier = fanflow_validate_tier( $tier );

        if ( ! $tier ) {
            wp_send_json_error( 'Invalid subscription tier' );
        }

        $result = FanFlow_Subscription::create( $user_id, $tier, $payment_method_id );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( $result->get_error_message() );
        }

        wp_send_json_success( array(
            'message' => 'Subscription created successfully',
            'subscription' => $result,
        ) );
    }

    /**
     * Get subscription status via AJAX
     */
    public static function get_subscription_status() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $subscription = FanFlow_Database::get_subscription( $user_id );
        $member = FanFlow_Database::get_member( $user_id );

        wp_send_json_success( array(
            'subscription' => $subscription,
            'member' => $member,
            'is_member' => fanflow_is_member( $user_id ),
            'tier' => fanflow_get_subscription_tier( $user_id ),
        ) );
    }

    /**
     * Mark notification as read via AJAX
     */
    public static function mark_notification_read() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $notification_id = intval( $_POST['notification_id'] ?? 0 );

        if ( ! $notification_id ) {
            wp_send_json_error( 'Invalid notification ID' );
        }

        FanFlow_Database::mark_notification_read( $notification_id );

        wp_send_json_success( 'Notification marked as read' );
    }

    /**
     * Get notifications via AJAX
     */
    public static function get_notifications() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $limit = intval( $_POST['limit'] ?? 10 );

        $notifications = FanFlow_Database::get_notifications( $user_id, $limit );

        wp_send_json_success( array(
            'notifications' => $notifications,
            'count' => count( $notifications ),
        ) );
    }

    /**
     * Connect platform via AJAX
     */
    public static function connect_platform() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $platform = sanitize_text_field( $_POST['platform'] ?? '' );
        $access_token = sanitize_text_field( $_POST['access_token'] ?? '' );

        if ( ! $platform || ! $access_token ) {
            wp_send_json_error( 'Missing required fields' );
        }

        $valid_platforms = array( 'youtube', 'tiktok', 'instagram', 'onlyfans', 'fansly', 'manyvids', 'facebook' );

        if ( ! in_array( $platform, $valid_platforms ) ) {
            wp_send_json_error( 'Invalid platform' );
        }

        FanFlow_Database::add_platform_connection( $user_id, $platform, array(
            'access_token'  => $access_token,
            'is_connected'  => 1,
            'last_synced'   => date( 'Y-m-d H:i:s' ),
        ) );

        // Add notification
        FanFlow_Database::add_notification(
            $user_id,
            'platform_connected',
            ucfirst( $platform ) . ' Connected',
            'Your ' . ucfirst( $platform ) . ' account has been successfully connected.'
        );

        wp_send_json_success( array(
            'message' => 'Platform connected successfully',
            'platform' => $platform,
        ) );
    }

    /**
     * Disconnect platform via AJAX
     */
    public static function disconnect_platform() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $platform = sanitize_text_field( $_POST['platform'] ?? '' );

        if ( ! $platform ) {
            wp_send_json_error( 'Missing platform' );
        }

        global $wpdb;

        $wpdb->update(
            "{$wpdb->prefix}fanflow_platform_connections",
            array( 'is_connected' => 0 ),
            array(
                'user_id'  => $user_id,
                'platform' => $platform,
            )
        );

        // Add notification
        FanFlow_Database::add_notification(
            $user_id,
            'platform_disconnected',
            ucfirst( $platform ) . ' Disconnected',
            'Your ' . ucfirst( $platform ) . ' account has been disconnected.'
        );

        wp_send_json_success( 'Platform disconnected successfully' );
    }

    /**
     * Get platforms via AJAX
     */
    public static function get_platforms() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $platforms = FanFlow_Database::get_platform_connections( $user_id );

        wp_send_json_success( array(
            'platforms' => $platforms,
            'count' => count( $platforms ),
        ) );
    }

    /**
     * Get analytics via AJAX
     */
    public static function get_analytics() {
        check_ajax_referer( 'fanflow_nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'User not logged in' );
        }

        $user_id = get_current_user_id();
        $platform = sanitize_text_field( $_POST['platform'] ?? null );
        $days = intval( $_POST['days'] ?? 30 );

        $analytics = FanFlow_Database::get_analytics( $user_id, $platform, $days );

        wp_send_json_success( array(
            'analytics' => $analytics,
            'count' => count( $analytics ),
        ) );
    }
}

// Initialize AJAX handlers
FanFlow_AJAX::init();
