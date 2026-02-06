<?php
/**
 * FanFlow Member Class
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_Member {
    /**
     * Initialize member system
     */
    public static function init() {
        // Hook user registration
        add_action( 'user_register', array( __CLASS__, 'on_user_register' ) );

        // Hook user deletion
        add_action( 'delete_user', array( __CLASS__, 'on_user_delete' ) );
    }

    /**
     * Handle user registration
     */
    public static function on_user_register( $user_id ) {
        // Create member record
        FanFlow_Database::upsert_member( $user_id, array(
            'subscription_tier'   => 'none',
            'subscription_status' => 'inactive',
        ) );
    }

    /**
     * Handle user deletion
     */
    public static function on_user_delete( $user_id ) {
        global $wpdb;

        // Delete member record
        $wpdb->delete( "{$wpdb->prefix}fanflow_members", array( 'user_id' => $user_id ) );

        // Delete subscriptions
        $wpdb->delete( "{$wpdb->prefix}fanflow_subscriptions", array( 'user_id' => $user_id ) );

        // Delete notifications
        $wpdb->delete( "{$wpdb->prefix}fanflow_notifications", array( 'user_id' => $user_id ) );

        // Delete platform connections
        $wpdb->delete( "{$wpdb->prefix}fanflow_platform_connections", array( 'user_id' => $user_id ) );

        // Delete analytics
        $wpdb->delete( "{$wpdb->prefix}fanflow_analytics", array( 'user_id' => $user_id ) );
    }

    /**
     * Count all members
     */
    public static function count_all() {
        global $wpdb;

        return (int) $wpdb->get_var(
            "SELECT COUNT(*) FROM {$wpdb->prefix}fanflow_members"
        );
    }

    /**
     * Count active members
     */
    public static function count_active() {
        global $wpdb;

        return (int) $wpdb->get_var(
            "SELECT COUNT(*) FROM {$wpdb->prefix}fanflow_members WHERE subscription_status IN ('active', 'trialing')"
        );
    }

    /**
     * Get all members
     */
    public static function get_all( $limit = 50, $offset = 0 ) {
        global $wpdb;

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}fanflow_members LIMIT %d OFFSET %d",
            $limit,
            $offset
        ) );
    }

    /**
     * Get member by user ID
     */
    public static function get( $user_id ) {
        return FanFlow_Database::get_member( $user_id );
    }

    /**
     * Update member
     */
    public static function update( $user_id, $data ) {
        return FanFlow_Database::upsert_member( $user_id, $data );
    }

    /**
     * Get member with user data
     */
    public static function get_with_user_data( $user_id ) {
        $member = self::get( $user_id );

        if ( ! $member ) {
            return null;
        }

        $user = get_userdata( $user_id );

        return array_merge( (array) $member, array(
            'user_login' => $user->user_login,
            'user_email' => $user->user_email,
            'display_name' => $user->display_name,
        ) );
    }

    /**
     * Get member tier name
     */
    public static function get_tier_name( $tier ) {
        $tiers = array(
            'starter' => esc_html__( 'Starter', 'fanflow-membership' ),
            'premium' => esc_html__( 'Premium', 'fanflow-membership' ),
            'none'    => esc_html__( 'None', 'fanflow-membership' ),
        );

        return isset( $tiers[ $tier ] ) ? $tiers[ $tier ] : $tier;
    }

    /**
     * Get member status label
     */
    public static function get_status_label( $status ) {
        $statuses = array(
            'active'    => esc_html__( 'Active', 'fanflow-membership' ),
            'inactive'  => esc_html__( 'Inactive', 'fanflow-membership' ),
            'trialing'  => esc_html__( 'Trialing', 'fanflow-membership' ),
            'canceled'  => esc_html__( 'Canceled', 'fanflow-membership' ),
            'suspended' => esc_html__( 'Suspended', 'fanflow-membership' ),
        );

        return isset( $statuses[ $status ] ) ? $statuses[ $status ] : $status;
    }

    /**
     * Get member status color
     */
    public static function get_status_color( $status ) {
        $colors = array(
            'active'    => '#00f5ff',
            'inactive'  => '#606060',
            'trialing'  => '#ff006e',
            'canceled'  => '#a0a0a0',
            'suspended' => '#ff006e',
        );

        return isset( $colors[ $status ] ) ? $colors[ $status ] : '#606060';
    }

    /**
     * Get member dashboard data
     */
    public static function get_dashboard_data( $user_id ) {
        $member = self::get_with_user_data( $user_id );

        if ( ! $member ) {
            return null;
        }

        $subscription = FanFlow_Database::get_subscription( $user_id );
        $notifications = FanFlow_Database::get_notifications( $user_id, 5 );
        $platforms = FanFlow_Database::get_platform_connections( $user_id );
        $analytics = FanFlow_Database::get_analytics( $user_id, null, 30 );

        return array(
            'member'        => $member,
            'subscription'  => $subscription,
            'notifications' => $notifications,
            'platforms'     => $platforms,
            'analytics'     => $analytics,
        );
    }
}
