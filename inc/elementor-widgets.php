<?php
/**
 * Shortcodes & Custom Elementor Widgets for Olvane Studio.
 *
 * Exposes every key section inside Elementor ("Edit with Elementor") with
 * full Desktop / Tablet / Mobile responsive QC controls and Style tab options:
 * 1. Olvane Projects Grid       ([olvane_projects])
 * 2. Olvane Circular Gallery    ([olvane_circular_carousel])
 * 3. Olvane Studio Metrics      ([olvane_metrics])
 * 4. Olvane Process Steps       ([olvane_process])
 * 5. Olvane Testimonials        ([olvane_testimonials])
 *
 * Safely guarded so the theme still works cleanly even if Elementor is off.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Helper: Detect whether a page already embeds a given Elementor widget or shortcode
 * so front-page.php never renders a duplicate section.
 */
function olvane_page_has_widget(int $post_id, string $widget_name, string $shortcode = ''): bool {
    $elementor_data = (string) get_post_meta($post_id, '_elementor_data', true);
    if ($elementor_data !== '' && str_contains($elementor_data, $widget_name)) {
        return true;
    }

    if ($shortcode !== '') {
        if ($elementor_data !== '' && str_contains($elementor_data, $shortcode)) {
            return true;
        }
        $content = (string) get_post_field('post_content', $post_id);
        if (str_contains($content, '[' . $shortcode)) {
            return true;
        }
    }

    return false;
}

/**
 * Backwards-compatible alias for Projects check.
 */
function olvane_page_has_projects_widget(int $post_id): bool {
    return olvane_page_has_widget($post_id, 'olvane_projects_grid', 'olvane_projects');
}

/* ==========================================================================
   1. RENDERER & SHORTCODE — Selected Work / Projects Grid
   ========================================================================== */
function olvane_render_projects_section(array $args = []): string {
    $opts = wp_parse_args($args, [
        'eyebrow'     => __('Selected Work', 'olvane-studio'),
        'title'       => __('Renovations built to age gracefully', 'olvane-studio'),
        'intro'       => __('Explore residential transformations rooted in natural light, tactile stone, warm timber, and considered floor plans.', 'olvane-studio'),
        'all_label'   => __('All Work', 'olvane-studio'),
        'show_filter' => true,
        'columns'     => 3,
        'section_id'  => 'projects',
    ]);

    $columns = max(1, min(4, (int) $opts['columns']));

    $categories = get_terms([
        'taxonomy'   => 'project_category',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ]);

    $projects_query = olvane_query_projects('all');

    ob_start();
    ?>
    <section
        class="section section--projects"
        id="<?php echo esc_attr((string) $opts['section_id']); ?>"
        aria-labelledby="projects-heading"
        style="--olvane-cols: <?php echo esc_attr((string) $columns); ?>;"
    >
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <?php if ((string) $opts['eyebrow'] !== '') : ?>
                        <p class="eyebrow"><?php echo esc_html((string) $opts['eyebrow']); ?></p>
                    <?php endif; ?>
                    <?php if ((string) $opts['title'] !== '') : ?>
                        <h2 class="section-title" id="projects-heading"><?php echo esc_html((string) $opts['title']); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if ((string) $opts['intro'] !== '') : ?>
                    <p class="section-intro"><?php echo esc_html((string) $opts['intro']); ?></p>
                <?php endif; ?>
            </div>

            <?php if (!empty($opts['show_filter'])) : ?>
                <div class="filter-bar reveal" style="--reveal-delay: 80ms;">
                    <div class="filter-list" role="group" aria-label="<?php esc_attr_e('Filter projects by category', 'olvane-studio'); ?>">
                        <button type="button" class="filter-btn is-active" data-category="all" aria-pressed="true">
                            <?php echo esc_html((string) $opts['all_label']); ?>
                        </button>

                        <?php if (!is_wp_error($categories) && !empty($categories)) : ?>
                            <?php foreach ($categories as $term) : ?>
                                <button type="button" class="filter-btn" data-category="<?php echo esc_attr($term->slug); ?>" aria-pressed="false">
                                    <?php echo esc_html($term->name); ?>
                                </button>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <p class="filter-count" id="projects-count" aria-live="polite" aria-atomic="true">
                        <?php
                        $total = $projects_query->post_count;
                        echo esc_html(sprintf(
                            _n('%d project shown', '%d projects shown', $total, 'olvane-studio'),
                            $total
                        ));
                        ?>
                    </p>
                </div>
            <?php endif; ?>

            <div class="projects-grid projects-grid--cols" id="projects-grid" data-loading="false">
                <?php if ($projects_query->have_posts()) : ?>
                    <?php
                    $index = 0;
                    while ($projects_query->have_posts()) :
                        $projects_query->the_post();
                        set_query_var('olvane_card_index', $index);
                        get_template_part('inc/template-parts/project-card');
                        $index++;
                    endwhile;
                    wp_reset_postdata();
                    ?>
                <?php else : ?>
                    <p class="projects-empty"><?php esc_html_e('No projects found in this category yet.', 'olvane-studio'); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}

