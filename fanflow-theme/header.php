<?php
/**
 * Header Template
 * 
 * @package FanFlow
 * @subpackage Theme
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="navbar">
        <div class="container navbar-container">
            <div class="navbar-logo">
                <?php
                if ( has_custom_logo() ) {
                    the_custom_logo();
                } else {
                    ?>
                    <div>
                        <span class="logo-text">fanflow.one</span>
                        <span class="logo-tagline">See how your fans start to flow</span>
                    </div>
                    <?php
                }
                ?>
            </div>

            <nav class="navbar-menu">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => 'wp_page_menu',
                    'depth'          => 2,
                    'items_wrap'     => '<ul class="navbar-menu">%3$s</ul>',
                    'link_before'    => '',
                    'link_after'     => '',
                ) );
                ?>
                <?php
                if ( is_user_logged_in() ) {
                    ?>
                    <li>
                        <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>">
                            <?php esc_html_e( 'Logout', 'fanflow-theme' ); ?>
                        </a>
                    </li>
                    <?php
                } else {
                    ?>
                    <li>
                        <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.9rem;">
                            <?php esc_html_e( 'Login', 'fanflow-theme' ); ?>
                        </a>
                    </li>
                    <?php
                }
                ?>
            </nav>
        </div>
    </header>
