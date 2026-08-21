<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

class CFB_Widget_Flow_Select extends Widget_Base {
    public function get_name() { return 'cfb_select'; }
    public function get_title() { return 'Flow Select'; }
    public function get_icon() { return 'eicon-select'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Select']);
        $this->add_control('field_id', ['label' => 'Field ID', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. insurance']);
        $this->add_control('placeholder', ['label' => 'Placeholder', 'type' => Controls_Manager::TEXT, 'default' => 'Select...']);
        $this->add_control('required', ['label' => 'Required', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('error_message', ['label' => 'Error message', 'type' => Controls_Manager::TEXT, 'default' => 'This field is required']);
        $this->add_control('error_color', ['label' => 'Error border color', 'type' => Controls_Manager::COLOR]);

        $repeater = new Repeater();
        $repeater->add_control('value', ['label' => 'Value', 'type' => Controls_Manager::TEXT]);
        $repeater->add_control('label', ['label' => 'Label', 'type' => Controls_Manager::TEXT]);
        $this->add_control('options', [
            'label' => 'Options', 'type' => Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(),
            'default' => [['value' => 'option_1', 'label' => 'Option 1'], ['value' => 'option_2', 'label' => 'Option 2']],
            'title_field' => '{{{ label }}}',
        ]);
        $this->end_controls_section();

        $this->start_controls_section('style', ['label' => 'Style', 'tab' => Controls_Manager::TAB_STYLE]);
        $this->add_responsive_control('padding', ['label' => 'Padding', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px'], 'selectors' => ['{{WRAPPER}} .cfb-input' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']]);
        $this->add_control('radius', ['label' => 'Corner radius', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 40]], 'selectors' => ['{{WRAPPER}} .cfb-input' => 'border-radius: {{SIZE}}{{UNIT}};']]);
        $this->add_control('bg_color', ['label' => 'Background', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-input' => 'background-color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Border::get_type(), ['name' => 'border', 'selector' => '{{WRAPPER}} .cfb-input']);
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
        echo '<select id="cfb-' . esc_attr($id) . '" class="cfb-input" name="' . esc_attr($id) . '" data-cfb-field="' . esc_attr($id) . '" ' . (!empty($s['required']) ? 'required' : '') . ' ' . $data_attrs . '>';
        echo '<option value="">' . esc_html($s['placeholder']) . '</option>';
        foreach ((array) $s['options'] as $opt) {
            echo '<option value="' . esc_attr($opt['value']) . '">' . esc_html($opt['label']) . '</option>';
        }
        echo '</select>';
        echo '<div class="cfb-error-message" style="display:none;">' . esc_html($s['error_message'] ?? '') . '</div>';
    }
}