function olvane_projects_shortcode($atts = []): string {
    $parsed = shortcode_atts([
        'eyebrow'     => __('Selected Work', 'olvane-studio'),
        'title'       => __('Renovations built to age gracefully', 'olvane-studio'),
        'intro'       => __('Explore residential transformations rooted in natural light, tactile stone, warm timber, and considered floor plans.', 'olvane-studio'),
        'all_label'   => __('All Work', 'olvane-studio'),
        'show_filter' => 'yes',
        'columns'     => 3,
    ], (array) $atts, 'olvane_projects');

    $parsed['show_filter'] = ($parsed['show_filter'] === 'yes' || $parsed['show_filter'] === true || $parsed['show_filter'] === '1');
    return olvane_render_projects_section($parsed);
}
add_shortcode('olvane_projects', 'olvane_projects_shortcode');

/* ==========================================================================
   2. RENDERER & SHORTCODE — 3D Cylindrical Circular Carousel Gallery
   ========================================================================== */
function olvane_default_carousel_items(): array {
    $items = [];
    $query = olvane_query_projects('all');
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
            $items[] = [
                'image'   => ['url' => $img_url ?: ''],
                'caption' => get_the_title() . ' · ' . (string) get_post_meta(get_the_ID(), '_olvane_city', true),
                'link'    => ['url' => '#projects'],
            ];
        }
        wp_reset_postdata();
    }

    // Pad gracefully to 8 featured stills for a balanced cylinder geometry
    $extras = [
        'Warm Lime Plaster Study',
        'White Oak Millwork Detail',
        'Honed Limestone Hearth',
        'Brass & Travertine Kitchen',
        'North-Light Reading Corner',
        'Courtyard Glass Threshold',
        'Custom Linen Drapery',
        'Tadelakt Wet Room',
    ];
    $i = 0;
    while (count($items) < 8 && isset($extras[$i])) {
        $items[] = [
            'image'   => ['url' => ''],
            'caption' => $extras[$i],
            'link'    => ['url' => '#contact'],
        ];
        $i++;
    }

    return array_slice($items, 0, 10);
}

function olvane_render_circular_carousel(array $args = []): string {
    $opts = wp_parse_args($args, [
        'eyebrow'        => __('Studio Archive', 'olvane-studio'),
        'title'          => __('Materials, light, and lived-in stillness', 'olvane-studio'),
        'intro'          => __('Drag, swipe, or pause to inspect eight studies across our recent residential renovations.', 'olvane-studio'),
        'card_width'     => 300,
        'aspect_ratio'   => 1.55,
        'curve'          => 0.5,
        'speed'          => 12,
        'fade_color'     => '#060709',
        'captions'       => true,
        'pause_on_hover' => true,
        'parallax'       => 0.35,
        'intro_style'    => 'rise',
        'show_controls'  => true,
        'items'          => [],
        'section_id'     => 'gallery',
    ]);

    $items = !empty($opts['items']) && is_array($opts['items']) ? $opts['items'] : olvane_default_carousel_items();
    $fade  = sanitize_hex_color((string) $opts['fade_color']) ?: '#060709';

    ob_start();
    ?>
    <section
        class="olvane-carousel-band"
        id="<?php echo esc_attr((string) $opts['section_id']); ?>"
        style="--carousel-fade: <?php echo esc_attr($fade); ?>;"
        aria-label="<?php esc_attr_e('Featured gallery carousel', 'olvane-studio'); ?>"
    >
        <?php if ((string) $opts['eyebrow'] !== '' || (string) $opts['title'] !== '' || (string) $opts['intro'] !== '') : ?>
            <div class="container olvane-carousel-header reveal">
                <div>
                    <?php if ((string) $opts['eyebrow'] !== '') : ?>
                        <p class="eyebrow"><?php echo esc_html((string) $opts['eyebrow']); ?></p>
                    <?php endif; ?>
                    <?php if ((string) $opts['title'] !== '') : ?>
                        <h2 class="section-title"><?php echo esc_html((string) $opts['title']); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if ((string) $opts['intro'] !== '') : ?>
                    <p class="section-intro"><?php echo esc_html((string) $opts['intro']); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div
            class="cc-viewport"
            data-preset="cylinder"
            data-intro="<?php echo esc_attr((string) $opts['intro_style']); ?>"
            data-card-width="<?php echo esc_attr((string) max(150, (int) $opts['card_width'])); ?>"
            data-aspect-ratio="<?php echo esc_attr((string) max(0.6, (float) $opts['aspect_ratio'])); ?>"
            data-curve="<?php echo esc_attr((string) max(0.05, min(1.0, (float) $opts['curve']))); ?>"
            data-speed="<?php echo esc_attr((string) (float) $opts['speed']); ?>"
            data-pause-hover="<?php echo !empty($opts['pause_on_hover']) ? 'true' : 'false'; ?>"
            data-parallax="<?php echo esc_attr((string) max(0, min(1.0, (float) $opts['parallax']))); ?>"
        >
            <div class="cc-stage">
                <div class="cc-ring">
                    <?php foreach (array_values($items) as $idx => $item) : ?>
                        <?php
                        $img_url = isset($item['image']['url']) ? (string) $item['image']['url'] : '';
                        $caption = isset($item['caption']) ? (string) $item['caption'] : '';
                        $link    = isset($item['link']['url']) ? (string) $item['link']['url'] : '';
                        ?>
                        <figure class="cc-card">
                            <?php if ($link !== '') : ?>
                                <a class="cc-card__link" href="<?php echo esc_url($link); ?>">
                            <?php endif; ?>

                            <?php if ($img_url !== '') : ?>
                                <img
                                    class="cc-card__img"
                                    src="<?php echo esc_url($img_url); ?>"
                                    alt="<?php echo esc_attr($caption !== '' ? $caption : sprintf(__('Gallery image %d', 'olvane-studio'), $idx + 1)); ?>"
                                    loading="lazy"
                                    decoding="async"
                                >
                            <?php else : ?>
                                <div class="cc-card__placeholder" aria-hidden="true">
                                    <span class="cc-card__index"><?php echo esc_html(sprintf('%02d', $idx + 1)); ?></span>
                                    <span class="cc-card__hint"><?php esc_html_e('Studio Study', 'olvane-studio'); ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($opts['captions']) && $caption !== '') : ?>
                                <figcaption class="cc-card__caption"><?php echo esc_html($caption); ?></figcaption>
                            <?php endif; ?>

                            <?php if ($link !== '') : ?>
                                </a>
                            <?php endif; ?>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($opts['show_controls'])) : ?>
            <div class="container cc-controls">
                <button type="button" class="cc-control-btn" data-cc-prev aria-label="<?php esc_attr_e('Rotate gallery left', 'olvane-studio'); ?>">← Prev</button>
                <button type="button" class="cc-control-btn" data-cc-toggle aria-pressed="false"><?php esc_html_e('Pause', 'olvane-studio'); ?></button>
                <button type="button" class="cc-control-btn" data-cc-next aria-label="<?php esc_attr_e('Rotate gallery right', 'olvane-studio'); ?>">Next →</button>
            </div>
        <?php endif; ?>
    </section>
    <?php
    return (string) ob_get_clean();
}

