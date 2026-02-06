<?php
/**
 * Front Page Template
 * 
 * @package FanFlow
 * @subpackage Theme
 */

get_header();
?>

<main id="main-content" class="main-content">
    <!-- Hero Section -->
    <section class="section" style="padding: 100px 0; background: linear-gradient(135deg, rgba(255, 0, 110, 0.05) 0%, rgba(0, 245, 255, 0.05) 100%);">
        <div class="container">
            <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                <div style="display: inline-block; border: 2px solid var(--primary-pink); padding: 12px 24px; border-radius: 4px; margin-bottom: 2rem; box-shadow: var(--glow-pink);">
                    <span style="font-size: 0.9rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-pink);">
                        <?php esc_html_e( 'Next-Gen Social Growth Platform', 'fanflow-theme' ); ?>
                    </span>
                </div>

                <h1 style="margin-bottom: 2rem; line-height: 1.2;">
                    <span class="neon-glow-pink"><?php esc_html_e( 'AMPLIFY', 'fanflow-theme' ); ?></span> 
                    <?php esc_html_e( 'YOUR SOCIAL', 'fanflow-theme' ); ?>
                    <br>
                    <span class="neon-glow-cyan"><?php esc_html_e( 'PRESENCE', 'fanflow-theme' ); ?></span>
                </h1>

                <p style="font-size: 1.2rem; color: var(--text-secondary); margin-bottom: 2rem; line-height: 1.8;">
                    <?php esc_html_e( 'Harness AI-powered automation to grow your following across YouTube, OnlyFans, Fansly, ManyVids, TikTok, Instagram, and Facebook. Real analytics. Real growth.', 'fanflow-theme' ); ?>
                </p>

                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <?php
                    if ( is_user_logged_in() ) {
                        if ( function_exists( 'fanflow_is_member' ) && fanflow_is_member() ) {
                            ?>
                            <a href="<?php echo esc_url( home_url( '/dashboard' ) ); ?>" class="btn btn-primary">
                                <?php esc_html_e( 'Go to Dashboard', 'fanflow-theme' ); ?>
                            </a>
                            <?php
                        } else {
                            ?>
                            <a href="<?php echo esc_url( home_url( '/pricing' ) ); ?>" class="btn btn-primary">
                                <?php esc_html_e( 'View Pricing', 'fanflow-theme' ); ?>
                            </a>
                            <?php
                        }
                    } else {
                        ?>
                        <a href="<?php echo esc_url( home_url( '/pricing' ) ); ?>" class="btn btn-primary">
                            <?php esc_html_e( 'Start Growing Now', 'fanflow-theme' ); ?>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/#how-it-works' ) ); ?>" class="btn btn-outline">
                            <?php esc_html_e( 'Learn More', 'fanflow-theme' ); ?>
                        </a>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="features">
        <div class="container">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2>
                    <span class="neon-glow-pink"><?php esc_html_e( 'POWERED BY', 'fanflow-theme' ); ?></span>
                    <br>
                    <span class="neon-glow-cyan"><?php esc_html_e( 'AI', 'fanflow-theme' ); ?></span>
                </h2>
                <p style="font-size: 1.1rem; color: var(--text-secondary);">
                    <?php esc_html_e( 'Advanced automation meets intelligent analytics', 'fanflow-theme' ); ?>
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                <?php
                $features = array(
                    array(
                        'title' => esc_html__( 'Growth Analytics', 'fanflow-theme' ),
                        'description' => esc_html__( 'Track follower trends, engagement rates, and growth metrics across all platforms in real-time.', 'fanflow-theme' ),
                    ),
                    array(
                        'title' => esc_html__( 'Engagement Automation', 'fanflow-theme' ),
                        'description' => esc_html__( 'Automate likes, follows, and comments to boost engagement on your content (Premium only).', 'fanflow-theme' ),
                    ),
                    array(
                        'title' => esc_html__( 'Content Optimization', 'fanflow-theme' ),
                        'description' => esc_html__( 'AI-powered recommendations for optimal posting times, hashtags, and content strategies.', 'fanflow-theme' ),
                    ),
                    array(
                        'title' => esc_html__( 'Multi-Platform', 'fanflow-theme' ),
                        'description' => esc_html__( 'Connect YouTube, OnlyFans, Fansly, ManyVids, TikTok, Instagram, and Facebook with OAuth security.', 'fanflow-theme' ),
                    ),
                    array(
                        'title' => esc_html__( 'Smart Notifications', 'fanflow-theme' ),
                        'description' => esc_html__( 'Get alerted when you hit follower milestones, experience engagement spikes, or optimal posting windows.', 'fanflow-theme' ),
                    ),
                    array(
                        'title' => esc_html__( 'Secure & Private', 'fanflow-theme' ),
                        'description' => esc_html__( 'Connect accounts using OAuth - we never store your passwords. Your data is always protected.', 'fanflow-theme' ),
                    ),
                );

                foreach ( $features as $feature ) {
                    ?>
                    <div class="card">
                        <h4 class="neon-glow-cyan" style="margin-bottom: 1rem;">
                            <?php echo esc_html( $feature['title'] ); ?>
                        </h4>
                        <p style="color: var(--text-secondary);">
                            <?php echo esc_html( $feature['description'] ); ?>
                        </p>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="section" id="how-it-works" style="background-color: var(--card-bg);">
        <div class="container">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2>
                    <span class="neon-glow-pink"><?php esc_html_e( 'HOW IT', 'fanflow-theme' ); ?></span>
                    <br>
                    <span class="neon-glow-cyan"><?php esc_html_e( 'WORKS', 'fanflow-theme' ); ?></span>
                </h2>
                <p style="font-size: 1.1rem; color: var(--text-secondary);">
                    <?php esc_html_e( 'Four simple steps to amplify your social presence', 'fanflow-theme' ); ?>
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto;">
                <?php
                $steps = array(
                    array(
                        'number' => 1,
                        'title' => esc_html__( 'Connect Account', 'fanflow-theme' ),
                        'description' => esc_html__( 'Link your social media accounts using secure OAuth. No passwords needed.', 'fanflow-theme' ),
                    ),
                    array(
                        'number' => 2,
                        'title' => esc_html__( 'Set Preferences', 'fanflow-theme' ),
                        'description' => esc_html__( 'Choose your automation settings, posting times, and growth strategies.', 'fanflow-theme' ),
                    ),
                    array(
                        'number' => 3,
                        'title' => esc_html__( 'Watch Growth', 'fanflow-theme' ),
                        'description' => esc_html__( 'Monitor real-time analytics and watch your followers increase daily.', 'fanflow-theme' ),
                    ),
                    array(
                        'number' => 4,
                        'title' => esc_html__( 'Get Notified', 'fanflow-theme' ),
                        'description' => esc_html__( 'Receive alerts for milestones, engagement spikes, and optimal posting times.', 'fanflow-theme' ),
                    ),
                );

                foreach ( $steps as $step ) {
                    ?>
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, rgba(255, 0, 110, 0.2), rgba(0, 245, 255, 0.2)); border: 2px solid var(--primary-pink); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; box-shadow: var(--glow-pink);">
                            <span style="font-size: 2rem; font-weight: 700; color: var(--primary-pink);">
                                <?php echo esc_html( $step['number'] ); ?>
                            </span>
                        </div>
                        <h4 class="neon-glow-cyan" style="margin-bottom: 0.5rem;">
                            <?php echo esc_html( $step['title'] ); ?>
                        </h4>
                        <p style="color: var(--text-secondary); font-size: 0.95rem;">
                            <?php echo esc_html( $step['description'] ); ?>
                        </p>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="section" id="pricing">
        <div class="container">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2>
                    <span class="neon-glow-cyan"><?php esc_html_e( 'CHOOSE', 'fanflow-theme' ); ?></span>
                    <br>
                    <span class="neon-glow-pink"><?php esc_html_e( 'YOUR PLAN', 'fanflow-theme' ); ?></span>
                </h2>
                <p style="font-size: 1.1rem; color: var(--text-secondary);">
                    <?php esc_html_e( 'Simple pricing. Powerful features. No hidden fees.', 'fanflow-theme' ); ?>
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 900px; margin: 0 auto;">
                <!-- Starter Plan -->
                <div class="card" style="border: 2px solid var(--primary-cyan); position: relative;">
                    <div style="position: absolute; top: -15px; left: 20px; background-color: var(--card-bg); padding: 0 10px;">
                        <span style="color: var(--primary-cyan); font-weight: 700; text-transform: uppercase;">
                            <?php esc_html_e( 'Starter', 'fanflow-theme' ); ?>
                        </span>
                    </div>
                    <div style="margin-top: 1rem;">
                        <div style="margin-bottom: 1rem;">
                            <span style="font-size: 2.5rem; font-weight: 700; color: var(--primary-cyan);">$1</span>
                            <span style="color: var(--text-secondary);">/month</span>
                        </div>
                        <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                            <?php esc_html_e( 'Single platform growth', 'fanflow-theme' ); ?>
                        </p>
                        <ul style="list-style: none; margin-bottom: 1.5rem; color: var(--text-secondary);">
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Connect 1 Platform', 'fanflow-theme' ); ?></li>
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Basic Analytics', 'fanflow-theme' ); ?></li>
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Growth Tracking', 'fanflow-theme' ); ?></li>
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Notifications', 'fanflow-theme' ); ?></li>
                        </ul>
                        <a href="<?php echo esc_url( home_url( '/pricing' ) ); ?>" class="btn btn-secondary" style="width: 100%; text-align: center;">
                            <?php esc_html_e( 'Get Started', 'fanflow-theme' ); ?>
                        </a>
                    </div>
                </div>

                <!-- Premium Plan -->
                <div class="card" style="border: 2px solid var(--primary-pink); position: relative; transform: scale(1.05);">
                    <div style="position: absolute; top: -15px; left: 20px; background-color: var(--card-bg); padding: 0 10px;">
                        <span style="color: var(--primary-pink); font-weight: 700; text-transform: uppercase;">
                            <?php esc_html_e( 'Premium', 'fanflow-theme' ); ?>
                        </span>
                    </div>
                    <div style="margin-top: 1rem;">
                        <div style="margin-bottom: 1rem;">
                            <span style="font-size: 2.5rem; font-weight: 700; color: var(--primary-pink);">$7</span>
                            <span style="color: var(--text-secondary);">/month</span>
                        </div>
                        <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                            <?php esc_html_e( 'Full automation across all platforms', 'fanflow-theme' ); ?>
                        </p>
                        <ul style="list-style: none; margin-bottom: 1.5rem; color: var(--text-secondary);">
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'All 7 Platforms', 'fanflow-theme' ); ?></li>
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Advanced Analytics', 'fanflow-theme' ); ?></li>
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Engagement Automation', 'fanflow-theme' ); ?></li>
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Content Optimization', 'fanflow-theme' ); ?></li>
                            <li style="margin-bottom: 0.5rem;">✓ <?php esc_html_e( 'Priority Support', 'fanflow-theme' ); ?></li>
                        </ul>
                        <a href="<?php echo esc_url( home_url( '/pricing' ) ); ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
                            <?php esc_html_e( 'Start Premium', 'fanflow-theme' ); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section" style="background: linear-gradient(135deg, rgba(255, 0, 110, 0.1) 0%, rgba(0, 245, 255, 0.1) 100%); text-align: center;">
        <div class="container">
            <h2 style="margin-bottom: 1rem;">
                <?php esc_html_e( 'Ready to Grow Your Following?', 'fanflow-theme' ); ?>
            </h2>
            <p style="font-size: 1.1rem; color: var(--text-secondary); margin-bottom: 2rem;">
                <?php esc_html_e( 'Join thousands of creators already using FanFlow to amplify their social presence.', 'fanflow-theme' ); ?>
            </p>
            <a href="<?php echo esc_url( home_url( '/pricing' ) ); ?>" class="btn btn-primary">
                <?php esc_html_e( 'Start Your Journey', 'fanflow-theme' ); ?>
            </a>
        </div>
    </section>
</main>

<?php
get_footer();
