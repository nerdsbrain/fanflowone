<?php
/**
 * FanFlow Helper Functions
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check if user is a member
 */
function fanflow_is_member( $user_id = null ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    if ( ! $user_id ) {
        return false;
    }

    $member = FanFlow_Database::get_member( $user_id );

    if ( ! $member ) {
        return false;
    }

    return in_array( $member->subscription_status, array( 'active', 'trialing' ) );
}

/**
 * Get member subscription tier
 */
function fanflow_get_subscription_tier( $user_id = null ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    if ( ! $user_id ) {
        return null;
    }

    $member = FanFlow_Database::get_member( $user_id );

    if ( ! $member ) {
        return null;
    }

    return $member->subscription_tier;
}

/**
 * Get member subscription status
 */
function fanflow_get_subscription_status( $user_id = null ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    if ( ! $user_id ) {
        return null;
    }

    $member = FanFlow_Database::get_member( $user_id );

    if ( ! $member ) {
        return null;
    }

    return $member->subscription_status;
}

/**
 * Get member notifications
 */
function fanflow_get_notifications( $user_id = null, $limit = 10 ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    if ( ! $user_id ) {
        return array();
    }

    return FanFlow_Database::get_notifications( $user_id, $limit );
}

/**
 * Get member platform connections
 */
function fanflow_get_platform_connections( $user_id = null ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    if ( ! $user_id ) {
        return array();
    }

    return FanFlow_Database::get_platform_connections( $user_id );
}

/**
 * Get member analytics
 */
function fanflow_get_analytics( $user_id = null, $platform = null, $days = 30 ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    if ( ! $user_id ) {
        return array();
    }

    return FanFlow_Database::get_analytics( $user_id, $platform, $days );
}

/**
 * Format currency
 */
function fanflow_format_currency( $amount, $currency = 'USD' ) {
    return wp_kses_post( sprintf( '%s %s', $currency, number_format( $amount, 2 ) ) );
}

/**
 * Get subscription pricing
 */
function fanflow_get_pricing( $tier ) {
    $pricing = array(
        'starter' => array(
            'name'   => esc_html__( 'Starter', 'fanflow-membership' ),
            'amount' => 1.00,
            'description' => esc_html__( 'Single platform growth', 'fanflow-membership' ),
        ),
        'premium' => array(
            'name'   => esc_html__( 'Premium', 'fanflow-membership' ),
            'amount' => 7.00,
            'description' => esc_html__( 'Full automation across all platforms', 'fanflow-membership' ),
        ),
    );

    return isset( $pricing[ $tier ] ) ? $pricing[ $tier ] : null;
}

/**
 * Redirect non-members to pricing page
 */
function fanflow_require_membership() {
    if ( ! is_user_logged_in() ) {
        wp_redirect( wp_login_url( get_permalink() ) );
        exit;
    }

    if ( ! fanflow_is_member() ) {
        wp_redirect( home_url( '/pricing' ) );
        exit;
    }
}

/**
 * Get member dashboard URL
 */
function fanflow_get_dashboard_url( $user_id = null ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    return home_url( '/dashboard' );
}

/**
 * Get member profile URL
 */
function fanflow_get_profile_url( $user_id = null ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    return home_url( '/profile' );
}

/**
 * Check if user has premium tier
 */
function fanflow_is_premium( $user_id = null ) {
    $tier = fanflow_get_subscription_tier( $user_id );
    return $tier === 'premium';
}

/**
 * Check if user has starter tier
 */
function fanflow_is_starter( $user_id = null ) {
    $tier = fanflow_get_subscription_tier( $user_id );
    return $tier === 'starter';
}

/**
 * Add member notification
 */
function fanflow_add_notification( $user_id, $type, $title, $message, $platform = null ) {
    return FanFlow_Database::add_notification( $user_id, $type, $title, $message, $platform );
}

/**
 * Get unread notification count
 */
function fanflow_get_unread_notification_count( $user_id = null ) {
    if ( ! $user_id ) {
        $user_id = get_current_user_id();
    }

    if ( ! $user_id ) {
        return 0;
    }

    global $wpdb;

    return (int) $wpdb->get_var( $wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}fanflow_notifications WHERE user_id = %d AND is_read = 0",
        $user_id
    ) );
}

/**
 * Sanitize and validate subscription tier
 */
function fanflow_validate_tier( $tier ) {
    $valid_tiers = array( 'starter', 'premium' );
    return in_array( $tier, $valid_tiers ) ? $tier : null;
}
