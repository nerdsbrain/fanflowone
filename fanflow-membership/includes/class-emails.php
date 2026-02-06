<?php
/**
 * FanFlow Email Notifications
 * 
 * @package FanFlow
 * @subpackage Membership
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class FanFlow_Emails {
    /**
     * Initialize email system
     */
    public static function init() {
        // Send welcome email on subscription
        add_action( 'fanflow_subscription_created', array( __CLASS__, 'send_welcome_email' ) );

        // Send renewal reminder
        add_action( 'fanflow_subscription_renewing', array( __CLASS__, 'send_renewal_reminder' ) );

        // Send cancellation email
        add_action( 'fanflow_subscription_canceled', array( __CLASS__, 'send_cancellation_email' ) );

        // Send milestone notification
        add_action( 'fanflow_milestone_reached', array( __CLASS__, 'send_milestone_email' ) );

        // Send engagement spike notification
        add_action( 'fanflow_engagement_spike', array( __CLASS__, 'send_engagement_spike_email' ) );
    }

    /**
     * Get email template
     */
    private static function get_template( $template_name ) {
        $template_path = FANFLOW_MEMBERSHIP_PATH . 'templates/emails/' . $template_name . '.php';

        if ( file_exists( $template_path ) ) {
            return $template_path;
        }

        return null;
    }

    /**
     * Send welcome email
     */
    public static function send_welcome_email( $user_id ) {
        $user = get_userdata( $user_id );
        $member = FanFlow_Database::get_member( $user_id );

        if ( ! $user || ! $member ) {
            return false;
        }

        $to = $user->user_email;
        $subject = 'Welcome to FanFlow!';

        $message = self::get_welcome_email_content( $user, $member );

        return wp_mail( $to, $subject, $message, self::get_email_headers() );
    }

    /**
     * Get welcome email content
     */
    private static function get_welcome_email_content( $user, $member ) {
        $tier_name = FanFlow_Member::get_tier_name( $member->subscription_tier );
        $dashboard_url = home_url( '/dashboard' );

        ob_start();
        ?>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0a0e27; color: #00f5ff; padding: 20px; text-align: center; border-radius: 4px; }
                .content { padding: 20px; background-color: #f9f9f9; margin: 20px 0; border-radius: 4px; }
                .button { display: inline-block; padding: 12px 24px; background-color: #00f5ff; color: #0a0e27; text-decoration: none; border-radius: 4px; margin: 20px 0; }
                .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>fanflow.one</h1>
                    <p>See how your fans start to flow</p>
                </div>

                <div class="content">
                    <h2>Welcome to FanFlow, <?php echo esc_html( $user->display_name ); ?>!</h2>

                    <p>Your subscription to the <strong><?php echo esc_html( $tier_name ); ?></strong> plan is now active.</p>

                    <h3>What's Next?</h3>
                    <ul>
                        <li>Connect your social media accounts</li>
                        <li>Set up your growth preferences</li>
                        <li>Watch your followers increase</li>
                        <li>Receive milestone notifications</li>
                    </ul>

                    <p>
                        <a href="<?php echo esc_url( $dashboard_url ); ?>" class="button">Go to Dashboard</a>
                    </p>

                    <p>If you have any questions, feel free to contact our support team.</p>
                </div>

                <div class="footer">
                    <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> FanFlow. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Send renewal reminder
     */
    public static function send_renewal_reminder( $user_id ) {
        $user = get_userdata( $user_id );
        $subscription = FanFlow_Database::get_subscription( $user_id );

        if ( ! $user || ! $subscription ) {
            return false;
        }

        $to = $user->user_email;
        $subject = 'Your FanFlow Subscription Renews Soon';

        $message = self::get_renewal_reminder_content( $user, $subscription );

        return wp_mail( $to, $subject, $message, self::get_email_headers() );
    }

    /**
     * Get renewal reminder content
     */
    private static function get_renewal_reminder_content( $user, $subscription ) {
        $renew_date = date( 'F d, Y', strtotime( $subscription->current_period_end ) );
        $amount = fanflow_format_currency( $subscription->amount );

        ob_start();
        ?>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0a0e27; color: #ff006e; padding: 20px; text-align: center; border-radius: 4px; }
                .content { padding: 20px; background-color: #f9f9f9; margin: 20px 0; border-radius: 4px; }
                .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Subscription Renewal Reminder</h1>
                </div>

                <div class="content">
                    <p>Hi <?php echo esc_html( $user->display_name ); ?>,</p>

                    <p>Your FanFlow subscription will renew on <strong><?php echo esc_html( $renew_date ); ?></strong> for <strong><?php echo esc_html( $amount ); ?></strong>.</p>

                    <p>Your subscription will automatically renew unless you cancel it. If you have any questions or need to make changes, please log in to your account.</p>

                    <p>Thank you for being a FanFlow member!</p>
                </div>

                <div class="footer">
                    <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> FanFlow. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Send cancellation email
     */
    public static function send_cancellation_email( $user_id ) {
        $user = get_userdata( $user_id );

        if ( ! $user ) {
            return false;
        }

        $to = $user->user_email;
        $subject = 'Your FanFlow Subscription Has Been Canceled';

        $message = self::get_cancellation_email_content( $user );

        return wp_mail( $to, $subject, $message, self::get_email_headers() );
    }

    /**
     * Get cancellation email content
     */
    private static function get_cancellation_email_content( $user ) {
        $reactivate_url = home_url( '/subscription' );

        ob_start();
        ?>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0a0e27; color: #ff006e; padding: 20px; text-align: center; border-radius: 4px; }
                .content { padding: 20px; background-color: #f9f9f9; margin: 20px 0; border-radius: 4px; }
                .button { display: inline-block; padding: 12px 24px; background-color: #ff006e; color: white; text-decoration: none; border-radius: 4px; margin: 20px 0; }
                .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Subscription Canceled</h1>
                </div>

                <div class="content">
                    <p>Hi <?php echo esc_html( $user->display_name ); ?>,</p>

                    <p>Your FanFlow subscription has been canceled. You will no longer have access to premium features.</p>

                    <p>We'd love to have you back! If you change your mind, you can reactivate your subscription anytime.</p>

                    <p>
                        <a href="<?php echo esc_url( $reactivate_url ); ?>" class="button">Reactivate Subscription</a>
                    </p>

                    <p>If you have feedback or questions, please don't hesitate to contact us.</p>
                </div>

                <div class="footer">
                    <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> FanFlow. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Send milestone email
     */
    public static function send_milestone_email( $user_id, $platform, $milestone ) {
        $user = get_userdata( $user_id );

        if ( ! $user ) {
            return false;
        }

        $to = $user->user_email;
        $subject = 'Milestone Reached on ' . ucfirst( $platform ) . '!';

        $message = self::get_milestone_email_content( $user, $platform, $milestone );

        return wp_mail( $to, $subject, $message, self::get_email_headers() );
    }

    /**
     * Get milestone email content
     */
    private static function get_milestone_email_content( $user, $platform, $milestone ) {
        ob_start();
        ?>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0a0e27; color: #00f5ff; padding: 20px; text-align: center; border-radius: 4px; }
                .content { padding: 20px; background-color: #f9f9f9; margin: 20px 0; border-radius: 4px; }
                .milestone { font-size: 2rem; font-weight: bold; color: #ff006e; text-align: center; margin: 20px 0; }
                .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🎉 Milestone Reached!</h1>
                </div>

                <div class="content">
                    <p>Hi <?php echo esc_html( $user->display_name ); ?>,</p>

                    <p>Congratulations! You've reached a milestone on <?php echo esc_html( ucfirst( $platform ) ); ?>!</p>

                    <div class="milestone">
                        <?php echo esc_html( number_format( $milestone ) ); ?> Followers
                    </div>

                    <p>This is a great achievement! Keep up the momentum and continue engaging with your audience.</p>

                    <p>Thank you for using FanFlow to grow your social presence!</p>
                </div>

                <div class="footer">
                    <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> FanFlow. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Send engagement spike email
     */
    public static function send_engagement_spike_email( $user_id, $platform, $spike_percentage ) {
        $user = get_userdata( $user_id );

        if ( ! $user ) {
            return false;
        }

        $to = $user->user_email;
        $subject = 'Engagement Spike Detected on ' . ucfirst( $platform ) . '!';

        $message = self::get_engagement_spike_content( $user, $platform, $spike_percentage );

        return wp_mail( $to, $subject, $message, self::get_email_headers() );
    }

    /**
     * Get engagement spike email content
     */
    private static function get_engagement_spike_content( $user, $platform, $spike_percentage ) {
        ob_start();
        ?>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0a0e27; color: #00f5ff; padding: 20px; text-align: center; border-radius: 4px; }
                .content { padding: 20px; background-color: #f9f9f9; margin: 20px 0; border-radius: 4px; }
                .spike { font-size: 2rem; font-weight: bold; color: #ff006e; text-align: center; margin: 20px 0; }
                .footer { text-align: center; color: #999; font-size: 12px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>📈 Engagement Spike!</h1>
                </div>

                <div class="content">
                    <p>Hi <?php echo esc_html( $user->display_name ); ?>,</p>

                    <p>Great news! Your engagement on <?php echo esc_html( ucfirst( $platform ) ); ?> has spiked!</p>

                    <div class="spike">
                        +<?php echo esc_html( $spike_percentage ); ?>%
                    </div>

                    <p>Your recent content is performing exceptionally well. This is the perfect time to capitalize on the momentum by posting more similar content.</p>

                    <p>Keep up the great work!</p>
                </div>

                <div class="footer">
                    <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> FanFlow. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    /**
     * Get email headers
     */
    private static function get_email_headers() {
        $headers = array( 'Content-Type: text/html; charset=UTF-8' );

        $from_name = get_bloginfo( 'name' );
        $from_email = get_option( 'admin_email' );

        $headers[] = 'From: ' . $from_name . ' <' . $from_email . '>';

        return $headers;
    }
}

// Initialize email system
FanFlow_Emails::init();
