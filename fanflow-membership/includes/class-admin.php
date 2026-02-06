<?php
/**
 * FanFlow Admin Class
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_Admin {
    /**
     * Render settings page
     */
    public static function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Unauthorized' );
        }

        // Save settings
        if ( isset( $_POST['fanflow_save_settings'] ) ) {
            check_admin_referer( 'fanflow_settings_nonce' );

            update_option( 'fanflow_stripe_secret_key', sanitize_text_field( $_POST['fanflow_stripe_secret_key'] ?? '' ) );
            update_option( 'fanflow_stripe_publishable_key', sanitize_text_field( $_POST['fanflow_stripe_publishable_key'] ?? '' ) );
            update_option( 'fanflow_stripe_price_starter', sanitize_text_field( $_POST['fanflow_stripe_price_starter'] ?? '' ) );
            update_option( 'fanflow_stripe_price_premium', sanitize_text_field( $_POST['fanflow_stripe_price_premium'] ?? '' ) );

            echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved successfully.', 'fanflow-membership' ) . '</p></div>';
        }

        $stripe_secret_key = get_option( 'fanflow_stripe_secret_key' );
        $stripe_publishable_key = get_option( 'fanflow_stripe_publishable_key' );
        $stripe_price_starter = get_option( 'fanflow_stripe_price_starter' );
        $stripe_price_premium = get_option( 'fanflow_stripe_price_premium' );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'FanFlow Settings', 'fanflow-membership' ); ?></h1>

            <form method="post" action="">
                <?php wp_nonce_field( 'fanflow_settings_nonce' ); ?>

                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="fanflow_stripe_secret_key">
                                <?php esc_html_e( 'Stripe Secret Key', 'fanflow-membership' ); ?>
                            </label>
                        </th>
                        <td>
                            <input type="password" id="fanflow_stripe_secret_key" name="fanflow_stripe_secret_key" value="<?php echo esc_attr( $stripe_secret_key ); ?>" class="regular-text" />
                            <p class="description">
                                <?php esc_html_e( 'Your Stripe secret API key for processing payments.', 'fanflow-membership' ); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="fanflow_stripe_publishable_key">
                                <?php esc_html_e( 'Stripe Publishable Key', 'fanflow-membership' ); ?>
                            </label>
                        </th>
                        <td>
                            <input type="text" id="fanflow_stripe_publishable_key" name="fanflow_stripe_publishable_key" value="<?php echo esc_attr( $stripe_publishable_key ); ?>" class="regular-text" />
                            <p class="description">
                                <?php esc_html_e( 'Your Stripe publishable API key for the payment form.', 'fanflow-membership' ); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="fanflow_stripe_price_starter">
                                <?php esc_html_e( 'Stripe Price ID - Starter ($1/month)', 'fanflow-membership' ); ?>
                            </label>
                        </th>
                        <td>
                            <input type="text" id="fanflow_stripe_price_starter" name="fanflow_stripe_price_starter" value="<?php echo esc_attr( $stripe_price_starter ); ?>" class="regular-text" />
                            <p class="description">
                                <?php esc_html_e( 'The Stripe price ID for the Starter subscription plan.', 'fanflow-membership' ); ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="fanflow_stripe_price_premium">
                                <?php esc_html_e( 'Stripe Price ID - Premium ($7/month)', 'fanflow-membership' ); ?>
                            </label>
                        </th>
                        <td>
                            <input type="text" id="fanflow_stripe_price_premium" name="fanflow_stripe_price_premium" value="<?php echo esc_attr( $stripe_price_premium ); ?>" class="regular-text" />
                            <p class="description">
                                <?php esc_html_e( 'The Stripe price ID for the Premium subscription plan.', 'fanflow-membership' ); ?>
                            </p>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" name="fanflow_save_settings" class="button button-primary">
                        <?php esc_html_e( 'Save Settings', 'fanflow-membership' ); ?>
                    </button>
                </p>
            </form>
        </div>
        <?php
    }

    /**
     * Render members page
     */
    public static function render_members_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Unauthorized' );
        }

        $members = FanFlow_Member::get_all( 50 );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'FanFlow Members', 'fanflow-membership' ); ?></h1>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'User', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Email', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Tier', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Joined', 'fanflow-membership' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ( $members as $member ) {
                        $user = get_userdata( $member->user_id );
                        $tier = FanFlow_Member::get_tier_name( $member->subscription_tier );
                        $status = FanFlow_Member::get_status_label( $member->subscription_status );
                        ?>
                        <tr>
                            <td><?php echo esc_html( $user->display_name ); ?></td>
                            <td><?php echo esc_html( $user->user_email ); ?></td>
                            <td><?php echo esc_html( $tier ); ?></td>
                            <td><span style="color: <?php echo esc_attr( FanFlow_Member::get_status_color( $member->subscription_status ) ); ?>;"><?php echo esc_html( $status ); ?></span></td>
                            <td><?php echo esc_html( date( 'M d, Y', strtotime( $member->created_at ) ) ); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Render subscriptions page
     */
    public static function render_subscriptions_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( 'Unauthorized' );
        }

        global $wpdb;
        $subscriptions = $wpdb->get_results(
            "SELECT * FROM {$wpdb->prefix}fanflow_subscriptions ORDER BY created_at DESC LIMIT 50"
        );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'FanFlow Subscriptions', 'fanflow-membership' ); ?></h1>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'User', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Tier', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Amount', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Renews', 'fanflow-membership' ); ?></th>
                        <th><?php esc_html_e( 'Created', 'fanflow-membership' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ( $subscriptions as $subscription ) {
                        $user = get_userdata( $subscription->user_id );
                        $tier = FanFlow_Member::get_tier_name( $subscription->tier );
                        $status = FanFlow_Member::get_status_label( $subscription->status );
                        ?>
                        <tr>
                            <td><?php echo esc_html( $user->display_name ); ?></td>
                            <td><?php echo esc_html( $tier ); ?></td>
                            <td><?php echo esc_html( fanflow_format_currency( $subscription->amount ) ); ?></td>
                            <td><span style="color: <?php echo esc_attr( FanFlow_Member::get_status_color( $subscription->status ) ); ?>;"><?php echo esc_html( $status ); ?></span></td>
                            <td><?php echo esc_html( date( 'M d, Y', strtotime( $subscription->current_period_end ) ) ); ?></td>
                            <td><?php echo esc_html( date( 'M d, Y', strtotime( $subscription->created_at ) ) ); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}
