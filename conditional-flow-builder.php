<?php
/**
 * Plugin Name: Conditional Flow Builder
 * Description: Build multi-step conditional wizards directly on one Elementor page. Any Container becomes a "screen" via a Flow Screen Marker; fields link to each other by Screen ID. No shortcodes, no separate screen posts.
 * Version: 2.0.0
 * Author: Shakib
 * Requires Plugins: elementor
 */

if (!defined('ABSPATH')) exit;

define('CFB_PATH', plugin_dir_path(__FILE__));
define('CFB_URL', plugin_dir_url(__FILE__));
define('CFB_VERSION', '2.0.0');

add_action('admin_init', function () {
    if (!did_action('elementor/loaded')) {
        add_action('admin_notices', function () {
            echo '<div class="notice notice-error"><p><strong>Conditional Flow Builder</strong> requires Elementor to be installed and active.</p></div>';
        });
    }
});

/* ---------------------------------------------------------------------
 * Submissions post type (the only CPT left — everything else lives
 * directly in the Elementor page now)
 * ------------------------------------------------------------------- */
add_action('init', function () {
    register_post_type('cfb_submission', [
        'label'        => 'FlowVault',
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-flag',
        'supports'     => ['title'],
        'capabilities' => ['create_posts' => 'do_not_allow'],
        'map_meta_cap' => true,
    ]);
});
/* Admin list table columns: Flow Name, Data preview, Date, View */
add_filter('manage_cfb_submission_posts_columns', function ($cols) {
    $new = [];
    $new['cb'] = $cols['cb'] ?? '<input type="checkbox" />';
    $new['flow_name'] = 'Flow Name';
    $new['data_preview'] = 'Data';
    $new['date'] = 'Date';
    $new['view'] = 'View';
    return $new;
});

add_action('manage_cfb_submission_posts_custom_column', function ($col, $post_id) {
    if ($col === 'flow_name') {
        $title = get_post_meta($post_id, 'page_title', true) ?: get_the_title($post_id);
        echo '<div class="cfb-flow-name">' . esc_html($title) . '</div>';
    }
    if ($col === 'data_preview') {
        $meta = get_post_meta($post_id);
        // show first few meta keys/values as a compact preview
        $out = [];
        $count = 0;
        foreach ($meta as $k => $v) {
            if (0 === strpos($k, '_')) continue;
            if (in_array($k, ['page_title', 'page_url'])) continue;
            if ($count++ >= 4) break;
            $val = is_array($v) ? implode(', ', $v) : $v;
            $out[] = esc_html($k . ': ' . wp_trim_words($val, 8, '...'));
        }
        echo $out ? implode('<br/>', $out) : '—';
    }
    if ($col === 'date') echo esc_html(get_the_date('Y-m-d H:i', $post_id));
    if ($col === 'view') {
        // the row actions link (JS will handle click)
        echo '<a href="#" class="cfb-view-link" data-id="' . esc_attr($post_id) . '">View</a>';
    }
}, 10, 2);

/* Add a row action as well so it shows in the hover actions */
add_filter('post_row_actions', function ($actions, $post) {
    if ($post->post_type === 'cfb_submission') {
        $actions['cfb_view'] = '<a href="#" class="cfb-view-link" data-id="' . esc_attr($post->ID) . '">View</a>';
    }
    return $actions;
}, 10, 2);

/* Enqueue admin assets only on the submissions list screen */
add_action('admin_enqueue_scripts', function ($hook) {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen) return;
    if ($screen->id !== 'edit-cfb_submission') return;
    wp_enqueue_style('cfb-admin', CFB_URL . 'assets/admin.css', [], CFB_VERSION);
    wp_enqueue_script('cfb-admin', CFB_URL . 'assets/admin.js', [], CFB_VERSION, true);
    wp_localize_script('cfb-admin', 'CFB_ADMIN', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('cfb_admin_nonce'),
    ]);
});

/* Bulk export CSV: add bulk action and handler */
add_filter('bulk_actions-edit-cfb_submission', function ($bulk_actions) {
    $bulk_actions['cfb_export_csv'] = 'Export CSV';
    return $bulk_actions;
});

