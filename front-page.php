<?php
/**
 * One-Page Front Page Template for Olvane Studio.
 *
 * Layout order:
 * 1. Elementor / WordPress Page Content (top slot — displays your custom Hero banner
 *    and any Elementor widgets you add, including the "Olvane Projects Grid" widget).
 * 2. Selected Work (Projects CPT + AJAX filter) — rendered automatically here ONLY if
 *    you haven't placed the "Olvane Projects Grid" widget or [olvane_projects] shortcode
 *    inside Elementor yet (prevents duplicates).
 * 3. Services — 4 interior design services in a smooth CSS-grid accordion.
 * 4. Contact — Hand-coded enquiry form saved to wp-admin ('enquiry' CPT).
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$has_elementor_projects = false;

$services = [
    [
        'num'   => '01',
        'title' => __('Spatial Planning & Feasibility', 'olvane-studio'),
        'lead'  => __('Reimagining floor plans before a single wall is moved.', 'olvane-studio'),
        'body'  => __('We audit daylight, circulation, structural load paths, and daily family habits to produce measured test fits, zoning options, and a realistic budget-to-scope roadmap. Ideal for homeowners weighing whether to remodel, extend, or reconfigure.', 'olvane-studio'),
        'meta'  => __('4–6 weeks · Measured survey, 2D layout options, preliminary budget', 'olvane-studio'),
    ],
    [
        'num'   => '02',
        'title' => __('Full Home Renovation', 'olvane-studio'),
        'lead'  => __('End-to-end architectural direction from concept through handover.', 'olvane-studio'),
        'body'  => __('We lead material palettes, custom architectural detailing, lighting plans, permit drawing coordination, and contractor site reviews. You have one calm, accountable studio guiding every decision from demolition day to final walkthrough.', 'olvane-studio'),
        'meta'  => __('4–9 months · Full drawing set, tender support, site supervision', 'olvane-studio'),
    ],
    [
        'num'   => '03',
        'title' => __('Kitchen, Bath & Custom Millwork', 'olvane-studio'),
        'lead'  => __('Hard-working rooms crafted with quiet, enduring materials.', 'olvane-studio'),
        'body'  => __('Every cabinet reveal, stone edge profile, brass fixture, and integrated storage niche is drawn to the millimeter. We collaborate directly with local cabinetmakers and stone yards to deliver tactile joinery built for decades of daily use.', 'olvane-studio'),
        'meta'  => __('8–14 weeks · Elevations, material samples, fabricator coordination', 'olvane-studio'),
    ],
    [
        'num'   => '04',
        'title' => __('Furniture, Lighting & Styling', 'olvane-studio'),
        'lead'  => __('The final layer that turns renovated architecture into home.', 'olvane-studio'),
        'body'  => __('Once dust settles, we curate natural textiles, sculptural lighting, heirloom-grade furniture, rugs, and artwork tailored to the room proportions and light. We handle ordering, white-glove delivery, and final installation day styling.', 'olvane-studio'),
        'meta'  => __('6–10 weeks · Sourcing, procurement tracking, installation day', 'olvane-studio'),
    ],
];

$enquiry_status = isset($_GET['enquiry']) ? sanitize_key((string) wp_unslash($_GET['enquiry'])) : '';

/* --------------------------------------------------------------------------
 * 1. ELEMENTOR / WORDPRESS CONTENT (TOP — your Hero banner & custom widgets)
 * -------------------------------------------------------------------------- */
if (have_posts()) :
    while (have_posts()) :
        the_post();
        $has_elementor_projects = olvane_page_has_projects_widget((int) get_the_ID());
        $olvane_is_preview      = (
            isset($_GET['elementor-preview']) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            || (class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->preview->is_preview_mode())
        );
        $olvane_has_content = (
            trim((string) get_the_content()) !== ''
            || get_post_meta(get_the_ID(), '_elementor_edit_mode', true) === 'builder'
        );

        if ($olvane_is_preview || $olvane_has_content) :
            ?>
            <div class="olvane-editor-area" id="top">
                <?php the_content(); ?>
            </div>
            <?php
        endif;
    endwhile;
endif;

/* --------------------------------------------------------------------------
 * 2. WEIGHTAGE SECTIONS & PROJECTS (auto-hide here once added in Elementor)
 * -------------------------------------------------------------------------- */
