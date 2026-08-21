<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

class CFB_Widget_Screen_Marker extends Widget_Base {
    public function get_name() { return 'cfb_screen_marker'; }
    public function get_title() { return 'Flow Screen Marker'; }
    public function get_icon() { return 'eicon-flow'; }
    public function get_categories() { return ['conditional-flow']; }
    public function get_keywords() { return ['screen', 'flow', 'marker', 'step']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Screen']);
        $this->add_control('note', ['type' => Controls_Manager::RAW_HTML, 'raw' => 'Place this as the FIRST widget inside the Container you want treated as one screen. Invisible on the live page.']);
        $this->add_control('screen_id', ['label' => 'Screen ID', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. screen_1', 'description' => 'Unique on this page.']);
        $this->add_control('is_start', ['label' => 'Start screen', 'type' => Controls_Manager::SWITCHER, 'description' => 'Exactly one marker on the page should have this on.']);
        $this->end_controls_section();

        $this->start_controls_section('overlay_section', ['label' => 'When completed']);
        $this->add_control('show_overlay', [
            'label' => 'Show "completed" overlay', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes',
            'description' => 'Dims this screen with a checkmark + change button once the user moves past it. Turn off for a final/thank-you screen that shouldn\'t be reopened.',
        ]);
        $this->add_control('check_icon', ['label' => 'Checkmark icon', 'type' => Controls_Manager::ICONS, 'default' => ['value' => 'fas fa-check', 'library' => 'fa-solid'], 'condition' => ['show_overlay' => 'yes']]);
        $this->add_control('change_text', ['label' => '"Change" button text', 'type' => Controls_Manager::TEXT, 'default' => 'Change selection', 'condition' => ['show_overlay' => 'yes']]);
        $this->add_control('change_icon', ['label' => '"Change" button icon (optional)', 'type' => Controls_Manager::ICONS, 'condition' => ['show_overlay' => 'yes']]);
        $this->end_controls_section();

        $this->start_controls_section('overlay_style', ['label' => 'Overlay Style', 'tab' => Controls_Manager::TAB_STYLE, 'condition' => ['show_overlay' => 'yes']]);
        $this->add_control('overlay_bg', ['label' => 'Overlay background', 'type' => Controls_Manager::COLOR, 'default' => 'rgba(255,255,255,0.45)']);
        $this->add_control('check_bg', ['label' => 'Checkmark background', 'type' => Controls_Manager::COLOR, 'default' => '#1a9e5c']);
        $this->add_control('check_color', ['label' => 'Checkmark icon color', 'type' => Controls_Manager::COLOR, 'default' => '#ffffff']);
        $this->add_control('check_size', ['label' => 'Checkmark size', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 20, 'max' => 100]], 'default' => ['size' => 44, 'unit' => 'px']]);
        $this->add_control('change_bg', ['label' => 'Change button background', 'type' => Controls_Manager::COLOR, 'default' => '#ffffff']);
        $this->add_control('change_color', ['label' => 'Change button text/icon color', 'type' => Controls_Manager::COLOR, 'default' => '#333333']);
        $this->add_control('change_border', ['label' => 'Change button border color', 'type' => Controls_Manager::COLOR, 'default' => '#cccccc']);
        $this->add_control('change_icon_size', ['label' => 'Change icon size', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 8, 'max' => 80]], 'default' => ['size' => 14, 'unit' => 'px']]);
        $this->add_control('overlay_radius', ['label' => 'Overlay border radius', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 80]], 'default' => ['size' => 8, 'unit' => 'px']]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $id = sanitize_title($s['screen_id']);
        if (!$id) {
            echo '<div style="padding:8px;background:#fee;color:#900;font-size:12px">Flow Screen Marker: set a Screen ID.</div>';
            return;
        }

        printf('<span class="cfb-screen-marker" data-screen-id="%s" data-start="%s"></span>', esc_attr($id), !empty($s['is_start']) ? '1' : '0');

        $check_html = '';
        if (!empty($s['check_icon']['value'])) { ob_start(); Icons_Manager::render_icon($s['check_icon'], ['aria-hidden' => 'true']); $check_html = ob_get_clean(); }
        $change_icon_html = '';
        if (!empty($s['change_icon']['value'])) { ob_start(); Icons_Manager::render_icon($s['change_icon'], ['aria-hidden' => 'true']); $change_icon_html = ob_get_clean(); }

        printf(
            '<template class="cfb-overlay-config" data-show="%s" data-overlay-bg="%s" data-check-bg="%s" data-check-color="%s" data-check-size="%s" data-change-text="%s" data-change-bg="%s" data-change-color="%s" data-change-border="%s" data-change-icon-size="%s" data-overlay-radius="%s"><span class="cfb-tpl-check">%s</span><span class="cfb-tpl-change-icon">%s</span></template>',
            !empty($s['show_overlay']) ? '1' : '0',
            esc_attr($s['overlay_bg']), esc_attr($s['check_bg']), esc_attr($s['check_color']), esc_attr($s['check_size']['size'] ?? '44'),
            esc_attr($s['change_text']), esc_attr($s['change_bg']), esc_attr($s['change_color']), esc_attr($s['change_border']),
            esc_attr($s['change_icon_size']['size'] ?? '14'),
            esc_attr($s['overlay_radius']['size'] ?? '8'),
            $check_html, $change_icon_html
        );
    }
}
