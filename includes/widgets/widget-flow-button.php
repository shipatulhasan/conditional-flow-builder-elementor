<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;

class CFB_Widget_Flow_Button extends Widget_Base {

    public function get_name() { return 'cfb_flow_button'; }
    public function get_title() { return 'Flow Button'; }
    public function get_icon() { return 'eicon-button'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Button']);
        $this->add_control('text', ['label' => 'Text', 'type' => Controls_Manager::TEXT, 'default' => 'Next']);

        $this->add_control('action', [
            'label'   => 'Action',
            'type'    => Controls_Manager::SELECT,
            'default' => 'next',
            'options' => [
                'next'     => 'Next (go to a screen)',
                'previous' => 'Previous',
                'submit'   => 'Submit flow',
                'restart'  => 'Restart flow',
            ],
        ]);

        $this->add_control('target_screen', [
            'label' => 'Target Screen ID', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. screen_3',
            'description' => 'Must match a Flow Screen Marker\'s Screen ID elsewhere on this page.',
            'condition' => ['action' => 'next'],
        ]);

        $this->add_control('redirect_screen', [
            'label' => 'Show this Screen ID after successful submit', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. screen_thankyou',
            'description' => 'Design your own thank-you screen with a Flow Screen Marker like any other, then point this here. Leave empty to use the plain default message.',
            'condition' => ['action' => 'submit'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('icon_section', ['label' => 'Icon']);
        $this->add_control('show_icon', ['label' => 'Show icon', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('icon', ['label' => 'Icon', 'type' => Controls_Manager::ICONS, 'default' => ['value' => 'fas fa-arrow-right', 'library' => 'fa-solid'], 'condition' => ['show_icon' => 'yes']]);
        $this->add_control('icon_position', ['label' => 'Position', 'type' => Controls_Manager::SELECT, 'default' => 'after', 'options' => ['before' => 'Before text', 'after' => 'After text'], 'condition' => ['show_icon' => 'yes']]);
        $this->add_control('icon_gap', ['label' => 'Icon gap', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 30]], 'default' => ['size' => 8, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-btn' => 'gap: {{SIZE}}{{UNIT}};'], 'condition' => ['show_icon' => 'yes']]);
        $this->end_controls_section();

        // Button layout controls
        $this->start_controls_section('layout', ['label' => 'Layout', 'tab' => Controls_Manager::TAB_CONTENT]);
        $this->add_control('full_width', ['label' => 'Full width', 'type' => Controls_Manager::SWITCHER, 'default' => '']);
        $this->add_control('text_align', ['label' => 'Text align', 'type' => Controls_Manager::SELECT, 'options' => ['left' => 'Left', 'center' => 'Center', 'right' => 'Right'], 'default' => 'center']);
        $this->end_controls_section();

        /* ---------------- STYLE ---------------- */
        $this->start_controls_section('style', ['label' => 'Style', 'tab' => Controls_Manager::TAB_STYLE]);

        $this->add_group_control(Group_Control_Typography::get_type(), ['name' => 'typography', 'selector' => '{{WRAPPER}} .cfb-btn']);
        $this->add_responsive_control('padding', ['label' => 'Padding', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px', 'em'], 'default' => ['top' => 11, 'right' => 26, 'bottom' => 11, 'left' => 26, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']]);
        $this->add_control('radius', ['label' => 'Corner radius', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 60]], 'default' => ['size' => 4, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-btn' => 'border-radius: {{SIZE}}{{UNIT}};']]);

        $this->start_controls_tabs('btn_tabs');

        $this->start_controls_tab('btn_tab_normal', ['label' => 'Normal']);
        $this->add_control('bg_color', ['label' => 'Background', 'type' => Controls_Manager::COLOR, 'default' => '#e30613', 'selectors' => ['{{WRAPPER}} .cfb-btn' => 'background-color: {{VALUE}}']]);
        $this->add_control('text_color', ['label' => 'Text color', 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => ['{{WRAPPER}} .cfb-btn' => 'color: {{VALUE}}']]);
        $this->add_group_control(Group_Control_Border::get_type(), ['name' => 'border', 'selector' => '{{WRAPPER}} .cfb-btn']);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), ['name' => 'shadow', 'selector' => '{{WRAPPER}} .cfb-btn']);
        $this->end_controls_tab();

        $this->start_controls_tab('btn_tab_hover', ['label' => 'Hover']);
        $this->add_control('bg_color_hover', ['label' => 'Background', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-btn:hover' => 'background-color: {{VALUE}}']]);
        $this->add_control('text_color_hover', ['label' => 'Text color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-btn:hover' => 'color: {{VALUE}}']]);
        $this->add_control('border_color_hover', ['label' => 'Border color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-btn:hover' => 'border-color: {{VALUE}}']]);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // Icon style controls
        $this->start_controls_section('icon_style', ['label' => 'Icon Style', 'tab' => Controls_Manager::TAB_STYLE]);
        $this->add_control('icon_color', ['label' => 'Icon color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-btn svg' => 'color: {{VALUE}}', '{{WRAPPER}} .cfb-btn i' => 'color: {{VALUE}}', '{{WRAPPER}} .cfb-btn .elementor-icon' => 'color: {{VALUE}}']]);
        $this->add_responsive_control('icon_size', ['label' => 'Icon size', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 8, 'max' => 120]], 'default' => ['size' => 16, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-btn svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};', '{{WRAPPER}} .cfb-btn i' => 'font-size: {{SIZE}}{{UNIT}};', '{{WRAPPER}} .cfb-btn .elementor-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $target = !empty($s['target_screen']) ? sanitize_title($s['target_screen']) : '';
        $redirect = !empty($s['redirect_screen']) ? sanitize_title($s['redirect_screen']) : '';

        $icon_html = '';
        if (!empty($s['show_icon']) && !empty($s['icon']['value'])) {
            ob_start();
            Icons_Manager::render_icon($s['icon'], ['aria-hidden' => 'true']);
            $icon_html = ob_get_clean();
        }

        $classes = 'cfb-btn cfb-btn-' . esc_attr($s['action']);
        $style = '';
        // full width
        if (!empty($s['full_width'])) $style .= 'width:100%;';
        // text align mapped to flex justification
        $justify = 'center';
        if (!empty($s['text_align'])) {
            if ($s['text_align'] === 'left') $justify = 'flex-start';
            if ($s['text_align'] === 'right') $justify = 'flex-end';
        }
        $style .= 'justify-content:' . $justify . ';';

        echo '<button type="button" class="' . esc_attr($classes) . '" style="' . esc_attr($style) . '" data-cfb-action="' . esc_attr($s['action']) . '" data-cfb-target="' . esc_attr($target) . '" data-cfb-redirect="' . esc_attr($redirect) . '">';
        if ($icon_html && $s['icon_position'] === 'before') echo '<span class="cfb-btn__icon">' . $icon_html . '</span>';
        echo '<span class="cfb-btn__text">' . esc_html($s['text']) . '</span>';
        if ($icon_html && $s['icon_position'] !== 'before') echo '<span class="cfb-btn__icon">' . $icon_html . '</span>';
        echo '</button>';
    }
}
