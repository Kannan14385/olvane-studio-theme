<?php
/**
 * Minimal fallback template required by WordPress.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<section class="section" style="padding-top: calc(var(--header-height) + var(--space-7));">
    <div class="container">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class(); ?>>
                    <h1 class="section-title"><?php the_title(); ?></h1>
                    <div class="entry-content"><?php the_content(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p><?php esc_html_e('Nothing found.', 'olvane-studio'); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
