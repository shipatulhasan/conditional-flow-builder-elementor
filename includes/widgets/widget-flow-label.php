<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

class CFB_Widget_Flow_Label extends Widget_Base {
    public function get_name() { return 'cfb_label'; }
    public function get_title() { return 'Flow Label'; }
    public function get_icon() { return 'eicon-t-letter'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Label']);
        $this->add_control('label_text', ['label' => 'Label text', 'type' => Controls_Manager::TEXT, 'default' => 'Label']);
        $this->add_control('connected_field_id', [
            'label'       => 'Connected to Field ID',
            'type'        => Controls_Manager::TEXT,
            'placeholder' => 'e.g. first_name',
            'description' => 'Match this to a Flow Input / Textarea / Select widget\'s Field ID. Clicking the label focuses that field. (Not for Checkbox/Radio/Image Option groups — those have their own inline label text.)',
        ]);
        $this->add_control('show_required_mark', ['label' => 'Show * for required', 'type' => Controls_Manager::SWITCHER]);
        $this->end_controls_section();

        $this->start_controls_section('style', ['label' => 'Style', 'tab' => Controls_Manager::TAB_STYLE]);
        $this->add_control('color', ['label' => 'Color', 'type' => Controls_Manager::COLOR, 'selectors' => ['{{WRAPPER}} .cfb-label' => 'color: {{VALUE}};']]);
        $this->add_control('margin_bottom', ['label' => 'Space below', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 40]], 'default' => ['size' => 6, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-label' => 'display:block; margin-bottom: {{SIZE}}{{UNIT}};']]);
        $this->add_group_control(Group_Control_Typography::get_type(), ['name' => 'typography', 'selector' => '{{WRAPPER}} .cfb-label']);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $for = !empty($s['connected_field_id']) ? sanitize_key($s['connected_field_id']) : '';
        $mark = !empty($s['show_required_mark']) ? ' <span aria-hidden="true">*</span>' : '';
        printf(
            '<label class="cfb-label" for="cfb-%s">%s%s</label>',
            esc_attr($for), esc_html($s['label_text']), $mark
        );
    }
}
