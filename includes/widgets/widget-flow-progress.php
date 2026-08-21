<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class CFB_Widget_Flow_Progress extends Widget_Base {

    public function get_name() { return 'cfb_flow_progress'; }
    public function get_title() { return 'Flow Progress'; }
    public function get_icon() { return 'eicon-skill-bar'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Progress']);
        $this->add_control('bar_color', ['label' => 'Bar color', 'type' => Controls_Manager::COLOR, 'default' => '#e30613', 'selectors' => ['{{WRAPPER}} .cfb-progress-bar' => 'background-color: {{VALUE}}']]);
        $this->end_controls_section();
    }

    protected function render() {
        echo '<div class="cfb-progress" data-cfb-progress>';
        echo '<div class="cfb-progress-track"><div class="cfb-progress-bar" style="width:0%"></div></div>';
        echo '<div class="cfb-progress-text"><span data-cfb-progress-text>Step 1</span></div>';
        echo '</div>';
    }
}
