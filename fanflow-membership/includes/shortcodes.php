<?php
/**
 * FanFlow Shortcodes
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Pricing table shortcode
 * Usage: [fanflow_pricing]
 */
add_shortcode( 'fanflow_pricing', function() {
    ob_start();
    ?>
    <div class="fanflow-pricing-table">
        <div class="pricing-card starter">
            <h3><?php esc_html_e( 'Starter', 'fanflow-membership' ); ?></h3>
            <div class="price">$1<span>/month</span></div>
            <p><?php esc_html_e( 'Single platform growth', 'fanflow-membership' ); ?></p>
            <ul>
                <li>✓ <?php esc_html_e( 'Connect 1 Platform', 'fanflow-membership' ); ?></li>
                <li>✓ <?php esc_html_e( 'Basic Analytics', 'fanflow-membership' ); ?></li>
                <li>✓ <?php esc_html_e( 'Growth Tracking', 'fanflow-membership' ); ?></li>
                <li>✓ <?php esc_html_e( 'Notifications', 'fanflow-membership' ); ?></li>
            </ul>
            <button class="fanflow-subscribe-btn" data-tier="starter">
                <?php esc_html_e( 'Get Started', 'fanflow-membership' ); ?>
            </button>
        </div>

        <div class="pricing-card premium">
            <h3><?php esc_html_e( 'Premium', 'fanflow-membership' ); ?></h3>
            <div class="price">$7<span>/month</span></div>
            <p><?php esc_html_e( 'Full automation across all platforms', 'fanflow-membership' ); ?></p>
            <ul>
                <li>✓ <?php esc_html_e( 'All 7 Platforms', 'fanflow-membership' ); ?></li>
                <li>✓ <?php esc_html_e( 'Advanced Analytics', 'fanflow-membership' ); ?></li>
                <li>✓ <?php esc_html_e( 'Engagement Automation', 'fanflow-membership' ); ?></li>
                <li>✓ <?php esc_html_e( 'Content Optimization', 'fanflow-membership' ); ?></li>
                <li>✓ <?php esc_html_e( 'Priority Support', 'fanflow-membership' ); ?></li>
            </ul>
            <button class="fanflow-subscribe-btn" data-tier="premium">
                <?php esc_html_e( 'Start Premium', 'fanflow-membership' ); ?>
            </button>
        </div>
    </div>
    <?php
    return ob_get_clean();
});

/**
 * Dashboard shortcode
 * Usage: [fanflow_dashboard]
 */
add_shortcode( 'fanflow_dashboard', function() {
    if ( ! is_user_logged_in() ) {
        return '<p>' . esc_html__( 'Please log in to view your dashboard.', 'fanflow-membership' ) . '</p>';
    }

    if ( ! fanflow_is_member() ) {
        return '<p>' . esc_html__( 'Please subscribe to access the dashboard.', 'fanflow-membership' ) . '</p>';
    }

    $user_id = get_current_user_id();
    $data = FanFlow_Member::get_dashboard_data( $user_id );

    ob_start();
    ?>
    <div class="fanflow-dashboard">
        <div class="dashboard-header">
            <h2><?php esc_html_e( 'Dashboard', 'fanflow-membership' ); ?></h2>
            <p><?php echo esc_html( sprintf( 'Welcome, %s!', $data['member']['display_name'] ) ); ?></p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <h4><?php esc_html_e( 'Subscription Tier', 'fanflow-membership' ); ?></h4>
                <p><?php echo esc_html( FanFlow_Member::get_tier_name( $data['member']['subscription_tier'] ) ); ?></p>
            </div>

            <div class="stat-card">
                <h4><?php esc_html_e( 'Status', 'fanflow-membership' ); ?></h4>
                <p><?php echo esc_html( FanFlow_Member::get_status_label( $data['member']['subscription_status'] ) ); ?></p>
            </div>

            <div class="stat-card">
                <h4><?php esc_html_e( 'Connected Platforms', 'fanflow-membership' ); ?></h4>
                <p><?php echo esc_html( count( $data['platforms'] ) ); ?></p>
            </div>

            <div class="stat-card">
                <h4><?php esc_html_e( 'Notifications', 'fanflow-membership' ); ?></h4>
                <p><?php echo esc_html( count( $data['notifications'] ) ); ?></p>
            </div>
        </div>

        <div class="dashboard-section">
            <h3><?php esc_html_e( 'Recent Notifications', 'fanflow-membership' ); ?></h3>
            <?php
            if ( ! empty( $data['notifications'] ) ) {
                echo '<ul class="notifications-list">';
                foreach ( $data['notifications'] as $notification ) {
                    echo '<li>';
                    echo '<strong>' . esc_html( $notification->title ) . '</strong>';
                    echo '<p>' . esc_html( $notification->message ) . '</p>';
                    echo '<small>' . esc_html( date( 'M d, Y H:i', strtotime( $notification->created_at ) ) ) . '</small>';
                    echo '</li>';
                }
                echo '</ul>';
            } else {
                echo '<p>' . esc_html__( 'No notifications yet.', 'fanflow-membership' ) . '</p>';
            }
            ?>
        </div>

        <div class="dashboard-section">
            <h3><?php esc_html_e( 'Connected Platforms', 'fanflow-membership' ); ?></h3>
            <?php
            if ( ! empty( $data['platforms'] ) ) {
                echo '<ul class="platforms-list">';
                foreach ( $data['platforms'] as $platform ) {
                    echo '<li>';
                    echo '<strong>' . esc_html( ucfirst( $platform->platform ) ) . '</strong>';
                    echo '<p>' . esc_html__( 'Connected on', 'fanflow-membership' ) . ' ' . esc_html( date( 'M d, Y', strtotime( $platform->created_at ) ) ) . '</p>';
                    echo '</li>';
                }
                echo '</ul>';
            } else {
                echo '<p>' . esc_html__( 'No platforms connected yet.', 'fanflow-membership' ) . '</p>';
            }
            ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
});

