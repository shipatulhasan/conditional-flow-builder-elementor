<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

class CFB_Widget_Flow_Checkbox extends Widget_Base {
    public function get_name() { return 'cfb_checkbox'; }
    public function get_title() { return 'Flow Checkbox'; }
    public function get_icon() { return 'eicon-checkbox'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Checkbox']);
        $this->add_control('field_id', ['label' => 'Field ID (group name)', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. special_options', 'description' => 'Use the same Field ID on multiple checkboxes to collect them as one list.']);
        $this->add_control('value', ['label' => 'Value', 'type' => Controls_Manager::TEXT, 'default' => 'yes']);
        $this->add_control('label_text', ['label' => 'Label text', 'type' => Controls_Manager::TEXT, 'default' => 'Checkbox label']);
        $this->add_control('checked_default', ['label' => 'Checked by default', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('required', ['label' => 'Required', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('error_message', ['label' => 'Error message', 'type' => Controls_Manager::TEXT, 'default' => 'This field is required']);
        $this->add_control('error_color', ['label' => 'Error border color', 'type' => Controls_Manager::COLOR]);
        $this->end_controls_section();

        $this->start_controls_section('style', ['label' => 'Style', 'tab' => Controls_Manager::TAB_STYLE]);
        $this->add_control('box_size', ['label' => 'Box size', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 12, 'max' => 40]], 'default' => ['size' => 20, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-checkbox input' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']]);
        $this->add_control('accent_color', ['label' => 'Check color', 'type' => Controls_Manager::COLOR, 'default' => '#e30613', 'selectors' => ['{{WRAPPER}} .cfb-checkbox input' => 'accent-color: {{VALUE}};']]);
        $this->add_control('gap', ['label' => 'Gap', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 30]], 'default' => ['size' => 8, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-checkbox' => 'gap: {{SIZE}}{{UNIT}};']]);
        $this->add_control('label_color', ['label' => 'Label color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-checkbox-label' => 'color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Typography::get_type(), ['name' => 'label_typography', 'selector' => '{{WRAPPER}} .cfb-checkbox-label']);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $id = sanitize_key($s['field_id']);
        if (!$id) { echo '<div style="padding:10px;background:#fee;color:#900">Set a Field ID.</div>'; return; }
        $uniq = uniqid();
        $input_id = 'cfb-' . $id . '-' . $uniq;
        $data_attrs = '';
        if (!empty($s['error_message'])) $data_attrs .= ' data-cfb-error="' . esc_attr($s['error_message']) . '"';
        if (!empty($s['error_color'])) $data_attrs .= ' data-cfb-error-color="' . esc_attr($s['error_color']) . '"';
        printf(
            '<label class="cfb-checkbox" for="%s"><input id="%s" type="checkbox" name="%s[]" data-cfb-field="%s" data-cfb-group="checkbox" value="%s" %s %s %s><span class="cfb-checkbox-label">%s</span></label>',
            esc_attr($input_id), esc_attr($input_id), esc_attr($id), esc_attr($id), esc_attr($s['value']),
            !empty($s['checked_default']) ? 'checked' : '', !empty($s['required']) ? 'required' : '', $data_attrs, esc_html($s['label_text'])
        );
        echo '<div class="cfb-error-message" style="display:none;">' . esc_html($s['error_message'] ?? '') . '</div>';
    }
}
