<?php
/**
 * AJAX Handlers for Live Project Filtering and Contact Enquiry Submission.
 *
 * Includes a non-JS admin-post.php fallback for the contact form so it works
 * cleanly even if JavaScript fails or is disabled.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Helper to query projects by optional category slug.
 */
function olvane_query_projects(string $category = 'all'): WP_Query {
    $args = [
        'post_type'      => 'project',
        'post_status'    => 'publish',
        'posts_per_page' => 24,
        'orderby'        => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'no_found_rows'  => true,
    ];

    if ($category !== '' && $category !== 'all') {
        $args['tax_query'] = [
            [
                'taxonomy' => 'project_category',
                'field'    => 'slug',
                'terms'    => $category,
            ],
        ];
    }

    return new WP_Query($args);
}

/**
 * AJAX endpoint: Filter projects without reloading the page.
 */
function olvane_handle_filter_projects(): void {
    check_ajax_referer('olvane_filter_projects', 'nonce');

    $category = isset($_GET['category'])
        ? sanitize_title(wp_unslash((string) $_GET['category']))
        : 'all';

    $query = olvane_query_projects($category);
    $html  = '';
    $count = 0;

    if ($query->have_posts()) {
        ob_start();
        $index = 0;
        while ($query->have_posts()) {
            $query->the_post();
            set_query_var('olvane_card_index', $index);
            get_template_part('inc/template-parts/project-card');
            $index++;
        }
        $html  = (string) ob_get_clean();
        $count = $index;
        wp_reset_postdata();
    }

    wp_send_json_success([
        'category' => $category,
        'count'    => $count,
        'html'     => $html,
    ]);
}
add_action('wp_ajax_olvane_filter_projects', 'olvane_handle_filter_projects');
add_action('wp_ajax_nopriv_olvane_filter_projects', 'olvane_handle_filter_projects');

/**
 * Validate, sanitize, and save an enquiry submission.
 *
 * @param array<string, mixed> $raw Raw input array (already unslashed).
 * @return array{ok: bool, errors: array<string, string>, message: string, post_id: int}
 */
function olvane_process_enquiry(array $raw): array {
    // Honeypot check: real users never fill this hidden field.
    $honeypot = isset($raw['website']) ? trim((string) $raw['website']) : '';
    if ($honeypot !== '') {
        return [
            'ok'      => true,
            'errors'  => [],
            'message' => __('Thank you. Your enquiry has been received.', 'olvane-studio'),
            'post_id' => 0,
        ];
    }

    $name    = isset($raw['name']) ? sanitize_text_field((string) $raw['name']) : '';
    $email   = isset($raw['email']) ? sanitize_email((string) $raw['email']) : '';
    $message = isset($raw['message']) ? sanitize_textarea_field((string) $raw['message']) : '';

    $errors = [];

    if (mb_strlen($name) < 2) {
        $errors['name'] = __('Please enter your name (at least 2 characters).', 'olvane-studio');
    }

    if ($email === '' || !is_email($email)) {
        $errors['email'] = __('Please enter a valid email address.', 'olvane-studio');
    }

    if (mb_strlen($message) < 10) {
        $errors['message'] = __('Please share a brief note about your renovation (at least 10 characters).', 'olvane-studio');
    } elseif (mb_strlen($message) > 3000) {
        $errors['message'] = __('Please keep your message under 3,000 characters.', 'olvane-studio');
    }

    if (!empty($errors)) {
        return [
            'ok'      => false,
            'errors'  => $errors,
            'message' => __('Please review the highlighted fields and try again.', 'olvane-studio'),
            'post_id' => 0,
        ];
    }

    $post_id = wp_insert_post([
        'post_type'   => 'enquiry',
        'post_status' => 'private',
        'post_title'  => sprintf('%s (%s)', $name, wp_date('M j, Y')),
    ], true);

    if (is_wp_error($post_id)) {
        return [
            'ok'      => false,
            'errors'  => [],
            'message' => __('Unable to save your enquiry right now. Please try again.', 'olvane-studio'),
            'post_id' => 0,
        ];
    }

    update_post_meta($post_id, '_olvane_name', $name);
    update_post_meta($post_id, '_olvane_email', $email);
    update_post_meta($post_id, '_olvane_message', $message);
    update_post_meta($post_id, '_olvane_submitted_at', current_time('mysql'));

    return [
        'ok'      => true,
        'errors'  => [],
        'message' => sprintf(
            /* translators: %s: sender first name */
            __('Thank you, %s. We have received your enquiry and will respond within two business days.', 'olvane-studio'),
            $name
        ),
        'post_id' => (int) $post_id,
    ];
}

/**
 * AJAX endpoint: Handle contact form submission.
 */
function olvane_handle_submit_enquiry_ajax(): void {
    check_ajax_referer('olvane_submit_enquiry', 'nonce');

    $raw    = wp_unslash($_POST);
    $result = olvane_process_enquiry($raw);

    if (!$result['ok']) {
        $status = !empty($result['errors']) ? 422 : 500;
        wp_send_json_error([
            'message' => $result['message'],
            'errors'  => $result['errors'],
        ], $status);
    }

    wp_send_json_success([
        'message' => $result['message'],
        'id'      => $result['post_id'],
    ]);
}
add_action('wp_ajax_olvane_submit_enquiry', 'olvane_handle_submit_enquiry_ajax');
add_action('wp_ajax_nopriv_olvane_submit_enquiry', 'olvane_handle_submit_enquiry_ajax');

/**
 * Standard POST fallback (when JS is disabled).
 */
function olvane_handle_submit_enquiry_post(): void {
    if (
        !isset($_POST['olvane_enquiry_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['olvane_enquiry_nonce'])), 'olvane_submit_enquiry')
    ) {
        wp_safe_redirect(add_query_arg('enquiry', 'error', home_url('/#contact')));
        exit;
    }

    $result = olvane_process_enquiry(wp_unslash($_POST));
    $flag   = $result['ok'] ? 'sent' : 'invalid';

    wp_safe_redirect(add_query_arg('enquiry', $flag, home_url('/#contact')));
    exit;
}
add_action('admin_post_olvane_submit_enquiry', 'olvane_handle_submit_enquiry_post');
add_action('admin_post_nopriv_olvane_submit_enquiry', 'olvane_handle_submit_enquiry_post');
