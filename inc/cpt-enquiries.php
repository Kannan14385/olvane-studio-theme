<?php
/**
 * Private Enquiries Custom Post Type for Contact Form Submissions.
 *
 * Keeps enquiries inside wp-admin without public URLs or third-party plugins.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register private 'enquiry' CPT visible only in wp-admin.
 */
function olvane_register_enquiries_cpt(): void {
    register_post_type('enquiry', [
        'labels' => [
            'name'          => __('Enquiries', 'olvane-studio'),
            'singular_name' => __('Enquiry', 'olvane-studio'),
            'edit_item'     => __('View Enquiry', 'olvane-studio'),
            'search_items'  => __('Search Enquiries', 'olvane-studio'),
            'not_found'     => __('No enquiries received yet.', 'olvane-studio'),
        ],
        'public'              => false,
        'publicly_queryable'  => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'exclude_from_search' => true,
        'menu_icon'           => 'dashicons-email-alt',
        'menu_position'       => 22,
        'supports'            => ['title'],
        'capability_type'     => 'post',
        'capabilities'        => [
            'create_posts' => 'do_not_allow',
        ],
        'map_meta_cap'        => true,
    ]);
}
add_action('init', 'olvane_register_enquiries_cpt');

/**
 * Read-only meta box displaying the full enquiry details in wp-admin.
 */
function olvane_add_enquiry_meta_box(): void {
    add_meta_box(
        'olvane_enquiry_details',
        __('Enquiry Submission', 'olvane-studio'),
        'olvane_render_enquiry_meta_box',
        'enquiry',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'olvane_add_enquiry_meta_box');

/**
 * Render enquiry details cleanly.
 */
function olvane_render_enquiry_meta_box(WP_Post $post): void {
    $name    = (string) get_post_meta($post->ID, '_olvane_name', true);
    $email   = (string) get_post_meta($post->ID, '_olvane_email', true);
    $message = (string) get_post_meta($post->ID, '_olvane_message', true);
    $ip_hash = (string) get_post_meta($post->ID, '_olvane_submitted_at', true);
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row"><?php esc_html_e('Name', 'olvane-studio'); ?></th>
            <td><strong><?php echo esc_html($name); ?></strong></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Email', 'olvane-studio'); ?></th>
            <td>
                <?php if ($email !== '') : ?>
                    <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                <?php else : ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Received', 'olvane-studio'); ?></th>
            <td><?php echo esc_html($ip_hash !== '' ? $ip_hash : get_the_date('M j, Y \a\t g:i a', $post)); ?></td>
        </tr>
        <tr>
            <th scope="row"><?php esc_html_e('Message', 'olvane-studio'); ?></th>
            <td style="white-space: pre-wrap; max-width: 68ch;"><?php echo esc_html($message); ?></td>
        </tr>
    </table>
    <?php
}

/**
 * Configure clean wp-admin list columns for Enquiries.
 *
 * @param array<string, string> $columns Default columns.
 * @return array<string, string>
 */
function olvane_enquiry_admin_columns(array $columns): array {
    return [
        'cb'              => $columns['cb'] ?? '',
        'title'           => __('Sender', 'olvane-studio'),
        'olvane_email'    => __('Email', 'olvane-studio'),
        'olvane_message'  => __('Message Preview', 'olvane-studio'),
        'date'            => __('Received', 'olvane-studio'),
    ];
}
add_filter('manage_enquiry_posts_columns', 'olvane_enquiry_admin_columns');

/**
 * Render custom Enquiries list column values.
 */
function olvane_render_enquiry_admin_columns(string $column, int $post_id): void {
    if ($column === 'olvane_email') {
        $email = (string) get_post_meta($post_id, '_olvane_email', true);
        echo $email !== '' ? sprintf('<a href="mailto:%s">%s</a>', esc_attr($email), esc_html($email)) : '—';
    } elseif ($column === 'olvane_message') {
        $message = (string) get_post_meta($post_id, '_olvane_message', true);
        echo esc_html(wp_trim_words($message, 16, '…'));
    }
}
add_action('manage_enquiry_posts_custom_column', 'olvane_render_enquiry_admin_columns', 10, 2);