add_action('admin_footer-edit.php', function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || $screen->id !== 'edit-cfb_submission') return;
    // simple JS to intercept bulk action and post to admin-post with our action
    ?>
    <script>
    (function(){
        var form = document.getElementById('posts-filter');
        if (!form) return;
        var bulk = document.querySelector('select[name="action"]');
        var bulk2 = document.querySelector('select[name="action2"]');
        function attach(sel){ if(!sel) return; sel.addEventListener('change', function(){ if(this.value==='cfb_export_csv'){ form.action = '<?php echo admin_url('admin-post.php'); ?>?action=cfb_export_csv&nonce=<?php echo wp_create_nonce('cfb_export_csv_nonce'); ?>'; } }); }
        attach(bulk); attach(bulk2);
    })();
    </script>
    <?php
});

add_action('admin_post_cfb_export_csv', function () {
    if (!current_user_can('edit_posts')) wp_die('Unauthorized');
    check_admin_referer('cfb_export_csv_nonce', 'nonce');
    $ids = isset($_REQUEST['post']) ? (array) $_REQUEST['post'] : [];
    if (empty($ids)) wp_die('No submissions selected');
    $rows = [];
    // collect headers (unique set of meta keys)
    $keys = [];
    foreach ($ids as $id) {
        $meta = get_post_meta($id);
        foreach ($meta as $k => $v) {
            if (0 === strpos($k, '_')) continue;
            // exclude page_url from CSV export
            if ($k === 'page_url') continue;
            $keys[$k] = true;
        }
    }
    $keys = array_keys($keys);
    // prepare CSV
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="cfb-submissions-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    // header row
    $header = array_merge(['ID','Title','Date'], $keys);
    fputcsv($out, $header);
    foreach ($ids as $id) {
        $post = get_post($id);
        $row = [$id, get_post_meta($id,'page_title',true) ?: $post->post_title, get_the_date('Y-m-d H:i',$id)];
        $meta = get_post_meta($id);
        foreach ($keys as $k) {
            $v = isset($meta[$k]) ? (is_array($meta[$k]) ? implode(', ', $meta[$k]) : $meta[$k]) : '';
            $row[] = $v;
        }
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
});

require_once CFB_PATH . 'includes/ajax-submit.php';
require_once CFB_PATH . 'includes/widgets.php';

/* ---------------------------------------------------------------------
 * Frontend assets — loaded on every page. The JS no-ops unless it finds
 * at least one .cfb-screen-marker, so this is safe/cheap everywhere.
 * ------------------------------------------------------------------- */
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('cfb-frontend', CFB_URL . 'assets/frontend.css', [], CFB_VERSION);
    wp_enqueue_script('cfb-frontend', CFB_URL . 'assets/frontend.js', [], CFB_VERSION, true);
    wp_localize_script('cfb-frontend', 'CFB_DATA', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('cfb_submit_nonce'),
    ]);
});

/* Settings page to configure company logo for email template */
add_action('admin_menu', function () {
    add_options_page('FlowVault Settings', 'FlowVault', 'manage_options', 'cfb-settings', function () {
        ?>
        <div class="wrap">
            <h1>FlowVault Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('cfb_settings'); do_settings_sections('cfb-settings'); submit_button(); ?>
            </form>
        </div>
        <?php
    });
});

add_action('admin_init', function () {
    register_setting('cfb_settings', 'cfb_company_logo', ['type' => 'string', 'sanitize_callback' => 'esc_url_raw']);
    add_settings_section('cfb_main', 'Main settings', function () { echo '<p>Configure FlowVault settings.</p>'; }, 'cfb-settings');
    add_settings_field('cfb_company_logo', 'Company logo URL (used in emails)', function () {
        $v = esc_url(get_option('cfb_company_logo', ''));
        printf('<input type="text" name="cfb_company_logo" value="%s" style="width:60%%" placeholder="https://example.com/logo.png"/>', esc_attr($v));
    }, 'cfb-settings', 'cfb_main');
});
