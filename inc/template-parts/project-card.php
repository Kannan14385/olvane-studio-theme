<?php
/**
 * Reusable Project Card Template Part.
 *
 * Used identically for the initial server render AND AJAX filter responses
 * so markup and accessibility stay in one single source of truth.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$post_id = get_the_ID();
$city    = (string) get_post_meta($post_id, '_olvane_city', true);
$year    = (string) get_post_meta($post_id, '_olvane_year', true);
$scope   = (string) get_post_meta($post_id, '_olvane_scope', true);
$terms   = get_the_terms($post_id, 'project_category');
$cat     = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : __('Project', 'olvane-studio');
$slug    = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->slug : 'all';
$index   = (int) get_query_var('olvane_card_index', 0);
$delay   = min($index * 65, 390);
$has_img = has_post_thumbnail($post_id);
?>
<article
    class="project-card"
    data-category="<?php echo esc_attr($slug); ?>"
    style="--stagger-delay: <?php echo esc_attr((string) $delay); ?>ms;"
>
    <div class="project-card__media">
        <?php if ($has_img) : ?>
            <?php
            the_post_thumbnail('olvane-project', [
                'class'    => 'project-card__img',
                'loading'  => 'lazy',
                'decoding' => 'async',
            ]);
            ?>
        <?php else : ?>
            <div class="media-placeholder" aria-hidden="true">
                <span class="media-placeholder__index"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                <span class="media-placeholder__label"><?php echo esc_html(get_the_title()); ?></span>
                <span class="media-placeholder__hint"><?php esc_html_e('Olvane Studio Archive', 'olvane-studio'); ?></span>
            </div>
        <?php endif; ?>
    </div>

    <div class="project-card__body">
        <div class="project-card__meta">
            <span class="project-card__category"><?php echo esc_html($cat); ?></span>
            <span class="meta-sep" aria-hidden="true">/</span>
            <span><?php echo esc_html($city !== '' ? $city : __('Portland', 'olvane-studio')); ?></span>
            <span class="meta-sep" aria-hidden="true">/</span>
            <span><?php echo esc_html($year !== '' ? $year : '2026'); ?></span>
        </div>

        <h3 class="project-card__title">
            <a href="#contact" class="project-card__link" data-project-title="<?php echo esc_attr(get_the_title()); ?>">
                <span><?php the_title(); ?></span>
                <span class="project-card__arrow" aria-hidden="true">↗</span>
            </a>
        </h3>

        <?php if ($scope !== '') : ?>
            <p class="project-card__scope"><?php echo esc_html($scope); ?></p>
        <?php elseif (has_excerpt()) : ?>
            <p class="project-card__scope"><?php echo esc_html(get_the_excerpt()); ?></p>
        <?php endif; ?>
    </div>
</article>
