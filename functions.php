<?php
/**
 * Olvane Studio Theme Bootstrap.
 *
 * Sets up theme supports, nav menus, Customizer hero controls, asset loading,
 * and includes modular CPT / AJAX handlers.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('OLVANE_VERSION', '1.4.1');
define('OLVANE_DIR', get_template_directory());
define('OLVANE_URI', get_template_directory_uri());

require_once OLVANE_DIR . '/inc/cpt-projects.php';
require_once OLVANE_DIR . '/inc/cpt-enquiries.php';
require_once OLVANE_DIR . '/inc/ajax-handlers.php';
require_once OLVANE_DIR . '/inc/elementor-widgets.php';
require_once OLVANE_DIR . '/inc/premium-sections.php';

/**
 * Core theme supports and navigation menus.
 */
function olvane_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    add_image_size('olvane-project', 960, 1200, true);
    add_image_size('olvane-hero', 1920, 1200, true);

    register_nav_menus([
        'primary' => __('Primary Header Menu', 'olvane-studio'),
        'footer'  => __('Footer Menu', 'olvane-studio'),
    ]);
}
add_action('after_setup_theme', 'olvane_setup');

/**
 * Enqueue Google Fonts (2 typefaces max), design tokens, main CSS, and JS.
 */
function olvane_enqueue_assets(): void {
    wp_enqueue_style(
        'olvane-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=DM+Sans:wght@400;500;600&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'olvane-tokens',
        OLVANE_URI . '/assets/css/tokens.css',
        ['olvane-fonts'],
        OLVANE_VERSION
    );

    wp_enqueue_style(
        'olvane-main',
        OLVANE_URI . '/assets/css/main.css',
        ['olvane-tokens'],
        OLVANE_VERSION
    );

    wp_enqueue_style(
        'olvane-sections',
        OLVANE_URI . '/assets/css/sections.css',
        ['olvane-main'],
        OLVANE_VERSION
    );

    wp_enqueue_style(
        'olvane-motion',
        OLVANE_URI . '/assets/css/motion.css',
        ['olvane-sections'],
        OLVANE_VERSION
    );

    wp_enqueue_script(
        'olvane-main',
        OLVANE_URI . '/assets/js/main.js',
        [],
        OLVANE_VERSION,
        [
            'in_footer' => true,
            'strategy'  => 'defer',
        ]
    );

    wp_enqueue_script(
        'olvane-sections',
        OLVANE_URI . '/assets/js/sections.js',
        ['olvane-main'],
        OLVANE_VERSION,
        [
            'in_footer' => true,
            'strategy'  => 'defer',
        ]
    );

    wp_enqueue_script(
        'olvane-motion',
        OLVANE_URI . '/assets/js/motion.js',
        ['olvane-sections'],
        OLVANE_VERSION,
        [
            'in_footer' => true,
            'strategy'  => 'defer',
        ]
    );

    wp_localize_script('olvane-main', 'olvaneConfig', [
        'ajaxUrl'      => admin_url('admin-ajax.php'),
        'filterNonce'  => wp_create_nonce('olvane_filter_projects'),
        'enquiryNonce' => wp_create_nonce('olvane_submit_enquiry'),
        'strings'      => [
            'filtering'   => __('Updating projects…', 'olvane-studio'),
            'noProjects'  => __('No projects found in this category yet.', 'olvane-studio'),
            'filterError' => __('Unable to load projects right now. Please try again.', 'olvane-studio'),
            'sending'     => __('Sending enquiry…', 'olvane-studio'),
            'sendLabel'   => __('Send Enquiry', 'olvane-studio'),
            'serverError' => __('Something went wrong while sending your message. Please try again.', 'olvane-studio'),
            'projectOne'  => __('1 project shown', 'olvane-studio'),
            'projectMany' => __('%d projects shown', 'olvane-studio'),
        ],
    ]);
}
add_action('wp_enqueue_scripts', 'olvane_enqueue_assets');

/**
 * Add preconnect hints for Google Fonts and mark JS availability cleanly
 * before first paint so content never waits awkwardly on animation.
 */
function olvane_head_helpers(): void {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<script>document.documentElement.classList.add("js-ready");</script>' . "\n";
}
add_action('wp_head', 'olvane_head_helpers', 1);

/**
 * Customizer controls so the site owner can upload the Hero image and update
 * Hero copy / Studio contact details without touching PHP.
 */
