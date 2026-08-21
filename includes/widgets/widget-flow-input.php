<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

class CFB_Widget_Flow_Input extends Widget_Base {
    public function get_name() { return 'cfb_input'; }
    public function get_title() { return 'Flow Input'; }
    public function get_icon() { return 'eicon-text-field'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Input']);
        $this->add_control('field_id', ['label' => 'Field ID', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. email']);
        $this->add_control('input_type', [
            'label' => 'Type', 'type' => Controls_Manager::SELECT, 'default' => 'text',
            'options' => ['text' => 'Text', 'number' => 'Number', 'email' => 'Email', 'tel' => 'Phone', 'password' => 'Password', 'date' => 'Date'],
        ]);
        $this->add_control('placeholder', ['label' => 'Placeholder', 'type' => Controls_Manager::TEXT]);
        $this->add_control('default_value', ['label' => 'Default value', 'type' => Controls_Manager::TEXT]);
        $this->add_control('required', ['label' => 'Required', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('error_message', ['label' => 'Error message', 'type' => Controls_Manager::TEXT, 'default' => 'This field is required']);
        $this->add_control('error_color', ['label' => 'Error border color', 'type' => Controls_Manager::COLOR]);
        $this->end_controls_section();

        $this->start_controls_section('style', ['label' => 'Style', 'tab' => Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('padding', ['label' => 'Padding', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px'], 'selectors' => ['{{WRAPPER}} .cfb-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']]);
        $this->add_control('radius', ['label' => 'Corner radius', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 40]], 'selectors' => ['{{WRAPPER}} .cfb-input' => 'border-radius: {{SIZE}}{{UNIT}};']]);
        $this->add_control('bg_color', ['label' => 'Background', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-input' => 'background-color: {{VALUE}};']]);
        $this->add_control('text_color', ['label' => 'Text color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-input' => 'color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Border::get_type(), ['name' => 'border', 'selector' => '{{WRAPPER}} .cfb-input']);
        $this->add_control('focus_border_color', ['label' => 'Focus border color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-input:focus' => 'border-color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Typography::get_type(), ['name' => 'typography', 'selector' => '{{WRAPPER}} .cfb-input']);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $id = sanitize_key($s['field_id']);
        if (!$id) { echo '<div style="padding:10px;background:#fee;color:#900">Set a Field ID.</div>'; return; }
        $data_attrs = '';
        if (!empty($s['error_message'])) $data_attrs .= ' data-cfb-error="' . esc_attr($s['error_message']) . '"';
        if (!empty($s['error_color'])) $data_attrs .= ' data-cfb-error-color="' . esc_attr($s['error_color']) . '"';
        printf(
            '<input type="%s" id="cfb-%s" class="cfb-input" name="%s" data-cfb-field="%s" placeholder="%s" value="%s" %s %s>',
            esc_attr($s['input_type']), esc_attr($id), esc_attr($id), esc_attr($id), esc_attr($s['placeholder']), esc_attr($s['default_value']),
            !empty($s['required']) ? 'required' : '', $data_attrs
        );
        echo '<div class="cfb-error-message" style="display:none;">' . esc_html($s['error_message'] ?? '') . '</div>';
    }
}
