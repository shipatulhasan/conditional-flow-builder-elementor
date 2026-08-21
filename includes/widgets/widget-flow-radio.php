<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

class CFB_Widget_Flow_Radio extends Widget_Base {
    public function get_name() { return 'cfb_radio'; }
    public function get_title() { return 'Flow Radio'; }
    public function get_icon() { return 'eicon-radio'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Radio']);
        $this->add_control('field_id', ['label' => 'Field ID (group name)', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. insurance_type', 'description' => 'Use the same Field ID on every radio in this group.']);
        $this->add_control('value', ['label' => 'Value', 'type' => Controls_Manager::TEXT, 'default' => 'option_1']);
        $this->add_control('label_text', ['label' => 'Label text', 'type' => Controls_Manager::TEXT, 'default' => 'Option label']);
        $this->add_control('checked_default', ['label' => 'Checked by default', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('required', ['label' => 'Required', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('error_message', ['label' => 'Error message', 'type' => Controls_Manager::TEXT, 'default' => 'This field is required']);
        $this->add_control('error_color', ['label' => 'Error border color', 'type' => Controls_Manager::COLOR]);
        $this->add_control('auto_advance', ['label' => 'Auto-advance on select', 'type' => Controls_Manager::SWITCHER, 'description' => 'Immediately jump to the Target Screen ID below when this option is picked.']);
        $this->add_control('target_screen', ['label' => 'Target Screen ID', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. screen_2', 'description' => 'Must match a Flow Screen Marker\'s Screen ID elsewhere on this page.', 'condition' => ['auto_advance' => 'yes']]);

        $this->end_controls_section();

        $this->start_controls_section('style', ['label' => 'Style', 'tab' => Controls_Manager::TAB_STYLE]);
        $this->add_control('dot_size', ['label' => 'Dot size', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 12, 'max' => 40]], 'default' => ['size' => 20, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-radio input' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']]);
        $this->add_control('accent_color', ['label' => 'Dot color', 'type' => Controls_Manager::COLOR, 'default' => '#e30613', 'selectors' => ['{{WRAPPER}} .cfb-radio input' => 'accent-color: {{VALUE}};']]);
        $this->add_control('gap', ['label' => 'Gap', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 30]], 'default' => ['size' => 8, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-radio' => 'gap: {{SIZE}}{{UNIT}};']]);
        $this->add_control('label_color', ['label' => 'Label color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-radio-label' => 'color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Typography::get_type(), ['name' => 'label_typography', 'selector' => '{{WRAPPER}} .cfb-radio-label']);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $id = sanitize_key($s['field_id']);
        if (!$id) { echo '<div style="padding:10px;background:#fee;color:#900">Set a Field ID.</div>'; return; }
        $target = !empty($s['target_screen']) ? sanitize_title($s['target_screen']) : '';
        $uniq = uniqid();
        $input_id = 'cfb-' . $id . '-' . $uniq;
        printf(
            '<label class="cfb-radio" for="%s"><input id="%s" type="radio" name="%s" data-cfb-field="%s" data-cfb-group="radio" data-auto-advance="%s" data-cfb-target="%s" value="%s" %s %s %s><span class="cfb-radio-label">%s</span></label>',
            esc_attr($input_id), esc_attr($input_id), esc_attr($id), esc_attr($id), !empty($s['auto_advance']) ? '1' : '0', $target, esc_attr($s['value']),
            !empty($s['checked_default']) ? 'checked' : '', !empty($s['required']) ? 'required' : '', '', esc_html($s['label_text'])
        );
        // append error attributes and persistent message
        if (!empty($s['error_message']) || !empty($s['error_color'])) {
            // find the input by id in DOM (server-side we just render the sibling message)
            echo '<div class="cfb-error-message" style="display:none;">' . esc_html($s['error_message'] ?? '') . '</div>';
        } else {
            echo '<div class="cfb-error-message" style="display:none;"></div>';
        }
    }
}
