<?php
/**
 * Footer Template
 * 
 * @package FanFlow
 * @subpackage Theme
 */

?>
    <footer class="site-footer" style="background-color: var(--card-bg); border-top: 1px solid var(--border-color); padding: 3rem 0; margin-top: 4rem;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                <!-- Footer Column 1 -->
                <div>
                    <h4 class="neon-glow-pink" style="margin-bottom: 1rem;">fanflow.one</h4>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">
                        <?php esc_html_e( 'Amplify your social presence with AI-powered growth automation across all platforms.', 'fanflow-theme' ); ?>
                    </p>
                </div>

                <!-- Footer Column 2 -->
                <div>
                    <h5 style="color: var(--primary-cyan); margin-bottom: 1rem;">
                        <?php esc_html_e( 'Quick Links', 'fanflow-theme' ); ?>
                    </h5>
                    <ul style="list-style: none;">
                        <li><a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>"><?php esc_html_e( 'How It Works', 'fanflow-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'fanflow-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'fanflow-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'fanflow-theme' ); ?></a></li>
                    </ul>
                </div>

                <!-- Footer Column 3 -->
                <div>
                    <h5 style="color: var(--primary-cyan); margin-bottom: 1rem;">
                        <?php esc_html_e( 'Support', 'fanflow-theme' ); ?>
                    </h5>
                    <ul style="list-style: none;">
                        <li><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'fanflow-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/terms' ) ); ?>"><?php esc_html_e( 'Terms of Service', 'fanflow-theme' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact Support', 'fanflow-theme' ); ?></a></li>
                    </ul>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: 2rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">
                <p>
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. 
                    <?php esc_html_e( 'All rights reserved.', 'fanflow-theme' ); ?>
                </p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