function olvane_circular_carousel_shortcode($atts = []): string {
    $parsed = shortcode_atts([
        'eyebrow'        => __('Studio Archive', 'olvane-studio'),
        'title'          => __('Materials, light, and lived-in stillness', 'olvane-studio'),
        'intro'          => __('Drag, swipe, or pause to inspect eight studies across our recent residential renovations.', 'olvane-studio'),
        'card_width'     => 300,
        'aspect_ratio'   => 1.55,
        'curve'          => 0.5,
        'speed'          => 12,
        'fade_color'     => '#060709',
        'captions'       => 'yes',
        'pause_on_hover' => 'yes',
        'parallax'       => 0.35,
    ], (array) $atts, 'olvane_circular_carousel');

    $parsed['captions']       = ($parsed['captions'] === 'yes' || $parsed['captions'] === '1');
    $parsed['pause_on_hover'] = ($parsed['pause_on_hover'] === 'yes' || $parsed['pause_on_hover'] === '1');
    return olvane_render_circular_carousel($parsed);
}
add_shortcode('olvane_circular_carousel', 'olvane_circular_carousel_shortcode');

/* ==========================================================================
   3. RENDERER & SHORTCODE — Studio Metrics Band
   ========================================================================== */
function olvane_render_metrics_band(array $args = []): string {
    $default_items = [
        ['value' => '12', 'prefix' => '', 'suffix' => '+', 'label' => 'Years of Practice', 'note' => 'Residential architecture & interiors'],
        ['value' => '48', 'prefix' => '', 'suffix' => '', 'label' => 'Completed Homes', 'note' => 'Across Oregon, WA & California'],
        ['value' => '9', 'prefix' => '', 'suffix' => '', 'label' => 'Design Awards', 'note' => 'Regional & editorial honors'],
        ['value' => '100', 'prefix' => '', 'suffix' => '%', 'label' => 'Senior-Led Projects', 'note' => 'Direct principal involvement'],
    ];

    $opts = wp_parse_args($args, [
        'items'        => $default_items,
        'cols_desktop' => 4,
        'cols_tablet'  => 2,
        'cols_mobile'  => 2,
    ]);

    $style = sprintf(
        '--metrics-cols-desktop: %d; --metrics-cols-tablet: %d; --metrics-cols-mobile: %d;',
        max(1, min(4, (int) $opts['cols_desktop'])),
        max(1, min(4, (int) $opts['cols_tablet'])),
        max(1, min(2, (int) $opts['cols_mobile']))
    );

    ob_start();
    ?>
    <section class="section--metrics" aria-label="<?php esc_attr_e('Studio milestones', 'olvane-studio'); ?>">
        <div class="container">
            <div class="metrics-grid reveal" style="<?php echo esc_attr($style); ?>">
                <?php foreach ((array) $opts['items'] as $item) : ?>
                    <?php
                    $value  = (string) ($item['value'] ?? '');
                    $prefix = (string) ($item['prefix'] ?? '');
                    $suffix = (string) ($item['suffix'] ?? '');
                    ?>
                    <div class="metric-card">
                        <p
                            class="metric-value"
                            data-count-target="<?php echo esc_attr($value); ?>"
                            data-count-prefix="<?php echo esc_attr($prefix); ?>"
                            data-count-suffix="<?php echo esc_attr($suffix); ?>"
                        ><?php echo esc_html($prefix . $value . $suffix); ?></p>
                        <p class="metric-label"><?php echo esc_html((string) ($item['label'] ?? '')); ?></p>
                        <?php if (!empty($item['note'])) : ?>
                            <p class="metric-note"><?php echo esc_html((string) $item['note']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_metrics', static fn() => olvane_render_metrics_band());

/* ==========================================================================
   4. RENDERER & SHORTCODE — Renovation Process Steps
   ========================================================================== */
function olvane_render_process_steps(array $args = []): string {
    $default_steps = [
        ['num' => '01', 'title' => 'Discovery & Walk-Through', 'text' => 'We visit your home, listen to how you live, review budget ranges, and define clear renovation goals.'],
        ['num' => '02', 'title' => 'Concept & Material Palette', 'text' => 'Floor plan options, lighting direction, stone, timber, and plaster samples come together into one cohesive vision.'],
        ['num' => '03', 'title' => 'Drawings & Site Supervision', 'text' => 'Detailed millwork and permit sets keep builders aligned, with regular site visits guarding every reveal.'],
        ['num' => '04', 'title' => 'Styling & Handover', 'text' => 'Custom furniture, textiles, art, and lighting are installed so your finished home feels calm from day one.'],
    ];

    $opts = wp_parse_args($args, [
        'eyebrow'      => __('How We Work', 'olvane-studio'),
        'title'        => __('A calm, four-phase renovation process', 'olvane-studio'),
        'intro'        => __('Clear milestones keep decisions simple from your first consultation to moving day.', 'olvane-studio'),
        'steps'        => $default_steps,
        'cols_desktop' => 4,
        'cols_tablet'  => 2,
        'cols_mobile'  => 1,
    ]);

    $style = sprintf(
        '--process-cols-desktop: %d; --process-cols-tablet: %d; --process-cols-mobile: %d;',
        max(1, min(4, (int) $opts['cols_desktop'])),
        max(1, min(4, (int) $opts['cols_tablet'])),
        max(1, min(2, (int) $opts['cols_mobile']))
    );

    ob_start();
    ?>
    <section class="section--process" id="process" aria-labelledby="process-heading">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <?php if ((string) $opts['eyebrow'] !== '') : ?>
                        <p class="eyebrow"><?php echo esc_html((string) $opts['eyebrow']); ?></p>
                    <?php endif; ?>
                    <h2 class="section-title" id="process-heading"><?php echo esc_html((string) $opts['title']); ?></h2>
                </div>
                <?php if ((string) $opts['intro'] !== '') : ?>
                    <p class="section-intro"><?php echo esc_html((string) $opts['intro']); ?></p>
                <?php endif; ?>
            </div>

            <div class="process-grid reveal" style="<?php echo esc_attr($style); ?>">
                <?php foreach ((array) $opts['steps'] as $step) : ?>
                    <article class="process-card">
                        <span class="process-card__num"><?php echo esc_html((string) ($step['num'] ?? '')); ?></span>
                        <h3 class="process-card__title"><?php echo esc_html((string) ($step['title'] ?? '')); ?></h3>
                        <p class="process-card__text"><?php echo esc_html((string) ($step['text'] ?? '')); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_process', static fn() => olvane_render_process_steps());

/* ==========================================================================
   5. RENDERER & SHORTCODE — Client Testimonials
   ========================================================================== */
function olvane_render_testimonials(array $args = []): string {
    $default_items = [
        [
            'quote'  => '“Olvane gave our 1920s house back its daylight and quiet warmth. Every cabinet line feels intentional.”',
            'author' => 'Hannah & David K.',
            'meta'   => 'Alder House, Portland',
        ],
        [
            'quote'  => '“Their material discipline saved us months of second-guessing. We trusted the drawings and loved the result.”',
            'author' => 'Priya Nair',
            'meta'   => 'Cedar Street Kitchen, Seattle',
        ],
        [
            'quote'  => '“Calm communication during construction is rare. The finished courtyard feels effortless every morning.”',
            'author' => 'Thomas & Claire B.',
            'meta'   => 'Marlow Courtyard, San Francisco',
        ],
        [
            'quote'  => '“From the first walk-through to lighting placement, the studio brought clarity to every renovation choice.”',
            'author' => 'Owen & Mei L.',
            'meta'   => 'Linden Loft, Vancouver',
        ],
    ];

    $opts = wp_parse_args($args, [
        'eyebrow'      => __('Homeowner Notes', 'olvane-studio'),
        'title'        => __('Words from people living in our work', 'olvane-studio'),
        'items'        => $default_items,
        'cols_desktop' => 2,
        'cols_tablet'  => 2,
        'cols_mobile'  => 1,
    ]);

    $style = sprintf(
        '--testimonials-cols-desktop: %d; --testimonials-cols-tablet: %d; --testimonials-cols-mobile: %d;',
        max(1, min(4, (int) $opts['cols_desktop'])),
        max(1, min(3, (int) $opts['cols_tablet'])),
        max(1, min(2, (int) $opts['cols_mobile']))
    );

    ob_start();
    ?>
    <section class="section--testimonials" id="testimonials" aria-labelledby="testimonials-heading">
        <div class="container">
            <div class="section-header reveal">
                <div>
                    <?php if ((string) $opts['eyebrow'] !== '') : ?>
                        <p class="eyebrow"><?php echo esc_html((string) $opts['eyebrow']); ?></p>
                    <?php endif; ?>
                    <h2 class="section-title" id="testimonials-heading"><?php echo esc_html((string) $opts['title']); ?></h2>
                </div>
            </div>

            <div class="testimonials-grid reveal" style="<?php echo esc_attr($style); ?>">
                <?php foreach (array_values((array) $opts['items']) as $t_idx => $item) : ?>
                    <article class="testimonial-card">
                        <span class="testimonial-card__index" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $t_idx + 1)); ?></span>
                        <blockquote class="testimonial-card__quote"><?php echo esc_html((string) ($item['quote'] ?? '')); ?></blockquote>
                        <div class="testimonial-card__footer">
                            <p class="testimonial-card__author"><?php echo esc_html((string) ($item['author'] ?? '')); ?></p>
                            <?php if (!empty($item['meta'])) : ?>
                                <p class="testimonial-card__meta"><?php echo esc_html((string) $item['meta']); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('olvane_testimonials', static fn() => olvane_render_testimonials());

/* ==========================================================================
   ELEMENTOR CATEGORY & WIDGET REGISTRATION
   ========================================================================== */
function olvane_register_elementor_category(\Elementor\Elements_Manager $elements_manager): void {
    $elements_manager->add_category('olvane-studio', [
        'title' => __('Olvane Studio', 'olvane-studio'),
        'icon'  => 'fa fa-home',
    ]);
}
add_action('elementor/elements/categories_registered', 'olvane_register_elementor_category');

function olvane_register_elementor_widgets(\Elementor\Widgets_Manager $widgets_manager): void {
    if (!class_exists('\Elementor\Widget_Base')) {
        return;
    }

    // Widget 1: Olvane Projects Grid
    class Olvane_Projects_Widget extends \Elementor\Widget_Base {
        public function get_name(): string { return 'olvane_projects_grid'; }
        public function get_title(): string { return __('Olvane Projects Grid', 'olvane-studio'); }
        public function get_icon(): string { return 'eicon-gallery-grid'; }
        public function get_categories(): array { return ['olvane-studio']; }

        protected function register_controls(): void {
            $this->start_controls_section('content_section', [
                'label' => __('Content', 'olvane-studio'),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]);
            $this->add_control('eyebrow', ['label' => __('Eyebrow', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Selected Work']);
            $this->add_control('title', ['label' => __('Heading', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Renovations built to age gracefully']);
            $this->add_control('intro', ['label' => __('Intro', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Explore residential transformations rooted in natural light, tactile stone, warm timber, and considered floor plans.']);
            $this->add_control('show_filter', ['label' => __('Show Filter Bar', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes']);
            $this->add_control('all_label', ['label' => __('"All" Label', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'All Work', 'condition' => ['show_filter' => 'yes']]);
            $this->add_control('columns', ['label' => __('Desktop Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '3', 'options' => ['1' => '1', '2' => '2', '3' => '3', '4' => '4']]);
            $this->end_controls_section();

            $this->start_controls_section('style_section', ['label' => __('Style & Responsive', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
            $this->add_control('bg_color', ['label' => __('Background', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .section--projects' => 'background-color: {{VALUE}};']]);
            $this->add_control('heading_color', ['label' => __('Heading Color', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .section-title' => 'color: {{VALUE}};']]);
            $this->add_control('accent_color', ['label' => __('Accent Color', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .eyebrow, {{WRAPPER}} .project-card__category' => 'color: {{VALUE}};', '{{WRAPPER}} .filter-btn.is-active' => 'background-color: {{VALUE}}; border-color: {{VALUE}};']]);
            $this->add_responsive_control('section_padding', ['label' => __('Section Padding', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::DIMENSIONS, 'size_units' => ['px', 'rem'], 'selectors' => ['{{WRAPPER}} .section--projects' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']]);
            $this->end_controls_section();
        }

        protected function render(): void {
            $s = $this->get_settings_for_display();
            echo olvane_render_projects_section([
                'eyebrow'     => (string) ($s['eyebrow'] ?? ''),
                'title'       => (string) ($s['title'] ?? ''),
                'intro'       => (string) ($s['intro'] ?? ''),
                'all_label'   => (string) ($s['all_label'] ?? 'All Work'),
                'show_filter' => ($s['show_filter'] ?? 'yes') === 'yes',
                'columns'     => (int) ($s['columns'] ?? 3),
            ]);
        }
    }

    // Widget 2: Olvane Circular Gallery (3D Cylindrical Carousel)
    class Olvane_Circular_Carousel_Widget extends \Elementor\Widget_Base {
        public function get_name(): string { return 'olvane_circular_carousel'; }
        public function get_title(): string { return __('Olvane Circular Gallery', 'olvane-studio'); }
        public function get_icon(): string { return 'eicon-carousel-loop'; }
        public function get_categories(): array { return ['olvane-studio']; }

        protected function register_controls(): void {
            $this->start_controls_section('header_section', ['label' => __('Header Copy', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
            $this->add_control('eyebrow', ['label' => __('Eyebrow', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Studio Archive']);
            $this->add_control('title', ['label' => __('Heading', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Materials, light, and lived-in stillness']);
            $this->add_control('intro', ['label' => __('Intro Copy', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Drag, swipe, or pause to inspect eight studies across our recent residential renovations.']);
            $this->end_controls_section();

            $this->start_controls_section('slides_section', ['label' => __('Gallery Slides (8–10 recommended)', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
            $repeater = new \Elementor\Repeater();
            $repeater->add_control('image', ['label' => __('Image', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => ['url' => '']]);
            $repeater->add_control('caption', ['label' => __('Caption', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Project Study']);
            $repeater->add_control('link', ['label' => __('Optional Link', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::URL, 'default' => ['url' => '#projects']]);

            $this->add_control('items', [
                'label'       => __('Slides (leave empty to auto-pull from Projects)', 'olvane-studio'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'title_field' => '{{{ caption }}}',
                'default'     => [],
            ]);
            $this->end_controls_section();

            $this->start_controls_section('carousel_settings', ['label' => __('3D Carousel Settings', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
            $this->add_control('card_width', ['label' => __('Card Width (px, auto-scales on tablet/mobile)', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 300, 'min' => 160, 'max' => 480]);
            $this->add_control('aspect_ratio', ['label' => __('Aspect Ratio (width / height)', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 1.55, 'min' => 0.7, 'max' => 2.2, 'step' => 0.05]);
            $this->add_control('curve', ['label' => __('Cylinder Curve (0.1–1.0)', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0.1, 'max' => 1, 'step' => 0.05]], 'default' => ['size' => 0.5]]);
            $this->add_control('speed', ['label' => __('Rotation Speed (deg/sec)', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 12, 'min' => 0, 'max' => 40]);
            $this->add_control('parallax', ['label' => __('Scroll Parallax (0–1)', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 1, 'step' => 0.05]], 'default' => ['size' => 0.35]]);
            $this->add_control('intro_style', ['label' => __('Intro Animation', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'rise', 'options' => ['rise' => 'Rise', 'none' => 'None']]);
            $this->add_control('captions', ['label' => __('Show Captions', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes']);
            $this->add_control('pause_on_hover', ['label' => __('Pause on Hover', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes']);
            $this->add_control('show_controls', ['label' => __('Show Prev / Pause / Next Controls', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes']);
            $this->end_controls_section();

            $this->start_controls_section('style_section', ['label' => __('Colors & Responsive Spacing', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
            $this->add_control('fade_color', ['label' => __('Background & Edge Fade Color', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#060709']);
            $this->add_responsive_control('band_padding', ['label' => __('Section Padding', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::DIMENSIONS, 'size_units' => ['px', 'rem'], 'selectors' => ['{{WRAPPER}} .olvane-carousel-band' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']]);
            $this->end_controls_section();
        }

        protected function render(): void {
            $s = $this->get_settings_for_display();
            echo olvane_render_circular_carousel([
                'eyebrow'        => (string) ($s['eyebrow'] ?? ''),
                'title'          => (string) ($s['title'] ?? ''),
                'intro'          => (string) ($s['intro'] ?? ''),
                'card_width'     => (int) ($s['card_width'] ?? 300),
                'aspect_ratio'   => (float) ($s['aspect_ratio'] ?? 1.55),
                'curve'          => (float) ($s['curve']['size'] ?? 0.5),
                'speed'          => (float) ($s['speed'] ?? 12),
                'parallax'       => (float) ($s['parallax']['size'] ?? 0.35),
                'fade_color'     => (string) ($s['fade_color'] ?? '#060709'),
                'intro_style'    => (string) ($s['intro_style'] ?? 'rise'),
                'captions'       => ($s['captions'] ?? 'yes') === 'yes',
                'pause_on_hover' => ($s['pause_on_hover'] ?? 'yes') === 'yes',
                'show_controls'  => ($s['show_controls'] ?? 'yes') === 'yes',
                'items'          => is_array($s['items'] ?? null) ? $s['items'] : [],
            ]);
        }
    }

    // Widget 3: Olvane Studio Metrics
    class Olvane_Metrics_Widget extends \Elementor\Widget_Base {
        public function get_name(): string { return 'olvane_metrics_band'; }
        public function get_title(): string { return __('Olvane Studio Metrics', 'olvane-studio'); }
        public function get_icon(): string { return 'eicon-counter'; }
        public function get_categories(): array { return ['olvane-studio']; }

        protected function register_controls(): void {
            $this->start_controls_section('content_section', ['label' => __('Metrics', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
            $rep = new \Elementor\Repeater();
            $rep->add_control('value', ['label' => __('Number', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '48']);
            $rep->add_control('prefix', ['label' => __('Prefix', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '']);
            $rep->add_control('suffix', ['label' => __('Suffix', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '+']);
            $rep->add_control('label', ['label' => __('Label', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Completed Homes']);
            $rep->add_control('note', ['label' => __('Small Note', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Across Oregon & WA']);
            $this->add_control('items', [
                'label'       => __('Items', 'olvane-studio'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $rep->get_controls(),
                'title_field' => '{{{ value }}}{{{ suffix }}} — {{{ label }}}',
                'default'     => [
                    ['value' => '12', 'prefix' => '', 'suffix' => '+', 'label' => 'Years of Practice', 'note' => 'Residential architecture & interiors'],
                    ['value' => '48', 'prefix' => '', 'suffix' => '', 'label' => 'Completed Homes', 'note' => 'Across Oregon, WA & California'],
                    ['value' => '9', 'prefix' => '', 'suffix' => '', 'label' => 'Design Awards', 'note' => 'Regional & editorial honors'],
                    ['value' => '100', 'prefix' => '', 'suffix' => '%', 'label' => 'Senior-Led Projects', 'note' => 'Direct principal involvement'],
                ],
            ]);
            $this->add_control('cols_desktop', ['label' => __('Desktop Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '4', 'options' => ['2' => '2', '3' => '3', '4' => '4']]);
            $this->add_control('cols_tablet', ['label' => __('Tablet Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '2', 'options' => ['1' => '1', '2' => '2', '4' => '4']]);
            $this->add_control('cols_mobile', ['label' => __('Mobile Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '2', 'options' => ['1' => '1', '2' => '2']]);
            $this->end_controls_section();
        }

        protected function render(): void {
            $s = $this->get_settings_for_display();
            echo olvane_render_metrics_band([
                'items'        => is_array($s['items'] ?? null) ? $s['items'] : [],
                'cols_desktop' => (int) ($s['cols_desktop'] ?? 4),
                'cols_tablet'  => (int) ($s['cols_tablet'] ?? 2),
                'cols_mobile'  => (int) ($s['cols_mobile'] ?? 2),
            ]);
        }
    }

    // Widget 4: Olvane Process Steps
    class Olvane_Process_Widget extends \Elementor\Widget_Base {
        public function get_name(): string { return 'olvane_process_steps'; }
        public function get_title(): string { return __('Olvane Process Steps', 'olvane-studio'); }
        public function get_icon(): string { return 'eicon-number-field'; }
        public function get_categories(): array { return ['olvane-studio']; }

        protected function register_controls(): void {
            $this->start_controls_section('content_section', ['label' => __('Content', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
            $this->add_control('eyebrow', ['label' => __('Eyebrow', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'How We Work']);
            $this->add_control('title', ['label' => __('Heading', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'A calm, four-phase renovation process']);
            $this->add_control('intro', ['label' => __('Intro Copy', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Clear milestones keep decisions simple from your first consultation to moving day.']);
            $rep = new \Elementor\Repeater();
            $rep->add_control('num', ['label' => __('Step Number', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '01']);
            $rep->add_control('title', ['label' => __('Step Title', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Discovery']);
            $rep->add_control('text', ['label' => __('Description', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'We visit your home and align on goals, scope, and budget.']);
            $this->add_control('steps', [
                'label'       => __('Steps', 'olvane-studio'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $rep->get_controls(),
                'title_field' => '{{{ num }}} · {{{ title }}}',
                'default'     => [
                    ['num' => '01', 'title' => 'Discovery & Walk-Through', 'text' => 'We visit your home, listen to how you live, review budget ranges, and define clear renovation goals.'],
                    ['num' => '02', 'title' => 'Concept & Material Palette', 'text' => 'Floor plan options, lighting direction, stone, timber, and plaster samples come together into one cohesive vision.'],
                    ['num' => '03', 'title' => 'Drawings & Site Supervision', 'text' => 'Detailed millwork and permit sets keep builders aligned, with regular site visits guarding every reveal.'],
                    ['num' => '04', 'title' => 'Styling & Handover', 'text' => 'Custom furniture, textiles, art, and lighting are installed so your finished home feels calm from day one.'],
                ],
            ]);
            $this->add_control('cols_desktop', ['label' => __('Desktop Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '4', 'options' => ['2' => '2', '3' => '3', '4' => '4']]);
            $this->add_control('cols_tablet', ['label' => __('Tablet Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '2', 'options' => ['1' => '1', '2' => '2']]);
            $this->add_control('cols_mobile', ['label' => __('Mobile Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '1', 'options' => ['1' => '1', '2' => '2']]);
            $this->end_controls_section();
        }

        protected function render(): void {
            $s = $this->get_settings_for_display();
            echo olvane_render_process_steps([
                'eyebrow'      => (string) ($s['eyebrow'] ?? ''),
                'title'        => (string) ($s['title'] ?? ''),
                'intro'        => (string) ($s['intro'] ?? ''),
                'steps'        => is_array($s['steps'] ?? null) ? $s['steps'] : [],
                'cols_desktop' => (int) ($s['cols_desktop'] ?? 4),
                'cols_tablet'  => (int) ($s['cols_tablet'] ?? 2),
                'cols_mobile'  => (int) ($s['cols_mobile'] ?? 1),
            ]);
        }
    }

    // Widget 5: Olvane Testimonials
    class Olvane_Testimonials_Widget extends \Elementor\Widget_Base {
        public function get_name(): string { return 'olvane_testimonials'; }
        public function get_title(): string { return __('Olvane Testimonials', 'olvane-studio'); }
        public function get_icon(): string { return 'eicon-testimonial-carousel'; }
        public function get_categories(): array { return ['olvane-studio']; }

        protected function register_controls(): void {
            $this->start_controls_section('content_section', ['label' => __('Testimonials', 'olvane-studio'), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
            $this->add_control('eyebrow', ['label' => __('Eyebrow', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Homeowner Notes']);
            $this->add_control('title', ['label' => __('Heading', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Words from people living in our work']);
            $rep = new \Elementor\Repeater();
            $rep->add_control('quote', ['label' => __('Quote', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => '“Every detail feels intentional.”']);
            $rep->add_control('author', ['label' => __('Homeowner Name', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Hannah & David K.']);
            $rep->add_control('meta', ['label' => __('Project / City', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Alder House, Portland']);
            $this->add_control('items', [
                'label'       => __('Quotes', 'olvane-studio'),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $rep->get_controls(),
                'title_field' => '{{{ author }}}',
                'default'     => [
                    ['quote' => '“Olvane gave our 1920s house back its daylight and quiet warmth. Every cabinet line feels intentional.”', 'author' => 'Hannah & David K.', 'meta' => 'Alder House, Portland'],
                    ['quote' => '“Their material discipline saved us months of second-guessing. We trusted the drawings and loved the result.”', 'author' => 'Priya Nair', 'meta' => 'Cedar Street Kitchen, Seattle'],
                    ['quote' => '“Calm communication during construction is rare. The finished courtyard feels effortless every morning.”', 'author' => 'Thomas & Claire B.', 'meta' => 'Marlow Courtyard, San Francisco'],
                    ['quote' => '“From the first walk-through to lighting placement, the studio brought clarity to every renovation choice.”', 'author' => 'Owen & Mei L.', 'meta' => 'Linden Loft, Vancouver'],
                ],
            ]);
            $this->add_control('cols_desktop', ['label' => __('Desktop Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '2', 'options' => ['1' => '1', '2' => '2', '3' => '3', '4' => '4']]);
            $this->add_control('cols_tablet', ['label' => __('Tablet Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '2', 'options' => ['1' => '1', '2' => '2']]);
            $this->add_control('cols_mobile', ['label' => __('Mobile Columns', 'olvane-studio'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '1', 'options' => ['1' => '1', '2' => '2']]);
            $this->end_controls_section();
        }

        protected function render(): void {
            $s = $this->get_settings_for_display();
            echo olvane_render_testimonials([
                'eyebrow'      => (string) ($s['eyebrow'] ?? ''),
                'title'        => (string) ($s['title'] ?? ''),
                'items'        => is_array($s['items'] ?? null) ? $s['items'] : [],
                'cols_desktop' => (int) ($s['cols_desktop'] ?? 3),
                'cols_tablet'  => (int) ($s['cols_tablet'] ?? 2),
                'cols_mobile'  => (int) ($s['cols_mobile'] ?? 1),
            ]);
        }
    }

    $widgets_manager->register(new Olvane_Projects_Widget());
    $widgets_manager->register(new Olvane_Circular_Carousel_Widget());
    $widgets_manager->register(new Olvane_Metrics_Widget());
    $widgets_manager->register(new Olvane_Process_Widget());
    $widgets_manager->register(new Olvane_Testimonials_Widget());
}
add_action('elementor/widgets/register', 'olvane_register_elementor_widgets');
