<?php
/**
 * Premium Editorial Sections & Shortcodes for Olvane Studio.
 *
 * Adds high-impact architectural weightage sections:
 * - Architectural Manifesto pull-quote ([olvane_manifesto])
 * - Continuous Material Marquee ribbon ([olvane_marquee])
 * - Interactive Before / After comparison slider ([olvane_before_after])
 * - Tactile Material Palette showcase ([olvane_materials])
 * - Closing Consultation CTA band ([olvane_cta_band])
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Architectural Manifesto Statement
 */
function olvane_render_manifesto(): string {
    ob_start();
    ?>
    <section class="section--manifesto" id="manifesto" aria-label="<?php esc_attr_e('Studio philosophy', 'olvane-studio'); ?>">
        <div class="container manifesto-grid">
            <div class="manifesto-label reveal">
                <p class="eyebrow"><?php esc_html_e('Studio Philosophy', 'olvane-studio'); ?></p>
                <p style="font-size: var(--text-sm); color: var(--color-muted); max-width: 24ch;">
                    <?php esc_html_e('Designing calm, enduring homes for families across the Pacific Northwest and California.', 'olvane-studio'); ?>
                </p>
            </div>

            <div class="reveal" style="--reveal-delay: 110ms;">
                <blockquote class="manifesto-quote">
                    <?php esc_html_e('Good renovation does not announce itself. It quiets a room until only', 'olvane-studio'); ?>
                    <em><?php esc_html_e('light, proportion, and honest material', 'olvane-studio'); ?></em>
                    <?php esc_html_e('remain.', 'olvane-studio'); ?>
                </blockquote>

                <div class="manifesto-meta">
                    <div>
                        <strong><?php esc_html_e('Natural Palette', 'olvane-studio'); ?></strong>
                        <?php esc_html_e('Lime plaster, oak, honed limestone', 'olvane-studio'); ?>
                    </div>
                    <div>
                        <strong><?php esc_html_e('Measured Pace', 'olvane-studio'); ?></strong>
                        <?php esc_html_e('Only 8 full renovations accepted yearly', 'olvane-studio'); ?>
                    </div>
                    <div>
                        <strong><?php esc_html_e('End-to-End', 'olvane-studio'); ?></strong>
                        <?php esc_html_e('Architecture, joinery, and final styling', 'olvane-studio'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_manifesto', 'olvane_render_manifesto');

/**
 * 2. Infinite Material Marquee Ribbon
 */
function olvane_render_marquee(): string {
    $words = [
        __('Lime Plaster', 'olvane-studio'),
        __('Rift-Cut Oak', 'olvane-studio'),
        __('Honed Travertine', 'olvane-studio'),
        __('Unlacquered Brass', 'olvane-studio'),
        __('Natural Daylight', 'olvane-studio'),
        __('Bespoke Millwork', 'olvane-studio'),
    ];
    ob_start();
    ?>
    <div class="olvane-marquee" aria-hidden="true">
        <div class="olvane-marquee__track">
            <?php for ($loop = 0; $loop < 2; $loop++) : ?>
                <?php foreach ($words as $word) : ?>
                    <span class="olvane-marquee__item">
                        <span><?php echo esc_html($word); ?></span>
                        <span class="olvane-marquee__sep"></span>
                    </span>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_marquee', 'olvane_render_marquee');

/**
 * 3. Interactive Before / After Renovation Slider
 */
function olvane_render_before_after(): string {
    $before_img = (string) get_theme_mod('olvane_compare_before', '');
    $after_img  = (string) get_theme_mod('olvane_compare_after', '');

    ob_start();
    ?>
    <section class="section--compare" id="transformation" aria-labelledby="compare-heading">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <p class="eyebrow"><?php esc_html_e('Transformation Study', 'olvane-studio'); ?></p>
                    <h2 class="section-title" id="compare-heading"><?php esc_html_e('Drag to compare before and after', 'olvane-studio'); ?></h2>
                </div>
                <p class="section-intro">
                    <?php esc_html_e('Alder House kitchen reconfiguration: replacing enclosed dark framing with continuous oak joinery and borrowed garden daylight.', 'olvane-studio'); ?>
                </p>
            </div>

            <div class="compare-frame reveal" data-compare style="--compare-pos: 52%;">
                <!-- Before layer (full base) -->
                <div class="compare-layer compare-layer--before">
                    <?php if ($before_img !== '') : ?>
                        <img class="compare-visual" src="<?php echo esc_url($before_img); ?>" alt="<?php esc_attr_e('Before renovation', 'olvane-studio'); ?>">
                    <?php else : ?>
                        <div class="compare-placeholder compare-placeholder--before">
                            <span style="font-family: var(--font-display); font-size: clamp(1.4rem, 2.5vw, 2.2rem); color: rgba(246,243,238,0.85);">
                                <?php esc_html_e('Existing 1920s Partitioned Layout', 'olvane-studio'); ?>
                            </span>
                            <span style="font-size: var(--text-xs); letter-spacing: 0.1em; text-transform: uppercase; color: rgba(246,243,238,0.52);">
                                <?php esc_html_e('Low daylight · Closed wall lines · Dated finish', 'olvane-studio'); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- After layer (clipped horizontally) -->
                <div class="compare-layer compare-layer--after">
                    <?php if ($after_img !== '') : ?>
                        <img class="compare-visual" src="<?php echo esc_url($after_img); ?>" alt="<?php esc_attr_e('After renovation', 'olvane-studio'); ?>">
                    <?php else : ?>
                        <div class="compare-placeholder compare-placeholder--after">
                            <span style="font-family: var(--font-display); font-size: clamp(1.4rem, 2.5vw, 2.2rem);">
                                <?php esc_html_e('Reimagined Warm Plaster & Oak Kitchen', 'olvane-studio'); ?>
                            </span>
                            <span style="font-size: var(--text-xs); letter-spacing: 0.1em; text-transform: uppercase; opacity: 0.72;">
                                <?php esc_html_e('Open sightlines · Honed limestone · South light', 'olvane-studio'); ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <span class="compare-tag compare-tag--after"><?php esc_html_e('After', 'olvane-studio'); ?></span>
                <span class="compare-tag compare-tag--before"><?php esc_html_e('Before', 'olvane-studio'); ?></span>

                <div class="compare-divider" aria-hidden="true">
                    <span class="compare-handle">↔</span>
                </div>

                <input
                    class="compare-range"
                    type="range"
                    min="2"
                    max="98"
                    value="52"
                    aria-label="<?php esc_attr_e('Compare before and after renovation', 'olvane-studio'); ?>"
                >
            </div>

            <div class="compare-caption">
                <span><?php esc_html_e('Slide with mouse, touch, or left/right arrow keys.', 'olvane-studio'); ?></span>
                <span><?php esc_html_e('Alder House, Portland · Completed 2026', 'olvane-studio'); ?></span>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_before_after', 'olvane_render_before_after');

/**
 * 4. Tactile Material Palette Showcase
 */
function olvane_render_materials(): string {
    $materials = [
        [
            'class'  => 'plaster',
            'origin' => 'Hand-Troweled Finish',
            'title'  => 'Warm Lime Plaster',
            'note'   => 'Breathable mineral walls that soften harsh afternoon glare and build subtle tonal depth across the day.',
        ],
        [
            'class'  => 'oak',
            'origin' => 'Quarter & Rift-Cut',
            'title'  => 'White Oak Joinery',
            'note'   => 'Straight-grain timber oiled matte for warm touch, hidden storage reveals, and lasting cabinet fronts.',
        ],
        [
            'class'  => 'travertine',
            'origin' => 'Honed & Unfilled',
            'title'  => 'Roman Travertine',
            'note'   => 'Quiet geological veining brought to counters, fireplace hearths, and bespoke entry plinths.',
        ],
        [
            'class'  => 'brass',
            'origin' => 'Living Metal Patina',
            'title'  => 'Unlacquered Brass',
            'note'   => 'Hardware and lighting fixtures engineered to deepen gracefully alongside years of everyday family use.',
        ],
    ];

    ob_start();
    ?>
    <section class="section--materials" id="materials" aria-labelledby="materials-heading">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <p class="eyebrow"><?php esc_html_e('Material Library', 'olvane-studio'); ?></p>
                    <h2 class="section-title" id="materials-heading"><?php esc_html_e('Surfaces chosen to grow richer with age', 'olvane-studio'); ?></h2>
                </div>
                <p class="section-intro">
                    <?php esc_html_e('We work from a disciplined, natural material library so every room in your home feels connected and calm.', 'olvane-studio'); ?>
                </p>
            </div>

            <div class="materials-grid">
                <?php foreach ($materials as $idx => $mat) : ?>
                    <?php $mat_img = (string) get_theme_mod('olvane_material_' . $mat['class'], ''); ?>
                    <article class="material-card reveal" style="--reveal-delay: <?php echo esc_attr((string) ($idx * 75)); ?>ms;">
                        <div class="material-swatch material-swatch--<?php echo esc_attr($mat['class']); ?>" <?php echo $mat_img === '' ? 'aria-hidden="true"' : ''; ?>>
                            <?php if ($mat_img !== '') : ?>
                                <img
                                    class="material-swatch__img"
                                    src="<?php echo esc_url($mat_img); ?>"
                                    alt="<?php echo esc_attr($mat['title']); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            <?php endif; ?>
                        </div>
                        <div class="material-card__body">
                            <p class="material-card__origin"><?php echo esc_html($mat['origin']); ?></p>
                            <h3 class="material-card__title"><?php echo esc_html($mat['title']); ?></h3>
                            <p class="material-card__note"><?php echo esc_html($mat['note']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_materials', 'olvane_render_materials');

/**
 * 5. Closing Architectural CTA Band
 */
function olvane_render_cta_band(): string {
    ob_start();
    ?>
    <section class="section--cta-band" aria-label="<?php esc_attr_e('Start your project', 'olvane-studio'); ?>">
        <div class="container cta-band__inner reveal">
            <h2 class="cta-band__title">
                <?php esc_html_e('Planning a renovation for', 'olvane-studio'); ?>
                <em><?php esc_html_e('2027?', 'olvane-studio'); ?></em>
            </h2>
            <a class="btn btn--hero" href="#contact">
                <span><?php esc_html_e('Book a Discovery Call', 'olvane-studio'); ?></span>
                <span class="btn__arrow" aria-hidden="true">→</span>
            </a>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_cta_band', 'olvane_render_cta_band');

/**
 * 6. Expanding 5-Card Accordion Team Filmstrip (Option 3)
 * Photos, names, roles, cities & bios editable via Appearance -> Customize -> Olvane Team Members (5).
 */
function olvane_render_team(): string {
    $defaults = [
        1 => ['name' => 'Maren Solberg',    'role' => 'Founding Principal & Architect',    'city' => 'Portland',      'bio' => 'Leads spatial vision, heritage house transformations, and long-term design direction across every commission.'],
        2 => ['name' => 'Tariq Al-Mansoor', 'role' => 'Director of Interior Architecture', 'city' => 'Seattle',       'bio' => 'Oversees full-home renovation drawings, daylight studies, and architectural detailing from schematic to permit.'],
        3 => ['name' => 'Keiko Watanabe',   'role' => 'Head of Millwork & Craft',          'city' => 'Vancouver',     'bio' => 'Draws custom rift-cut oak joinery, stone profiles, and hidden storage reveals in close partnership with makers.'],
        4 => ['name' => 'Nadia Okafor',     'role' => 'Lighting & Material Director',      'city' => 'San Francisco', 'bio' => 'Shapes tactile palettes of lime plaster, living brass, natural stone, and warm architectural lighting layers.'],
        5 => ['name' => 'Rafael Montoya',   'role' => 'Senior Project Architect',          'city' => 'Portland',      'bio' => 'Guides site reviews, contractor alignment, and calm milestone execution through move-in and final handover.'],
    ];

    $members = [];
    foreach ($defaults as $idx => $fallback) {
        $prefix = 'olvane_team_' . $idx;
        $name   = trim((string) get_theme_mod($prefix . '_name', $fallback['name']));
        $parts  = preg_split('/\s+/', $name) ?: [];
        $init   = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $init .= strtoupper(mb_substr($p, 0, 1));
        }
        $members[] = [
            'num'      => sprintf('%02d', $idx),
            'photo'    => (string) get_theme_mod($prefix . '_photo', ''),
            'name'     => $name !== '' ? $name : $fallback['name'],
            'initials' => $init !== '' ? $init : sprintf('%02d', $idx),
            'role'     => (string) get_theme_mod($prefix . '_role', $fallback['role']),
            'city'     => (string) get_theme_mod($prefix . '_city', $fallback['city']),
            'bio'      => (string) get_theme_mod($prefix . '_bio', $fallback['bio']),
        ];
    }

    ob_start();
    ?>
    <section class="section--team" id="team" aria-labelledby="team-heading">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <p class="eyebrow"><?php esc_html_e('The Studio', 'olvane-studio'); ?></p>
                    <h2 class="section-title" id="team-heading"><?php esc_html_e('Five minds behind every quiet room', 'olvane-studio'); ?></h2>
                </div>
                <p class="section-intro">
                    <?php esc_html_e('Architects, material specialists, and craft-focused designers working closely with homeowners from sketch to handover.', 'olvane-studio'); ?>
                </p>
            </div>

            <div class="team-strip reveal" data-team-strip>
                <?php foreach ($members as $idx => $member) : ?>
                    <?php $is_active = ($idx === 0); ?>
                    <article
                        class="team-card<?php echo $is_active ? ' is-active' : ''; ?>"
                        data-team-card
                        tabindex="0"
                        role="button"
                        aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>"
                    >
                        <div class="team-card__media">
                            <?php if ($member['photo'] !== '') : ?>
                                <img
                                    class="team-card__img"
                                    src="<?php echo esc_url($member['photo']); ?>"
                                    alt="<?php echo esc_attr($member['name'] . ', ' . $member['role']); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            <?php else : ?>
                                <div class="team-card__placeholder team-card__placeholder--<?php echo esc_attr((string) ($idx + 1)); ?>" aria-hidden="true">
                                    <span class="team-card__initials"><?php echo esc_html($member['initials']); ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="team-card__scrim" aria-hidden="true"></div>
                        </div>

                        <span class="team-card__num" aria-hidden="true"><?php echo esc_html($member['num']); ?></span>

                        <div class="team-card__info">
                            <p class="team-card__city"><?php echo esc_html($member['city']); ?></p>
                            <h3 class="team-card__name"><?php echo esc_html($member['name']); ?></h3>
                            <p class="team-card__role"><?php echo esc_html($member['role']); ?></p>
                            <div class="team-card__bio-wrap">
                                <p class="team-card__bio"><?php echo esc_html($member['bio']); ?></p>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_team', 'olvane_render_team');

/**
 * Global Preloader, Top Scroll Progress Bar & Floating Back-to-Top Button
 * Hooked directly into wp_body_open / wp_footer so they ALWAYS work even
 * when Elementor Pro replaces header.php and footer.php.
 */
function olvane_render_global_chrome_open(): void {
    if (is_admin()) {
        return;
    }
    ?>
    <div class="olvane-global-progress" aria-hidden="true">
        <span class="olvane-global-progress__bar" id="olvane-global-progress-bar"></span>
    </div>
    <div class="olvane-preloader" id="olvane-preloader" aria-hidden="true">
        <div class="olvane-preloader__wordmark"><span>Olvane Studio</span></div>
        <div class="olvane-preloader__rule"></div>
    </div>
    <?php
}
add_action('wp_body_open', 'olvane_render_global_chrome_open', 1);

function olvane_render_floating_top_btn(): void {
    if (is_admin()) {
        return;
    }
    ?>
    <button
        type="button"
        class="olvane-top-btn"
        id="olvane-top-btn"
        aria-label="<?php esc_attr_e('Scroll back to top', 'olvane-studio'); ?>"
    >
        <svg class="olvane-top-btn__ring" viewBox="0 0 52 52" aria-hidden="true">
            <circle class="olvane-top-btn__track" cx="26" cy="26" r="24"></circle>
            <circle class="olvane-top-btn__arc" cx="26" cy="26" r="24"></circle>
        </svg>
        <span class="olvane-top-btn__arrow" aria-hidden="true">↑</span>
    </button>
    <?php
}
add_action('wp_footer', 'olvane_render_floating_top_btn', 5);
