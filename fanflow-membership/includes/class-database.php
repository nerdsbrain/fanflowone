<?php
/**
 * FanFlow Database Class
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_Database {
    /**
     * Initialize database
     */
    public static function init() {
        // Hook to create tables on plugin activation
        register_activation_hook( FANFLOW_MEMBERSHIP_BASENAME, array( __CLASS__, 'create_tables' ) );
    }

    /**
     * Create database tables
     */
    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Members table
        $members_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}fanflow_members (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            subscription_tier VARCHAR(20) DEFAULT 'none',
            subscription_status VARCHAR(50) DEFAULT 'inactive',
            stripe_customer_id VARCHAR(255),
            stripe_subscription_id VARCHAR(255),
            platforms_connected LONGTEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY user_id (user_id),
            KEY subscription_status (subscription_status)
        ) $charset_collate;";

        // Subscriptions table
        $subscriptions_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}fanflow_subscriptions (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            tier VARCHAR(20) NOT NULL,
            stripe_subscription_id VARCHAR(255),
            stripe_payment_intent_id VARCHAR(255),
            status VARCHAR(50) DEFAULT 'pending',
            amount DECIMAL(10, 2),
            currency VARCHAR(3) DEFAULT 'USD',
            billing_cycle_anchor DATETIME,
            current_period_start DATETIME,
            current_period_end DATETIME,
            cancel_at_period_end TINYINT(1) DEFAULT 0,
            canceled_at DATETIME,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY status (status),
            KEY stripe_subscription_id (stripe_subscription_id)
        ) $charset_collate;";

        // Analytics table
        $analytics_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}fanflow_analytics (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            platform VARCHAR(50),
            followers_count INT,
            engagement_rate DECIMAL(5, 2),
            growth_rate DECIMAL(5, 2),
            recorded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY platform (platform),
            KEY recorded_at (recorded_at)
        ) $charset_collate;";

        // Notifications table
        $notifications_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}fanflow_notifications (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            type VARCHAR(50),
            title VARCHAR(255),
            message LONGTEXT,
            platform VARCHAR(50),
            is_read TINYINT(1) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY type (type),
            KEY is_read (is_read)
        ) $charset_collate;";

        // Platform connections table
        $platforms_table = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}fanflow_platform_connections (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            platform VARCHAR(50) NOT NULL,
            platform_user_id VARCHAR(255),
            access_token VARCHAR(500),
            refresh_token VARCHAR(500),
            token_expires_at DATETIME,
            is_connected TINYINT(1) DEFAULT 0,
            last_synced DATETIME,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY platform (platform),
            UNIQUE KEY user_platform (user_id, platform)
        ) $charset_collate;";

        // Execute table creation queries
        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

        dbDelta( $members_table );
        dbDelta( $subscriptions_table );
        dbDelta( $analytics_table );
        dbDelta( $notifications_table );
        dbDelta( $platforms_table );
    }

    /**
     * Get member data
     */
    public static function get_member( $user_id ) {
        global $wpdb;

        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}fanflow_members WHERE user_id = %d",
            $user_id
        ) );
    }

    /**
     * Create or update member
     */
    public static function upsert_member( $user_id, $data ) {
        global $wpdb;

        $existing = self::get_member( $user_id );

        if ( $existing ) {
            $wpdb->update(
                "{$wpdb->prefix}fanflow_members",
                $data,
                array( 'user_id' => $user_id ),
                array_fill( 0, count( $data ), '%s' ),
                array( '%d' )
            );
        } else {
            $data['user_id'] = $user_id;
            $wpdb->insert(
                "{$wpdb->prefix}fanflow_members",
                $data
            );
        }
    }

    /**
     * Get subscription data
     */
    public static function get_subscription( $user_id ) {
        global $wpdb;

        return $wpdb->get_row( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}fanflow_subscriptions WHERE user_id = %d ORDER BY created_at DESC LIMIT 1",
            $user_id
        ) );
    }

    /**
     * Create subscription
     */
    public static function create_subscription( $user_id, $data ) {
        global $wpdb;

        $data['user_id'] = $user_id;

        return $wpdb->insert(
            "{$wpdb->prefix}fanflow_subscriptions",
            $data
        );
    }

    /**
     * Update subscription
     */
    public static function update_subscription( $subscription_id, $data ) {
        global $wpdb;

        return $wpdb->update(
            "{$wpdb->prefix}fanflow_subscriptions",
            $data,
            array( 'id' => $subscription_id )
        );
    }

    /**
     * Add notification
     */
    public static function add_notification( $user_id, $type, $title, $message, $platform = null ) {
        global $wpdb;

        return $wpdb->insert(
            "{$wpdb->prefix}fanflow_notifications",
            array(
                'user_id'  => $user_id,
                'type'     => $type,
                'title'    => $title,
                'message'  => $message,
                'platform' => $platform,
            )
        );
    }

    /**
     * Get user notifications
     */
    public static function get_notifications( $user_id, $limit = 10 ) {
        global $wpdb;

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}fanflow_notifications WHERE user_id = %d ORDER BY created_at DESC LIMIT %d",
            $user_id,
            $limit
        ) );
    }

    /**
     * Mark notification as read
     */
    public static function mark_notification_read( $notification_id ) {
        global $wpdb;

        return $wpdb->update(
            "{$wpdb->prefix}fanflow_notifications",
            array( 'is_read' => 1 ),
            array( 'id' => $notification_id )
        );
    }

    /**
     * Add platform connection
     */
    public static function add_platform_connection( $user_id, $platform, $data ) {
        global $wpdb;

        $data['user_id'] = $user_id;
        $data['platform'] = $platform;

        return $wpdb->insert(
            "{$wpdb->prefix}fanflow_platform_connections",
            $data
        );
    }

    /**
     * Get platform connections
     */
    public static function get_platform_connections( $user_id ) {
        global $wpdb;

        return $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}fanflow_platform_connections WHERE user_id = %d AND is_connected = 1",
            $user_id
        ) );
    }

    /**
     * Add analytics record
     */
    public static function add_analytics( $user_id, $platform, $followers, $engagement_rate, $growth_rate ) {
        global $wpdb;

        return $wpdb->insert(
            "{$wpdb->prefix}fanflow_analytics",
            array(
                'user_id'         => $user_id,
                'platform'        => $platform,
                'followers_count' => $followers,
                'engagement_rate' => $engagement_rate,
                'growth_rate'     => $growth_rate,
            )
        );
    }

    /**
     * Get analytics data
     */
    public static function get_analytics( $user_id, $platform = null, $days = 30 ) {
        global $wpdb;

        $query = "SELECT * FROM {$wpdb->prefix}fanflow_analytics WHERE user_id = %d AND recorded_at >= DATE_SUB(NOW(), INTERVAL %d DAY)";
        $params = array( $user_id, $days );

        if ( $platform ) {
            $query .= " AND platform = %s";
            $params[] = $platform;
        }

        $query .= " ORDER BY recorded_at DESC";

        return $wpdb->get_results( $wpdb->prepare( $query, ...$params ) );
    }
}
