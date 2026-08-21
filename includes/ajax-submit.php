<?php
if (!defined('ABSPATH')) exit;

add_action('wp_ajax_cfb_submit', 'cfb_handle_submit');
add_action('wp_ajax_nopriv_cfb_submit', 'cfb_handle_submit');

function cfb_handle_submit() {
    check_ajax_referer('cfb_submit_nonce', 'nonce');

    $state      = isset($_POST['state']) ? json_decode(stripslashes($_POST['state']), true) : [];
    $page_title = isset($_POST['page_title']) ? sanitize_text_field(wp_unslash($_POST['page_title'])) : '';
    $page_url   = isset($_POST['page_url']) ? esc_url_raw(wp_unslash($_POST['page_url'])) : '';
    if (!is_array($state)) $state = [];

    $post_id = wp_insert_post([
        'post_type'   => 'cfb_submission',
        'post_title'  => ($page_title ?: 'Flow') . ' — ' . current_time('Y-m-d H:i:s'),
        'post_status' => 'publish',
    ]);

    if (is_wp_error($post_id)) {
        wp_send_json_error(['message' => 'Could not save submission.']);
    }

    update_post_meta($post_id, 'page_title', $page_title);
    // store page_url for exports/backups but do not expose in emails or admin modal
    update_post_meta($post_id, 'page_url', $page_url);

    foreach ($state as $key => $value) {
        $clean_key = sanitize_key($key);
        $clean_val = is_array($value)
            ? implode(', ', array_map('sanitize_text_field', $value))
            : sanitize_text_field($value);
        update_post_meta($post_id, $clean_key, $clean_val);
    }

    $to = get_option('admin_email');
    // Build HTML email with optional company logo (option: cfb_company_logo)
    $logo = esc_url(get_option('cfb_company_logo', ''));
    $html = '<!doctype html><html><head><meta charset="utf-8"><style>table{border-collapse:collapse}td,th{padding:8px;border:1px solid #ddd;text-align:left}</style></head><body>';
    if ($logo) $html .= '<div style="margin-bottom:18px;"><img src="' . $logo . '" alt="logo" style="max-height:60px;" /></div>';
    $html .= '<h2>New Flow Submission</h2>';
    $html .= '<p><strong>Page:</strong> ' . esc_html($page_title) . '</p>';
    // NOTE: intentionally do NOT include the page preview URL in the email body
    $html .= '<table><thead><tr><th>Field</th><th>Value</th></tr></thead><tbody>';
    foreach ($state as $k => $v) {
        $val = is_array($v) ? implode(', ', $v) : $v;
        $html .= '<tr><td>' . esc_html($k) . '</td><td>' . esc_html($val) . '</td></tr>';
    }
    $html .= '</tbody></table>';
    $html .= '</body></html>';
    $headers = ['Content-Type: text/html; charset=UTF-8'];
    wp_mail($to, 'New Flow Submission — ' . $page_title, $html, $headers);

    wp_send_json_success(['message' => 'Saved', 'id' => $post_id]);
}

add_action('wp_ajax_cfb_get_submission', 'cfb_get_submission');
function cfb_get_submission() {
    check_ajax_referer('cfb_admin_nonce', 'nonce');
    if (!current_user_can('edit_posts')) wp_send_json_error(['message' => 'Unauthorized']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if (!$id) wp_send_json_error(['message' => 'Missing id']);
    $post = get_post($id);
    if (!$post || $post->post_type !== 'cfb_submission') wp_send_json_error(['message' => 'Not found']);
    $meta = get_post_meta($id);
    $out = [];
    foreach ($meta as $k => $v) {
        if (0 === strpos($k, '_')) continue;
        // do not return page_url to the admin AJAX response (keep it in storage only)
        if ($k === 'page_url') continue;
        $out[$k] = is_array($v) ? implode(', ', $v) : $v;
    }
    $data = [
        'id' => $id,
        'title' => get_post_meta($id, 'page_title', true) ?: get_the_title($id),
        'date' => get_the_date('Y-m-d H:i', $id),
        'meta' => $out,
    ];
    wp_send_json_success($data);
}
