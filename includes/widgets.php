<?php
if (!defined('ABSPATH')) exit;

add_action('elementor/elements/categories_registered', function ($elements_manager) {
    $elements_manager->add_category('conditional-flow', [
        'title' => 'Conditional Flow',
        'icon'  => 'eicon-form-horizontal',
    ]);
});

add_action('elementor/widgets/register', function ($widgets_manager) {
    require_once CFB_PATH . 'includes/widgets/widget-flow-screen-marker.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-label.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-input.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-textarea.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-select.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-checkbox.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-radio.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-image-option.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-button.php';
    require_once CFB_PATH . 'includes/widgets/widget-flow-progress.php';

    $widgets_manager->register(new \CFB_Widget_Screen_Marker());
    $widgets_manager->register(new \CFB_Widget_Flow_Label());
    $widgets_manager->register(new \CFB_Widget_Flow_Input());
    $widgets_manager->register(new \CFB_Widget_Flow_Textarea());
    $widgets_manager->register(new \CFB_Widget_Flow_Select());
    $widgets_manager->register(new \CFB_Widget_Flow_Checkbox());
    $widgets_manager->register(new \CFB_Widget_Flow_Radio());
    $widgets_manager->register(new \CFB_Widget_Flow_Image_Option());
    $widgets_manager->register(new \CFB_Widget_Flow_Button());
    $widgets_manager->register(new \CFB_Widget_Flow_Progress());
});