/**
 * Subscription status shortcode
 * Usage: [fanflow_subscription_status]
 */
add_shortcode( 'fanflow_subscription_status', function() {
    if ( ! is_user_logged_in() ) {
        return '<p>' . esc_html__( 'Please log in.', 'fanflow-membership' ) . '</p>';
    }

    $user_id = get_current_user_id();
    $subscription = FanFlow_Database::get_subscription( $user_id );

    if ( ! $subscription ) {
        return '<p>' . esc_html__( 'No active subscription.', 'fanflow-membership' ) . '</p>';
    }

    ob_start();
    ?>
    <div class="fanflow-subscription-status">
        <h3><?php esc_html_e( 'Subscription Status', 'fanflow-membership' ); ?></h3>
        <table>
            <tr>
                <td><?php esc_html_e( 'Tier:', 'fanflow-membership' ); ?></td>
                <td><?php echo esc_html( FanFlow_Member::get_tier_name( $subscription->tier ) ); ?></td>
            </tr>
            <tr>
                <td><?php esc_html_e( 'Status:', 'fanflow-membership' ); ?></td>
                <td><?php echo esc_html( FanFlow_Member::get_status_label( $subscription->status ) ); ?></td>
            </tr>
            <tr>
                <td><?php esc_html_e( 'Amount:', 'fanflow-membership' ); ?></td>
                <td><?php echo esc_html( fanflow_format_currency( $subscription->amount ) ); ?></td>
            </tr>
            <tr>
                <td><?php esc_html_e( 'Renews:', 'fanflow-membership' ); ?></td>
                <td><?php echo esc_html( date( 'M d, Y', strtotime( $subscription->current_period_end ) ) ); ?></td>
            </tr>
        </table>

        <?php
        if ( $subscription->status === 'active' ) {
            ?>
            <button class="fanflow-cancel-subscription-btn" data-user-id="<?php echo esc_attr( $user_id ); ?>">
                <?php esc_html_e( 'Cancel Subscription', 'fanflow-membership' ); ?>
            </button>
            <?php
        } elseif ( $subscription->status === 'canceled' ) {
            ?>
            <button class="fanflow-reactivate-subscription-btn" data-user-id="<?php echo esc_attr( $user_id ); ?>">
                <?php esc_html_e( 'Reactivate Subscription', 'fanflow-membership' ); ?>
            </button>
            <?php
        }
        ?>
    </div>
    <?php
    return ob_get_clean();
});

/**
 * Member only shortcode
 * Usage: [fanflow_member_only]Content here[/fanflow_member_only]
 */
add_shortcode( 'fanflow_member_only', function( $atts, $content ) {
    if ( ! fanflow_is_member() ) {
        return '';
    }

    return do_shortcode( $content );
});

/**
 * Non-member only shortcode
 * Usage: [fanflow_non_member_only]Content here[/fanflow_non_member_only]
 */
add_shortcode( 'fanflow_non_member_only', function( $atts, $content ) {
    if ( fanflow_is_member() ) {
        return '';
    }

    return do_shortcode( $content );
});
