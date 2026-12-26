<?php
/**
 * Projects Custom Post Type, Category Taxonomy, and Native Meta Box.
 *
 * Uses WordPress-native registration and post meta (no plugin required).
 * Stores city, year, and optional scope for each project card.
 *
 * @package OlvaneStudio
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register the 'project' CPT and 'project_category' taxonomy.
 */
function olvane_register_projects_cpt(): void {
    register_post_type('project', [
        'labels' => [
            'name'          => __('Projects', 'olvane-studio'),
            'singular_name' => __('Project', 'olvane-studio'),
            'add_new_item'  => __('Add New Project', 'olvane-studio'),
            'edit_item'     => __('Edit Project', 'olvane-studio'),
            'new_item'      => __('New Project', 'olvane-studio'),
            'view_item'     => __('View Project', 'olvane-studio'),
            'search_items'  => __('Search Projects', 'olvane-studio'),
            'not_found'     => __('No projects found.', 'olvane-studio'),
        ],
        'public'        => true,
        'has_archive'   => false,
        'menu_icon'     => 'dashicons-building',
        'menu_position' => 20,
        'supports'      => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
        'show_in_rest'  => true,
        'rewrite'       => ['slug' => 'projects', 'with_front' => false],
    ]);

    register_taxonomy('project_category', ['project'], [
        'labels' => [
            'name'          => __('Project Categories', 'olvane-studio'),
            'singular_name' => __('Project Category', 'olvane-studio'),
            'search_items'  => __('Search Categories', 'olvane-studio'),
            'all_items'     => __('All Categories', 'olvane-studio'),
            'edit_item'     => __('Edit Category', 'olvane-studio'),
            'add_new_item'  => __('Add New Category', 'olvane-studio'),
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'project-category'],
    ]);
}
add_action('init', 'olvane_register_projects_cpt');

/**
 * Add native meta box for City, Year, and Area/Scope.
 */
function olvane_add_project_meta_box(): void {
    add_meta_box(
        'olvane_project_details',
        __('Project Details (Olvane Studio)', 'olvane-studio'),
        'olvane_render_project_meta_box',
        'project',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'olvane_add_project_meta_box');

/**
 * Render the project details meta box.
 */
function olvane_render_project_meta_box(WP_Post $post): void {
    wp_nonce_field('olvane_save_project_meta', 'olvane_project_meta_nonce');

    $city  = (string) get_post_meta($post->ID, '_olvane_city', true);
    $year  = (string) get_post_meta($post->ID, '_olvane_year', true);
    $scope = (string) get_post_meta($post->ID, '_olvane_scope', true);
    ?>
    <table class="form-table" role="presentation">
        <tr>
            <th scope="row">
                <label for="olvane_city"><?php esc_html_e('City', 'olvane-studio'); ?></label>
            </th>
            <td>
                <input
                    type="text"
                    id="olvane_city"
                    name="olvane_city"
                    value="<?php echo esc_attr($city); ?>"
                    class="regular-text"
                    placeholder="e.g. Portland"
                >
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="olvane_year"><?php esc_html_e('Completion Year', 'olvane-studio'); ?></label>
            </th>
            <td>
                <input
                    type="number"
                    id="olvane_year"
                    name="olvane_year"
                    value="<?php echo esc_attr($year); ?>"
                    class="small-text"
                    min="1990"
                    max="2099"
                    placeholder="2026"
                >
            </td>
        </tr>
        <tr>
            <th scope="row">
                <label for="olvane_scope"><?php esc_html_e('Scope / Area (Optional)', 'olvane-studio'); ?></label>
            </th>
            <td>
                <input
                    type="text"
                    id="olvane_scope"
                    name="olvane_scope"
                    value="<?php echo esc_attr($scope); ?>"
                    class="regular-text"
                    placeholder="e.g. 2,400 sq ft full gut renovation"
                >
            </td>
        </tr>
    </table>
    <p class="description">
        <?php esc_html_e('Tip: Upload the project photo in the "Featured image" panel on the right sidebar. Assign a Project Category to enable live filtering.', 'olvane-studio'); ?>
    </p>
    <?php
}

/**
 * Validate and persist project meta safely.
 */
function olvane_save_project_meta(int $post_id): void {
    if (!isset($_POST['olvane_project_meta_nonce'])) {
        return;
    }

    $nonce = sanitize_text_field(wp_unslash($_POST['olvane_project_meta_nonce']));
    if (!wp_verify_nonce($nonce, 'olvane_save_project_meta')) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['olvane_city'])) {
        update_post_meta($post_id, '_olvane_city', sanitize_text_field(wp_unslash($_POST['olvane_city'])));
    }

    if (isset($_POST['olvane_year'])) {
        $raw_year = absint(wp_unslash($_POST['olvane_year']));
        $year     = ($raw_year >= 1990 && $raw_year <= 2099) ? (string) $raw_year : '';
        update_post_meta($post_id, '_olvane_year', $year);
    }

    if (isset($_POST['olvane_scope'])) {
        update_post_meta($post_id, '_olvane_scope', sanitize_text_field(wp_unslash($_POST['olvane_scope'])));
    }
}
add_action('save_post_project', 'olvane_save_project_meta');

/**
 * Add City and Year columns in wp-admin Projects list.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function olvane_project_admin_columns(array $columns): array {
    $new_columns = [];
    foreach ($columns as $key => $label) {
        $new_columns[$key] = $label;
        if ($key === 'taxonomy-project_category') {
            $new_columns['olvane_city'] = __('City', 'olvane-studio');
            $new_columns['olvane_year'] = __('Year', 'olvane-studio');
        }
    }
    return $new_columns;
}
add_filter('manage_project_posts_columns', 'olvane_project_admin_columns');

/**
 * Render custom City / Year column values.
 */
function olvane_render_project_admin_columns(string $column, int $post_id): void {
    if ($column === 'olvane_city') {
        $city = (string) get_post_meta($post_id, '_olvane_city', true);
        echo $city !== '' ? esc_html($city) : '—';
    } elseif ($column === 'olvane_year') {
        $year = (string) get_post_meta($post_id, '_olvane_year', true);
        echo $year !== '' ? esc_html($year) : '—';
    }
}
add_action('manage_project_posts_custom_column', 'olvane_render_project_admin_columns', 10, 2);
