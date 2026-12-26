<?php
/**
 * Site Footer (Minimal functional shell — customize layout/styling freely).
 *
 * Includes WP 'footer' menu location, studio address, contact details,
 * and social links editable via Appearance -> Customize -> Olvane Studio Details.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$address = (string) get_theme_mod('olvane_studio_address', '42 Alder Street, Suite 3B, Portland, OR 97209');
$email   = (string) get_theme_mod('olvane_studio_email', 'hello@olvanestudio.com');
$phone   = (string) get_theme_mod('olvane_studio_phone', '+1 (503) 555-0194');
$socials = array_filter([
    'Instagram' => (string) get_theme_mod('olvane_social_ig', 'https://instagram.com/'),
    'Pinterest' => (string) get_theme_mod('olvane_social_pin', 'https://pinterest.com/'),
    'LinkedIn'  => (string) get_theme_mod('olvane_social_li', 'https://linkedin.com/'),
]);
?>
</main>

<!-- TODO (You): Customize Footer design & styling in assets/css/main.css ("Footer Shell") -->
<footer class="site-footer">
    <div class="container site-footer__grid">
        <div class="site-footer__brand">
            <p class="site-footer__logo"><?php echo esc_html(get_bloginfo('name') ?: 'Olvane Studio'); ?></p>
            <p class="site-footer__address"><?php echo esc_html($address); ?></p>
            <p class="site-footer__contact">
                <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                <span aria-hidden="true"> · </span>
                <a href="tel:<?php echo esc_attr((string) preg_replace('/[^+\d]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
            </p>
        </div>

        <nav class="site-footer__nav" aria-label="<?php esc_attr_e('Footer navigation', 'olvane-studio'); ?>">
            <p class="eyebrow"><?php esc_html_e('Explore', 'olvane-studio'); ?></p>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'menu_class'     => 'footer-nav-list',
                'depth'          => 1,
                'fallback_cb'    => 'olvane_fallback_nav',
            ]);
            ?>
        </nav>

        <div class="site-footer__socials">
            <p class="eyebrow"><?php esc_html_e('Follow', 'olvane-studio'); ?></p>
            <ul class="footer-social-list">
                <?php foreach ($socials as $label => $url) : ?>
                    <li>
                        <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo esc_html($label); ?>
                            <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="container site-footer__bottom">
        <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name') ?: 'Olvane Studio'); ?>. <?php esc_html_e('All rights reserved.', 'olvane-studio'); ?></p>
        <p><?php esc_html_e('Residential Architecture & Interiors', 'olvane-studio'); ?></p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