function olvane_customize_register(WP_Customize_Manager $wp_customize): void {
    // Hero Section
    $wp_customize->add_section('olvane_hero_section', [
        'title'    => __('Olvane Hero Image & Copy', 'olvane-studio'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('olvane_hero_image', [
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control(new WP_Customize_Media_Control(
        $wp_customize,
        'olvane_hero_image',
        [
            'label'     => __('Hero Background Image', 'olvane-studio'),
            'section'   => 'olvane_hero_section',
            'mime_type' => 'image',
        ]
    ));

    $wp_customize->add_setting('olvane_hero_eyebrow', [
        'default'           => __('Interior Architecture & Renovation', 'olvane-studio'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('olvane_hero_eyebrow', [
        'label'   => __('Hero Eyebrow Label', 'olvane-studio'),
        'section' => 'olvane_hero_section',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('olvane_hero_cta', [
        'default'           => __('Start a Renovation', 'olvane-studio'),
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('olvane_hero_cta', [
        'label'   => __('Hero CTA Label', 'olvane-studio'),
        'section' => 'olvane_hero_section',
        'type'    => 'text',
    ]);

    // Studio Details (used by Footer & Contact band)
    $wp_customize->add_section('olvane_studio_details', [
        'title'    => __('Olvane Studio Details', 'olvane-studio'),
        'priority' => 35,
    ]);

    $studio_fields = [
        'olvane_studio_address' => ['label' => __('Studio Address', 'olvane-studio'), 'default' => '42 Alder Street, Suite 3B, Portland, OR 97209', 'type' => 'text'],
        'olvane_studio_email'   => ['label' => __('Studio Email', 'olvane-studio'), 'default' => 'hello@olvanestudio.com', 'type' => 'email'],
        'olvane_studio_phone'   => ['label' => __('Studio Phone', 'olvane-studio'), 'default' => '+1 (503) 555-0194', 'type' => 'text'],
        'olvane_social_ig'      => ['label' => __('Instagram URL', 'olvane-studio'), 'default' => 'https://instagram.com/', 'type' => 'url'],
        'olvane_social_pin'     => ['label' => __('Pinterest URL', 'olvane-studio'), 'default' => 'https://pinterest.com/', 'type' => 'url'],
        'olvane_social_li'      => ['label' => __('LinkedIn URL', 'olvane-studio'), 'default' => 'https://linkedin.com/', 'type' => 'url'],
    ];

    foreach ($studio_fields as $setting_id => $meta) {
        $sanitize = match ($meta['type']) {
            'email' => 'sanitize_email',
            'url'   => 'esc_url_raw',
            default => 'sanitize_text_field',
        };

        $wp_customize->add_setting($setting_id, [
            'default'           => $meta['default'],
            'sanitize_callback' => $sanitize,
        ]);

        $wp_customize->add_control($setting_id, [
            'label'   => $meta['label'],
            'section' => 'olvane_studio_details',
            'type'    => $meta['type'],
        ]);
    }

    // Before & After Study Photos
    $wp_customize->add_section('olvane_compare_section', [
        'title'    => __('Before & After Study', 'olvane-studio'),
        'priority' => 38,
    ]);

    $wp_customize->add_setting('olvane_compare_before', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'olvane_compare_before', [
        'label'   => __('Before Photo', 'olvane-studio'),
        'section' => 'olvane_compare_section',
    ]));

    $wp_customize->add_setting('olvane_compare_after', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'olvane_compare_after', [
        'label'   => __('After Photo', 'olvane-studio'),
        'section' => 'olvane_compare_section',
    ]));

    // Material Library Swatch Photos
    $wp_customize->add_section('olvane_materials_section', [
        'title'       => __('Material Library Photos', 'olvane-studio'),
        'description' => __('Upload real material photos for the 4 Material Library cards. Leave blank to keep the textured swatch fallback.', 'olvane-studio'),
        'priority'    => 39,
    ]);

    $material_controls = [
        'olvane_material_plaster'    => __('Warm Lime Plaster Photo', 'olvane-studio'),
        'olvane_material_oak'        => __('White Oak Joinery Photo', 'olvane-studio'),
        'olvane_material_travertine' => __('Roman Travertine Photo', 'olvane-studio'),
        'olvane_material_brass'      => __('Unlacquered Brass Photo', 'olvane-studio'),
    ];

    foreach ($material_controls as $setting_id => $label) {
        $wp_customize->add_setting($setting_id, [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $setting_id, [
            'label'   => $label,
            'section' => 'olvane_materials_section',
        ]));
    }

    // Team Members Section (5 Expanding Filmstrip Cards)
    $wp_customize->add_section('olvane_team_section', [
        'title'       => __('Olvane Team Members (5)', 'olvane-studio'),
        'description' => __('Upload portrait photos (3:4 recommended) and customize names, roles, and short bios for the 5-card team filmstrip.', 'olvane-studio'),
        'priority'    => 40,
    ]);

    $team_defaults = [
        1 => ['name' => 'Maren Solberg',    'role' => 'Founding Principal & Architect',     'city' => 'Portland',      'bio' => 'Leads spatial vision, heritage house transformations, and long-term design direction across every commission.'],
        2 => ['name' => 'Tariq Al-Mansoor', 'role' => 'Director of Interior Architecture',  'city' => 'Seattle',       'bio' => 'Oversees full-home renovation drawings, daylight studies, and architectural detailing from schematic to permit.'],
        3 => ['name' => 'Keiko Watanabe',   'role' => 'Head of Millwork & Craft',           'city' => 'Vancouver',     'bio' => 'Draws custom rift-cut oak joinery, stone profiles, and hidden storage reveals in close partnership with makers.'],
        4 => ['name' => 'Nadia Okafor',     'role' => 'Lighting & Material Director',       'city' => 'San Francisco', 'bio' => 'Shapes tactile palettes of lime plaster, living brass, natural stone, and warm architectural lighting layers.'],
        5 => ['name' => 'Rafael Montoya',   'role' => 'Senior Project Architect',           'city' => 'Portland',      'bio' => 'Guides site reviews, contractor alignment, and calm milestone execution through move-in and final handover.'],
    ];

    foreach ($team_defaults as $idx => $person) {
        $prefix = 'olvane_team_' . $idx;

        $wp_customize->add_setting($prefix . '_photo', [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ]);
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $prefix . '_photo', [
            /* translators: %d: team member number */
            'label'   => sprintf(__('Member %d Photo', 'olvane-studio'), $idx),
            'section' => 'olvane_team_section',
        ]));

        $wp_customize->add_setting($prefix . '_name', [
            'default'           => $person['name'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control($prefix . '_name', [
            'label'   => sprintf(__('Member %d Name', 'olvane-studio'), $idx),
            'section' => 'olvane_team_section',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting($prefix . '_role', [
            'default'           => $person['role'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control($prefix . '_role', [
            'label'   => sprintf(__('Member %d Role', 'olvane-studio'), $idx),
            'section' => 'olvane_team_section',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting($prefix . '_city', [
            'default'           => $person['city'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control($prefix . '_city', [
            'label'   => sprintf(__('Member %d City', 'olvane-studio'), $idx),
            'section' => 'olvane_team_section',
            'type'    => 'text',
        ]);

        $wp_customize->add_setting($prefix . '_bio', [
            'default'           => $person['bio'],
            'sanitize_callback' => 'sanitize_textarea_field',
        ]);
        $wp_customize->add_control($prefix . '_bio', [
            'label'   => sprintf(__('Member %d Short Bio', 'olvane-studio'), $idx),
            'section' => 'olvane_team_section',
            'type'    => 'textarea',
        ]);
    }
}
add_action('customize_register', 'olvane_customize_register');

/**
 * Fallback menu callback if a WP menu hasn't been assigned yet.
 */
function olvane_fallback_nav(): void {
    $links = [
        '#projects' => __('Projects', 'olvane-studio'),
        '#services' => __('Services', 'olvane-studio'),
        '#contact'  => __('Enquire', 'olvane-studio'),
    ];
    echo '<ul class="nav-list">';
    foreach ($links as $href => $label) {
        printf(
            '<li><a href="%s">%s</a></li>',
            esc_url(home_url('/') . $href),
            esc_html($label)
        );
    }
    echo '</ul>';
}

/**
 * Flush rewrite rules cleanly on theme switch.
 */
function olvane_on_theme_switch(): void {
    olvane_register_projects_cpt();
    olvane_register_enquiries_cpt();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'olvane_on_theme_switch');