$home_post_id = (int) get_queried_object_id();

if (!olvane_page_has_widget($home_post_id, 'olvane_metrics_band', 'olvane_metrics')) {
    echo olvane_render_metrics_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

if (!olvane_page_has_widget($home_post_id, 'olvane_manifesto', 'olvane_manifesto')) {
    echo olvane_render_manifesto(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

echo olvane_render_marquee(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

if (!olvane_page_has_widget($home_post_id, 'olvane_circular_carousel', 'olvane_circular_carousel')) {
    echo olvane_render_circular_carousel(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

if (!$has_elementor_projects) {
    echo olvane_render_projects_section(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

if (!olvane_page_has_widget($home_post_id, 'olvane_before_after', 'olvane_before_after')) {
    echo olvane_render_before_after(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

if (!olvane_page_has_widget($home_post_id, 'olvane_materials', 'olvane_materials')) {
    echo olvane_render_materials(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

if (!olvane_page_has_widget($home_post_id, 'olvane_process_steps', 'olvane_process')) {
    echo olvane_render_process_steps(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

echo olvane_render_team(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
?>

<!-- 3. SERVICES -->
<section class="section section--surface" id="services" aria-labelledby="services-heading">
    <div class="container services-layout">
        <div class="services-aside reveal">
            <p class="eyebrow"><?php esc_html_e('Capabilities', 'olvane-studio'); ?></p>
            <h2 class="section-title" id="services-heading"><?php esc_html_e('Thoughtful guidance from first sketch to final chair', 'olvane-studio'); ?></h2>
            <p class="section-intro">
                <?php esc_html_e('We take on a small number of renovations each year so every homeowner gets senior attention and clear milestones.', 'olvane-studio'); ?>
            </p>
        </div>

        <div class="accordion reveal" style="--reveal-delay: 100ms;" data-accordion>
            <?php foreach ($services as $idx => $service) : ?>
                <?php
                $panel_id  = 'service-panel-' . ($idx + 1);
                $button_id = 'service-btn-' . ($idx + 1);
                $is_open   = ($idx === 0);
                ?>
                <div class="accordion-item<?php echo $is_open ? ' is-open' : ''; ?>">
                    <h3 class="accordion-heading">
                        <button
                            type="button"
                            class="accordion-trigger"
                            id="<?php echo esc_attr($button_id); ?>"
                            aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
                            aria-controls="<?php echo esc_attr($panel_id); ?>"
                        >
                            <span class="accordion-num" aria-hidden="true"><?php echo esc_html($service['num']); ?></span>
                            <span class="accordion-title"><?php echo esc_html($service['title']); ?></span>
                            <span class="accordion-icon" aria-hidden="true"></span>
                        </button>
                    </h3>

                    <div
                        class="accordion-panel<?php echo $is_open ? ' is-open' : ''; ?>"
                        id="<?php echo esc_attr($panel_id); ?>"
                        role="region"
                        aria-labelledby="<?php echo esc_attr($button_id); ?>"
                    >
                        <div class="accordion-panel__inner">
                            <div class="accordion-content">
                                <p class="accordion-lead"><?php echo esc_html($service['lead']); ?></p>
                                <p><?php echo esc_html($service['body']); ?></p>
                                <p class="accordion-meta"><?php echo esc_html($service['meta']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. TESTIMONIALS -->
<?php
if (!olvane_page_has_widget($home_post_id, 'olvane_testimonials', 'olvane_testimonials')) {
    echo olvane_render_testimonials(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
?>

<!-- 5. CLOSING CONSULTATION BAND -->
<?php echo olvane_render_cta_band(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- 6. CONTACT -->
<section class="section section--contact" id="contact" aria-labelledby="contact-heading">
    <div class="container contact-layout">
        <div class="contact-copy reveal">
            <p class="eyebrow"><?php esc_html_e('Start an Enquiry', 'olvane-studio'); ?></p>
            <h2 class="section-title" id="contact-heading"><?php esc_html_e('Tell us about your home', 'olvane-studio'); ?></h2>
            <p class="section-intro">
                <?php esc_html_e('Share your location, rough timeline, and the rooms you are hoping to rethink. We reply to every enquiry within two business days.', 'olvane-studio'); ?>
            </p>

            <dl class="contact-details">
                <div>
                    <dt><?php esc_html_e('Studio', 'olvane-studio'); ?></dt>
                    <dd><?php echo esc_html((string) get_theme_mod('olvane_studio_address', '42 Alder Street, Suite 3B, Portland, OR 97209')); ?></dd>
                </div>
                <div>
                    <dt><?php esc_html_e('Email', 'olvane-studio'); ?></dt>
                    <dd>
                        <?php $studio_email = (string) get_theme_mod('olvane_studio_email', 'hello@olvanestudio.com'); ?>
                        <a href="mailto:<?php echo esc_attr($studio_email); ?>"><?php echo esc_html($studio_email); ?></a>
                    </dd>
                </div>
            </dl>
        </div>

        <form
            class="enquiry-form reveal"
            style="--reveal-delay: 100ms;"
            id="enquiry-form"
            action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
            method="post"
            novalidate
        >
            <input type="hidden" name="action" value="olvane_submit_enquiry">
            <?php wp_nonce_field('olvane_submit_enquiry', 'olvane_enquiry_nonce'); ?>

            <!-- Honeypot field — hidden from humans, traps automated bots -->
            <div class="hp-field" aria-hidden="true">
                <label for="olvane-website"><?php esc_html_e('Website (leave blank)', 'olvane-studio'); ?></label>
                <input type="text" id="olvane-website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-status" id="form-status" role="status" aria-live="polite" <?php echo $enquiry_status === '' ? 'hidden' : ''; ?>>
                <?php if ($enquiry_status === 'sent') : ?>
                    <div class="notice notice--success">
                        <?php esc_html_e('Thank you. Your enquiry has been received and saved.', 'olvane-studio'); ?>
                    </div>
                <?php elseif ($enquiry_status === 'invalid' || $enquiry_status === 'error') : ?>
                    <div class="notice notice--error">
                        <?php esc_html_e('Please check your name, email, and message and try again.', 'olvane-studio'); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label class="form-label" for="enquiry-name">
                    <?php esc_html_e('Full Name', 'olvane-studio'); ?>
                    <span class="req" aria-hidden="true">*</span>
                </label>
                <input
                    class="form-input"
                    type="text"
                    id="enquiry-name"
                    name="name"
                    autocomplete="name"
                    placeholder="Maya Patel"
                    required
                    aria-invalid="false"
                    aria-describedby="error-name"
                >
                <p class="field-error" id="error-name" hidden></p>
            </div>

            <div class="form-field">
                <label class="form-label" for="enquiry-email">
                    <?php esc_html_e('Email Address', 'olvane-studio'); ?>
                    <span class="req" aria-hidden="true">*</span>
                </label>
                <input
                    class="form-input"
                    type="email"
                    id="enquiry-email"
                    name="email"
                    autocomplete="email"
                    placeholder="maya@example.com"
                    required
                    aria-invalid="false"
                    aria-describedby="error-email"
                >
                <p class="field-error" id="error-email" hidden></p>
            </div>

            <div class="form-field">
                <label class="form-label" for="enquiry-message">
                    <?php esc_html_e('About Your Renovation', 'olvane-studio'); ?>
                    <span class="req" aria-hidden="true">*</span>
                </label>
                <textarea
                    class="form-input form-textarea"
                    id="enquiry-message"
                    name="message"
                    rows="5"
                    placeholder="<?php esc_attr_e('Tell us which rooms you are renovating, your city, and your ideal start date…', 'olvane-studio'); ?>"
                    required
                    aria-invalid="false"
                    aria-describedby="error-message"
                ></textarea>
                <p class="field-error" id="error-message" hidden></p>
            </div>

            <button type="submit" class="btn btn--primary" id="enquiry-submit">
                <span class="btn__label"><?php esc_html_e('Send Enquiry', 'olvane-studio'); ?></span>
                <span class="btn__arrow" aria-hidden="true">→</span>
            </button>

            <p class="form-note">
                <?php esc_html_e('We respond to every project enquiry within two business days.', 'olvane-studio'); ?>
            </p>
        </form>
    </div>
</section>

<?php
get_footer();
