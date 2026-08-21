<?php
if (!defined('ABSPATH')) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

class CFB_Widget_Flow_Image_Option extends Widget_Base {
    public function get_name() { return 'cfb_image_option'; }
    public function get_title() { return 'Flow Image Option'; }
    public function get_icon() { return 'eicon-image'; }
    public function get_categories() { return ['conditional-flow']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => 'Image Option']);
        $this->add_control('field_id', ['label' => 'Field ID (group name)', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. pane', 'description' => 'Use the same Field ID on every image option in this group — one widget per image.']);
        $this->add_control('value', ['label' => 'Value', 'type' => Controls_Manager::TEXT, 'default' => 'windshield']);
        $this->add_control('label_text', ['label' => 'Label text', 'type' => Controls_Manager::TEXT, 'default' => 'Option']);
        $this->add_control('image', ['label' => 'Image', 'type' => Controls_Manager::MEDIA]);
        $this->add_control('checked_default', ['label' => 'Checked by default', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('required', ['label' => 'Required', 'type' => Controls_Manager::SWITCHER]);
        $this->add_control('error_message', ['label' => 'Error message', 'type' => Controls_Manager::TEXT, 'default' => 'This field is required']);
        $this->add_control('error_color', ['label' => 'Error border color', 'type' => Controls_Manager::COLOR]);
        $this->add_control('auto_advance', ['label' => 'Auto-advance on select', 'type' => Controls_Manager::SWITCHER, 'description' => 'Immediately jump to the Target Screen ID below when this option is picked.']);
        $this->add_control('target_screen', ['label' => 'Target Screen ID', 'type' => Controls_Manager::TEXT, 'placeholder' => 'e.g. screen_2', 'description' => 'Must match a Flow Screen Marker\'s Screen ID elsewhere on this page.', 'condition' => ['auto_advance' => 'yes']]);

        $this->end_controls_section();

        $this->start_controls_section('style', ['label' => 'Card Style', 'tab' => Controls_Manager::TAB_STYLE]);

        $this->add_responsive_control('card_width', ['label' => 'Card width', 'type' => Controls_Manager::SLIDER, 'size_units' => ['px', '%'], 'range' => ['px' => ['min' => 60, 'max' => 500], '%' => ['min' => 10, 'max' => 100]], 'selectors' => ['{{WRAPPER}} .cfb-card' => 'width: {{SIZE}}{{UNIT}};']]);
        $this->add_responsive_control('card_min_height', ['label' => 'Card min height', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 40, 'max' => 400]], 'selectors' => ['{{WRAPPER}} .cfb-card-body' => 'min-height: {{SIZE}}{{UNIT}};']]);
        $this->add_responsive_control('image_width', ['label' => 'Image width', 'type' => Controls_Manager::SLIDER, 'size_units' => ['px', '%'], 'range' => ['px' => ['min' => 20, 'max' => 400], '%' => ['min' => 10, 'max' => 100]], 'default' => ['size' => 100, 'unit' => '%'], 'selectors' => ['{{WRAPPER}} .cfb-card-body img' => 'width: {{SIZE}}{{UNIT}};']]);
        $this->add_responsive_control('image_height', ['label' => 'Image height', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 20, 'max' => 300]], 'default' => ['size' => 70, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-card-body img' => 'height: {{SIZE}}{{UNIT}}; object-fit: contain;']]);
        $this->add_responsive_control('padding', ['label' => 'Card padding', 'type' => Controls_Manager::DIMENSIONS, 'size_units' => ['px'], 'default' => ['top' => 18, 'right' => 10, 'bottom' => 18, 'left' => 10, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-card-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']]);
        $this->add_control('radius', ['label' => 'Corner radius', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 0, 'max' => 40]], 'default' => ['size' => 8, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-card-body' => 'border-radius: {{SIZE}}{{UNIT}};']]);
        $this->add_control('label_color', ['label' => 'Label color', 'type' => Controls_Manager::COLOR, 'default' => '#2b2b2b', 'selectors' => ['{{WRAPPER}} .cfb-card-label' => 'color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Typography::get_type(), ['name' => 'label_typography', 'selector' => '{{WRAPPER}} .cfb-card-label']);

        $this->start_controls_tabs('card_tabs');

        $this->start_controls_tab('card_tab_default', ['label' => 'Not selected']);
        $this->add_control('bg_color', ['label' => 'Background', 'type' => Controls_Manager::COLOR, 'default' => '#f2f2f2', 'selectors' => ['{{WRAPPER}} .cfb-card-body' => 'background-color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Border::get_type(), ['name' => 'default_border', 'selector' => '{{WRAPPER}} .cfb-card-body']);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), ['name' => 'default_shadow', 'selector' => '{{WRAPPER}} .cfb-card-body']);
        $this->end_controls_tab();

        $this->start_controls_tab('card_tab_selected', ['label' => 'Selected']);
        $this->add_control('selected_bg', ['label' => 'Background', 'type' => Controls_Manager::COLOR, 'default' => '#fff7f7', 'selectors' => ['{{WRAPPER}} .cfb-card-input:checked + .cfb-card-body' => 'background-color: {{VALUE}};']]);
        $this->add_group_control(Group_Control_Border::get_type(), ['name' => 'selected_border', 'selector' => '{{WRAPPER}} .cfb-card-input:checked + .cfb-card-body']);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), ['name' => 'selected_shadow', 'selector' => '{{WRAPPER}} .cfb-card-input:checked + .cfb-card-body']);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_control('check_badge_heading', ['type' => Controls_Manager::HEADING, 'label' => 'Selected checkmark badge']);
        $this->add_control('check_badge_bg', ['label' => 'Badge background', 'type' => Controls_Manager::COLOR, 'default' => '#1a9e5c', 'selectors' => ['{{WRAPPER}} .cfb-card-check' => 'background-color: {{VALUE}};']]);
        $this->add_control('check_badge_color', ['label' => 'Badge icon color', 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => ['{{WRAPPER}} .cfb-card-check' => 'color: {{VALUE}};']]);
        $this->add_control('check_badge_size', ['label' => 'Badge size', 'type' => Controls_Manager::SLIDER, 'range' => ['px' => ['min' => 12, 'max' => 40]], 'default' => ['size' => 20, 'unit' => 'px'], 'selectors' => ['{{WRAPPER}} .cfb-card-check' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};']]);

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $id = sanitize_key($s['field_id']);
        if (!$id) { echo '<div style="padding:10px;background:#fee;color:#900">Set a Field ID.</div>'; return; }
        $target = !empty($s['target_screen']) ? sanitize_title($s['target_screen']) : '';
        $img = !empty($s['image']['url']) ? '<img src="' . esc_url($s['image']['url']) . '" alt="' . esc_attr($s['label_text']) . '">' : '';
        $uniq = uniqid();
        $input_id = 'cfb-' . $id . '-' . $uniq;
        ?>
        <label class="cfb-card" for="<?php echo esc_attr($input_id); ?>">
            <?php
            $data_attrs = '';
            if (!empty($s['error_message'])) $data_attrs .= ' data-cfb-error="' . esc_attr($s['error_message']) . '"';
            if (!empty($s['error_color'])) $data_attrs .= ' data-cfb-error-color="' . esc_attr($s['error_color']) . '"';
            ?>
            <input id="<?php echo esc_attr($input_id); ?>" type="radio" class="cfb-card-input" name="<?php echo esc_attr($id); ?>" data-cfb-field="<?php echo esc_attr($id); ?>" data-cfb-group="radio" data-auto-advance="<?php echo !empty($s['auto_advance']) ? '1' : '0'; ?>" data-cfb-target="<?php echo $target; ?>" value="<?php echo esc_attr($s['value']); ?>" <?php echo !empty($s['checked_default']) ? 'checked' : ''; ?> <?php echo !empty($s['required']) ? 'required' : ''; ?> <?php echo $data_attrs; ?>>
            <span class="cfb-card-body">
                <?php echo $img; ?>
                <span class="cfb-card-label"><?php echo esc_html($s['label_text']); ?></span>
                <span class="cfb-card-check">&#10003;</span>
            </span>
        </label>
        <?php echo '<div class="cfb-error-message" style="display:none;">' . esc_html($s['error_message'] ?? '') . '</div>'; ?>
        <?php
    }
}
