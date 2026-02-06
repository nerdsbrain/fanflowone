<?php
/**
 * Main Template File
 * 
 * @package FanFlow
 * @subpackage Theme
 */

get_header();
?>

<main id="main-content" class="main-content">
    <div class="container">
        <?php
        if ( have_posts() ) {
            while ( have_posts() ) {
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
                    <div class="card-header">
                        <h2 class="card-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        <div class="post-meta" style="color: var(--text-secondary); font-size: 0.9rem;">
                            <?php
                            echo esc_html( get_the_date() );
                            echo ' | ';
                            echo esc_html( get_the_author() );
                            ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php
                        if ( has_post_thumbnail() ) {
                            echo '<div style="margin-bottom: 1rem;">';
                            the_post_thumbnail( 'medium', array( 'style' => 'max-width: 100%; height: auto; border-radius: 4px;' ) );
                            echo '</div>';
                        }
                        the_excerpt();
                        ?>
                    </div>
                    <div class="card-footer">
                        <a href="<?php the_permalink(); ?>" class="btn btn-secondary">
                            <?php esc_html_e( 'Read More', 'fanflow-theme' ); ?>
                        </a>
                    </div>
                </article>
                <?php
            }

            // Pagination
            the_posts_pagination( array(
                'prev_text' => esc_html__( 'Previous', 'fanflow-theme' ),
                'next_text' => esc_html__( 'Next', 'fanflow-theme' ),
            ) );
        } else {
            ?>
            <div class="card">
                <div class="card-body">
                    <p><?php esc_html_e( 'No posts found.', 'fanflow-theme' ); ?></p>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</main>

<?php
get_footer();
