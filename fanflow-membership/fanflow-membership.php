<?php
/**
 * Plugin Name: FanFlow Membership
 * Plugin URI: https://fanflow.one
 * Description: Complete membership and subscription management system for FanFlow with Stripe integration supporting Apple Pay, Google Pay, Cash App, and credit cards
 * Version: 1.0.0
 * Author: FanFlow
 * Author URI: https://fanflow.one
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: fanflow-membership
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'FANFLOW_MEMBERSHIP_VERSION', '1.0.0' );
define( 'FANFLOW_MEMBERSHIP_PATH', plugin_dir_path( __FILE__ ) );
define( 'FANFLOW_MEMBERSHIP_URL', plugin_dir_url( __FILE__ ) );
define( 'FANFLOW_MEMBERSHIP_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Main plugin class
 */
class FanFlow_Membership {
    /**
     * Constructor
     */
    public function __construct() {
        $this->init();
    }

    /**
     * Initialize plugin
     */
    public function init() {
        // Load text domain
        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

        // Register activation/deactivation hooks
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );

        // Include required files
        $this->include_files();

        // Initialize plugin components
        add_action( 'init', array( $this, 'initialize_components' ) );

        // Enqueue scripts and styles
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

        // Register admin menu
        add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );

        // Register REST routes
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );

        // Add member access control
        add_action( 'template_redirect', array( $this, 'check_member_access' ) );
    }

    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'fanflow-membership',
            false,
            dirname( FANFLOW_MEMBERSHIP_BASENAME ) . '/languages'
        );
    }

    /**
     * Include required files
     */
    private function include_files() {
        require_once FANFLOW_MEMBERSHIP_PATH . 'includes/class-database.php';
        require_once FANFLOW_MEMBERSHIP_PATH . 'includes/class-stripe.php';
        require_once FANFLOW_MEMBERSHIP_PATH . 'includes/class-member.php';
        require_once FANFLOW_MEMBERSHIP_PATH . 'includes/class-subscription.php';
        require_once FANFLOW_MEMBERSHIP_PATH . 'includes/class-admin.php';
        require_once FANFLOW_MEMBERSHIP_PATH . 'includes/functions.php';
        require_once FANFLOW_MEMBERSHIP_PATH . 'includes/shortcodes.php';
    }

    /**
     * Initialize plugin components
     */
    public function initialize_components() {
        // Initialize database
        FanFlow_Database::init();

        // Initialize Stripe
        FanFlow_Stripe::init();

        // Initialize member system
        FanFlow_Member::init();

        // Initialize subscription system
        FanFlow_Subscription::init();
    }

    /**
     * Enqueue frontend assets
     */
    public function enqueue_assets() {
        // Enqueue Stripe.js
        wp_enqueue_script( 'stripe-js', 'https://js.stripe.com/v3/', array(), '3.0', false );

        // Enqueue plugin styles
        wp_enqueue_style(
            'fanflow-membership-style',
            FANFLOW_MEMBERSHIP_URL . 'assets/css/style.css',
            array(),
            FANFLOW_MEMBERSHIP_VERSION
        );

        // Enqueue plugin scripts
        wp_enqueue_script(
            'fanflow-membership-script',
            FANFLOW_MEMBERSHIP_URL . 'assets/js/main.js',
            array( 'jquery' ),
            FANFLOW_MEMBERSHIP_VERSION,
            true
        );

        // Localize script
        wp_localize_script( 'fanflow-membership-script', 'fanflowMembership', array(
            'ajaxUrl'           => admin_url( 'admin-ajax.php' ),
            'nonce'             => wp_create_nonce( 'fanflow_nonce' ),
            'stripePublishable' => get_option( 'fanflow_stripe_publishable_key' ),
        ) );
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets() {
        wp_enqueue_style(
            'fanflow-membership-admin-style',
            FANFLOW_MEMBERSHIP_URL . 'assets/css/admin.css',
            array(),
            FANFLOW_MEMBERSHIP_VERSION
        );

        wp_enqueue_script(
            'fanflow-membership-admin-script',
            FANFLOW_MEMBERSHIP_URL . 'assets/js/admin.js',
            array( 'jquery' ),
            FANFLOW_MEMBERSHIP_VERSION,
            true
        );
    }

    /**
     * Register admin menu
     */
    public function register_admin_menu() {
        add_menu_page(
            esc_html__( 'FanFlow Membership', 'fanflow-membership' ),
            esc_html__( 'FanFlow', 'fanflow-membership' ),
            'manage_options',
            'fanflow-membership',
            array( $this, 'render_admin_page' ),
            'dashicons-users',
            25
        );

        add_submenu_page(
            'fanflow-membership',
            esc_html__( 'Settings', 'fanflow-membership' ),
            esc_html__( 'Settings', 'fanflow-membership' ),
            'manage_options',
            'fanflow-membership-settings',
            array( 'FanFlow_Admin', 'render_settings_page' )
        );

        add_submenu_page(
            'fanflow-membership',
            esc_html__( 'Members', 'fanflow-membership' ),
            esc_html__( 'Members', 'fanflow-membership' ),
            'manage_options',
            'fanflow-membership-members',
            array( 'FanFlow_Admin', 'render_members_page' )
        );

        add_submenu_page(
            'fanflow-membership',
            esc_html__( 'Subscriptions', 'fanflow-membership' ),
            esc_html__( 'Subscriptions', 'fanflow-membership' ),
            'manage_options',
            'fanflow-membership-subscriptions',
            array( 'FanFlow_Admin', 'render_subscriptions_page' )
        );
    }

    /**
     * Register REST routes
     */
    public function register_rest_routes() {
        // Register payment route
        register_rest_route( 'fanflow/v1', '/payment/create', array(
            'methods'             => 'POST',
            'callback'            => array( 'FanFlow_Stripe', 'create_payment' ),
            'permission_callback' => function() {
                return is_user_logged_in();
            },
        ) );

        // Register subscription route
        register_rest_route( 'fanflow/v1', '/subscription/status', array(
            'methods'             => 'GET',
            'callback'            => array( 'FanFlow_Subscription', 'get_subscription_status' ),
            'permission_callback' => function() {
                return is_user_logged_in();
            },
        ) );
    }

    /**
     * Check member access and redirect non-members
     */
    public function check_member_access() {
        // Get current page ID
        $page_id = get_the_ID();

        // Check if page requires membership
        $requires_membership = get_post_meta( $page_id, '_fanflow_requires_membership', true );

        if ( $requires_membership && ! is_user_logged_in() ) {
            wp_redirect( wp_login_url( get_permalink() ) );
            exit;
        }

        if ( $requires_membership && is_user_logged_in() ) {
            if ( ! fanflow_is_member( get_current_user_id() ) ) {
                wp_redirect( home_url( '/pricing' ) );
                exit;
            }
        }
    }

    /**
     * Render admin dashboard page
     */
    public function render_admin_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'FanFlow Membership Dashboard', 'fanflow-membership' ); ?></h1>
            <div class="fanflow-admin-dashboard">
                <div class="dashboard-card">
                    <h3><?php esc_html_e( 'Total Members', 'fanflow-membership' ); ?></h3>
                    <p class="dashboard-stat"><?php echo esc_html( FanFlow_Member::count_all() ); ?></p>
                </div>
                <div class="dashboard-card">
                    <h3><?php esc_html_e( 'Active Subscriptions', 'fanflow-membership' ); ?></h3>
                    <p class="dashboard-stat"><?php echo esc_html( FanFlow_Subscription::count_active() ); ?></p>
                </div>
                <div class="dashboard-card">
                    <h3><?php esc_html_e( 'Monthly Revenue', 'fanflow-membership' ); ?></h3>
                    <p class="dashboard-stat">$<?php echo esc_html( FanFlow_Subscription::get_monthly_revenue() ); ?></p>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Plugin activation
     */
    public static function activate() {
        // Create database tables
        FanFlow_Database::create_tables();

        // Set default options
        if ( ! get_option( 'fanflow_plugin_activated' ) ) {
            update_option( 'fanflow_plugin_activated', time() );
        }

        // Flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation
     */
    public static function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}

// Initialize plugin
new FanFlow_Membership();
