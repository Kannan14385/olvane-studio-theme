<?php
/**
 * Standard Page Template (full Elementor & block editor compatibility).
 *
 * Calls the_content() inside the WordPress Loop so Elementor widgets and
 * standard editor blocks render cleanly inside the Olvane Studio shell.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<div class="page-shell">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            the_content();
        endwhile;
    endif;
    ?>
</div>
<?php
get_footer();
