<?php
/**
 * Site Header (Minimal accessible shell — customize layout/styling freely).
 *
 * Includes:
 * - Skip link for keyboard accessibility
 * - Sticky header with .is-scrolled hook toggled on scroll
 * - Scroll progress hairline indicator
 * - Full-screen mobile menu overlay (focus trap + Esc key + focus restore)
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e('Skip to main content', 'olvane-studio'); ?></a>

<!-- TODO (You): Customize Header design & styling in assets/css/main.css ("Header Shell") -->
<header class="site-header" id="site-header">
    <div class="scroll-progress" id="scroll-progress" aria-hidden="true"></div>

    <div class="container site-header__inner">
        <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <span class="site-brand__mark" aria-hidden="true"></span>
            <span class="site-brand__text"><?php echo esc_html(get_bloginfo('name') ?: 'Olvane Studio'); ?></span>
        </a>

        <nav class="site-nav" aria-label="<?php esc_attr_e('Primary navigation', 'olvane-studio'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-list',
                'depth'          => 2,
                'fallback_cb'    => 'olvane_fallback_nav',
            ]);
            ?>
        </nav>

        <button
            type="button"
            class="menu-toggle"
            id="menu-toggle"
            aria-expanded="false"
            aria-controls="mobile-menu"
            aria-label="<?php esc_attr_e('Open navigation menu', 'olvane-studio'); ?>"
        >
            <span class="menu-toggle__line"></span>
            <span class="menu-toggle__line"></span>
        </button>
    </div>
</header>

<div
    class="mobile-menu"
    id="mobile-menu"
    role="dialog"
    aria-modal="true"
    aria-label="<?php esc_attr_e('Mobile navigation', 'olvane-studio'); ?>"
    hidden
>
    <div class="mobile-menu__inner">
        <p class="eyebrow mobile-menu__eyebrow"><?php esc_html_e('Navigation', 'olvane-studio'); ?></p>

        <nav aria-label="<?php esc_attr_e('Mobile navigation links', 'olvane-studio'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'mobile-nav-list',
                'depth'          => 2,
                'fallback_cb'    => 'olvane_fallback_nav',
            ]);
            ?>
        </nav>

        <div class="mobile-menu__footer">
            <p class="mobile-menu__meta"><?php echo esc_html((string) get_theme_mod('olvane_studio_email', 'hello@olvanestudio.com')); ?></p>
            <p class="mobile-menu__hint"><?php esc_html_e('Press Esc to close', 'olvane-studio'); ?></p>
        </div>
    </div>
</div>

<main id="main-content" tabindex="-1">
