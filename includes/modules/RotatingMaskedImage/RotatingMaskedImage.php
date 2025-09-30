<?php

class JBBI_Rotating_Masked_Image extends ET_Builder_Module {

    public $slug = 'jbbi_rotating_masked_image';
    public $vb_support = 'on';

    public function init() {
        $this->name = esc_html__('Rotating Masked Image', 'jbbi-rotating-masked-image');
        $this->icon = 'I';
        $this->main_css_element = '%%order_class%%';
    }

    public function get_fields() {
        return array(
            'gallery' => array(
                'label'           => esc_html__('Images', 'jbbi-rotating-masked-image'),
                'type'            => 'upload_gallery',
                'option_category' => 'basic_option',
                'toggle_slug'     => 'main_content',
                'description'     => esc_html__('Upload or select images from your media library.', 'jbbi-rotating-masked-image'),
            ),
            'delay' => array(
                'label'           => esc_html__('Delay (ms)', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'configuration',
                'default'         => '2500',
                'range_settings'  => array(
                    'min'  => '500',
                    'max'  => '10000',
                    'step' => '100',
                ),
                'description'     => esc_html__('How long each phrase shall be visible till the next phrase is shown.', 'jbbi-rotating-masked-image'),
                'toggle_slug'     => 'main_content',
                'tab_slug'        => 'general',
            ),
            'duration' => array(
                'label'           => esc_html__('Duration (ms)', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'configuration',
                'default'         => '500',
                'range_settings'  => array(
                    'min'  => '100',
                    'max'  => '2000',
                    'step' => '100',
                ),
                'description'     => esc_html__('Transition duration between images.', 'jbbi-rotating-masked-image'),
                'toggle_slug'     => 'main_content',
                'tab_slug'        => 'general',
            ),
            'only_once' => array(
                'label'           => esc_html__('Only Once', 'jbbi-rotating-masked-image'),
                'type'            => 'yes_no_button',
                'option_category' => 'configuration',
                'options'         => array(
                    'off' => esc_html__('No', 'jbbi-rotating-masked-image'),
                    'on'  => esc_html__('Yes', 'jbbi-rotating-masked-image'),
                ),
                'default'         => 'off',
                'description'     => esc_html__('Play animation only once or continuously.', 'jbbi-rotating-masked-image'),
                'toggle_slug'     => 'main_content',
                'tab_slug'        => 'general',
            ),
            'use_custom_mask' => array(
                'label'           => esc_html__('Use Custom Mask', 'jbbi-rotating-masked-image'),
                'type'            => 'yes_no_button',
                'option_category' => 'configuration',
                'options'         => array(
                    'off' => esc_html__('No', 'jbbi-rotating-masked-image'),
                    'on'  => esc_html__('Yes', 'jbbi-rotating-masked-image'),
                ),
                'default'         => 'off',
                'toggle_slug'     => 'mask_settings',
                'affects'         => array('custom_mask_path', 'preset_mask'),
            ),
            'preset_mask' => array(
                'label'           => esc_html__('Select Mask', 'jbbi-rotating-masked-image'),
                'type'            => 'select',
                'option_category' => 'configuration',
                'options'         => array(
                    'rounded_rect' => esc_html__('Rounded Rectangle', 'jbbi-rotating-masked-image'),
                    'circle'       => esc_html__('Circle', 'jbbi-rotating-masked-image'),
                    'blob'         => esc_html__('Blob', 'jbbi-rotating-masked-image'),
                    'wave'         => esc_html__('Wave', 'jbbi-rotating-masked-image'),
                ),
                'default'         => 'rounded_rect',
                'description'     => esc_html__('Choose a mask shape.', 'jbbi-rotating-masked-image'),
                'toggle_slug'     => 'mask_settings',
                'show_if'         => array('use_custom_mask' => 'off'),
            ),
            'custom_mask_path' => array(
                'label'           => esc_html__('Custom Mask SVG Path', 'jbbi-rotating-masked-image'),
                'type'            => 'text',
                'option_category' => 'configuration',
                'description'     => esc_html__('Enter SVG path data.', 'jbbi-rotating-masked-image'),
                'toggle_slug'     => 'mask_settings',
                'show_if'         => array('use_custom_mask' => 'on'),
            ),
            'viewbox_width' => array(
                'label'           => esc_html__('Viewbox Width', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '1000',
                'range_settings'  => array(
                    'min'  => '100',
                    'max'  => '2000',
                    'step' => '1',
                ),
                'toggle_slug'     => 'mask_viewbox',
            ),
            'viewbox_height' => array(
                'label'           => esc_html__('Viewbox Height', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '1000',
                'range_settings'  => array(
                    'min'  => '100',
                    'max'  => '2000',
                    'step' => '1',
                ),
                'toggle_slug'     => 'mask_viewbox',
            ),
            'viewbox_x' => array(
                'label'           => esc_html__('Viewbox X Position', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '0',
                'range_settings'  => array(
                    'min'  => '-500',
                    'max'  => '500',
                    'step' => '1',
                ),
                'toggle_slug'     => 'mask_viewbox',
            ),
            'viewbox_y' => array(
                'label'           => esc_html__('Viewbox Y Position', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '0',
                'range_settings'  => array(
                    'min'  => '-500',
                    'max'  => '500',
                    'step' => '1',
                ),
                'toggle_slug'     => 'mask_viewbox',
            ),
            'rotate_mask' => array(
                'label'           => esc_html__('Rotate Mask', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '0',
                'range_settings'  => array(
                    'min'  => '0',
                    'max'  => '360',
                    'step' => '1',
                ),
                'suffix'          => 'deg',
                'toggle_slug'     => 'mask_settings',
            ),
            'mask_width' => array(
                'label'           => esc_html__('Mask Width', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '1.04',
                'range_settings'  => array(
                    'min'  => '0.1',
                    'max'  => '3',
                    'step' => '0.01',
                ),
                'toggle_slug'     => 'mask_settings',
            ),
            'mask_height' => array(
                'label'           => esc_html__('Mask Height', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '1',
                'range_settings'  => array(
                    'min'  => '0.1',
                    'max'  => '3',
                    'step' => '0.01',
                ),
                'toggle_slug'     => 'mask_settings',
            ),
            'image_size' => array(
                'label'           => esc_html__('Image Size', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '128',
                'range_settings'  => array(
                    'min'  => '50',
                    'max'  => '200',
                    'step' => '1',
                ),
                'suffix'          => '%',
                'toggle_slug'     => 'image_settings',
            ),
            'image_pos_x' => array(
                'label'           => esc_html__('Image Horizontal Position', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '-191',
                'range_settings'  => array(
                    'min'  => '-500',
                    'max'  => '500',
                    'step' => '1',
                ),
                'toggle_slug'     => 'image_settings',
            ),
            'image_pos_y' => array(
                'label'           => esc_html__('Image Vertical Position', 'jbbi-rotating-masked-image'),
                'type'            => 'range',
                'option_category' => 'layout',
                'default'         => '-10',
                'range_settings'  => array(
                    'min'  => '-500',
                    'max'  => '500',
                    'step' => '1',
                ),
                'toggle_slug'     => 'image_settings',
            ),
            'enable_border' => array(
                'label'           => esc_html__('Enable Border Layer', 'jbbi-rotating-masked-image'),
                'type'            => 'yes_no_button',
                'option_category' => 'configuration',
                'options'         => array(
                    'off' => esc_html__('No', 'jbbi-rotating-masked-image'),
                    'on'  => esc_html__('Yes', 'jbbi-rotating-masked-image'),
                ),
                'default'         => 'off',
                'toggle_slug'     => 'border_layer',
                'affects'         => array('border_color'),
            ),
            'border_color' => array(
                'label'           => esc_html__('Border Color', 'jbbi-rotating-masked-image'),
                'type'            => 'color-alpha',
                'custom_color'    => true,
                'default'         => '#3261aa',
                'show_if'         => array('enable_border' => 'on'),
                'toggle_slug'     => 'border_layer',
            ),
            'background_color' => array(
                'label'           => esc_html__('Background Color', 'jbbi-rotating-masked-image'),
                'type'            => 'color-alpha',
                'custom_color'    => true,
                'toggle_slug'     => 'background',
            ),
        );
    }

    public function get_settings_modal_toggles() {
        return array(
            'general' => array(
                'toggles' => array(
                    'main_content' => esc_html__('Content', 'jbbi-rotating-masked-image'),
                    'mask_settings' => esc_html__('Mask Settings', 'jbbi-rotating-masked-image'),
                    'mask_viewbox' => esc_html__('Mask ViewBox Size', 'jbbi-rotating-masked-image'),
                    'image_settings' => esc_html__('Image Settings', 'jbbi-rotating-masked-image'),
                    'border_layer' => esc_html__('Border Layer', 'jbbi-rotating-masked-image'),
                    'background' => esc_html__('Background', 'jbbi-rotating-masked-image'),
                ),
            ),
        );
    }

    public function render($attrs, $content = null, $render_slug) {
        $gallery = $this->props['gallery'];
        $delay = $this->props['delay'];
        $duration = $this->props['duration'];
        $only_once = $this->props['only_once'];
        $use_custom_mask = $this->props['use_custom_mask'];
        $preset_mask = $this->props['preset_mask'];
        $custom_mask_path = $this->props['custom_mask_path'];
        $viewbox_width = $this->props['viewbox_width'];
        $viewbox_height = $this->props['viewbox_height'];
        $viewbox_x = $this->props['viewbox_x'];
        $viewbox_y = $this->props['viewbox_y'];
        $rotate_mask = $this->props['rotate_mask'];
        $mask_width = $this->props['mask_width'];
        $mask_height = $this->props['mask_height'];
        $image_size = $this->props['image_size'];
        $image_pos_x = $this->props['image_pos_x'];
        $image_pos_y = $this->props['image_pos_y'];
        $enable_border = $this->props['enable_border'];
        $border_color = $this->props['border_color'];
        $background_color = $this->props['background_color'];

        // Get mask path
        $mask_path = '';
        if ($use_custom_mask === 'on' && !empty($custom_mask_path)) {
            $mask_path = $custom_mask_path;
        } else {
            // Fixed and simplified mask paths that work with the viewbox
            switch ($preset_mask) {
                case 'circle':
                    $mask_path = 'M500,0 A500,500 0 1,1 500,1000 A500,500 0 1,1 500,0 Z';
                    break;
                case 'blob':
                    $mask_path = 'M605,0 C770,0 986,165 998,392 C1012,619 809,815 453,658 C283,593 -39,593 -242,51 C-444,408 -527,122 -498,392 C-469,61 -327,-13 -162,-13 C2,-14 439,0 605,0 Z';
                    break;
                case 'wave':
                    $mask_path = 'M0,250 C250,500 750,0 1000,250 L1000,1000 L0,1000 Z';
                    break;
                default: // rounded_rect - Fixed to work properly with viewbox
                    $mask_path = 'M100,0 L900,0 L1000,0 L1000,800 Q1000,1000 800,1000 L200,1000 L0,1000 L0,200 Q0,0 100,0 Z';
                    break;
            }
        }

        // Process image galleries
        $image_urls = array();
        if (!empty($gallery)) {
            $gallery_images = explode(',', $gallery);
            foreach ($gallery_images as $image_id) {
                $image_url = wp_get_attachment_url($image_id);
                if ($image_url) {
                    $image_urls[] = $image_url;
                }
            }
        }

        // If no images, return placeholder
        if (empty($image_urls)) {
            return '<p>Please add images to the Rotating Masked Image module.</p>';
        }

        // Prepare image elements
        $images_html = '';
        foreach ($image_urls as $index => $url) {
            $active_class = ($index === 0) ? 'active' : '';
            $images_html .= sprintf(
                '<img src="%1$s" class="jbbi-rotating-image %2$s" alt="" />',
                esc_url($url),
                esc_attr($active_class)
            );
        }

        // Generate a unique ID for the SVG mask
        $mask_id = 'mask-' . $this->render_count;

        // Add custom CSS for this instance
        ET_Builder_Element::set_style($render_slug, array(
            'selector'    => '%%order_class%% .jbbi-rotating-image',
            'declaration' => sprintf('transition-duration: %1$sms;', esc_attr($duration)),
        ));

        // Add background color if specified
        if (!empty($background_color)) {
            ET_Builder_Element::set_style($render_slug, array(
                'selector'    => '%%order_class%% .jbbi-mask-container',
                'declaration' => sprintf('background-color: %1$s;', esc_attr($background_color)),
            ));
        }

        // Add border if enabled
        if ($enable_border === 'on' && !empty($border_color)) {
            ET_Builder_Element::set_style($render_slug, array(
                'selector'    => '%%order_class%% .jbbi-mask-container',
                'declaration' => sprintf('border: 2px solid %1$s; border-radius: 30px;', esc_attr($border_color)),
            ));
        }

        // For Visual Builder, use a simplified version to avoid the JavaScript error
        if (function_exists('et_core_is_fb_enabled') && et_core_is_fb_enabled()) {
            // Simple version for Visual Builder
            $output = sprintf(
                '<div class="jbbi-rotating-masked-image jbbi-vb-helper" data-delay="%1$s" data-duration="%2$s" data-only-once="%3$s">
                    <div class="jbbi-mask-container" style="%4$s">
                        <div class="jbbi-images-preview">
                            %5$s
                        </div>
                        <div class="jbbi-vb-notification">Images will rotate on frontend with mask applied</div>
                    </div>
                </div>',
                esc_attr($delay),
                esc_attr($duration),
                esc_attr($only_once === 'on' ? 'true' : 'false'),
                (!empty($background_color) ? 'background-color: ' . esc_attr($background_color) . ';' : '') . 
                (($enable_border === 'on' && !empty($border_color)) ? 'border: 2px solid ' . esc_attr($border_color) . '; border-radius: 30px;' : ''),
                $images_html
            );
            
            // Add special Visual Builder styling
            ET_Builder_Element::set_style($render_slug, array(
                'selector'    => '%%order_class%% .jbbi-vb-helper .jbbi-rotating-image',
                'declaration' => 'opacity: 0.4 !important; position: relative !important; width: 100px !important; height: 100px !important; object-fit: cover !important; display: inline-block !important; margin: 5px !important;',
            ));
            
            ET_Builder_Element::set_style($render_slug, array(
                'selector'    => '%%order_class%% .jbbi-vb-helper .jbbi-rotating-image:first-child',
                'declaration' => 'opacity: 1 !important; width: 200px !important; height: 200px !important;',
            ));
            
            ET_Builder_Element::set_style($render_slug, array(
                'selector'    => '%%order_class%% .jbbi-vb-helper .jbbi-images-preview',
                'declaration' => 'padding: 20px; display: flex; flex-wrap: wrap; align-items: center; justify-content: center;',
            ));
            
            ET_Builder_Element::set_style($render_slug, array(
                'selector'    => '%%order_class%% .jbbi-vb-helper .jbbi-vb-notification',
                'declaration' => 'background: rgba(0,0,0,0.7); color: white; padding: 10px; text-align: center; font-size: 12px;',
            ));
            
            // Add debug information if requested
            if (isset($_GET['debug_timing'])) {
                $output .= '<div class="jbbi-timing-debug" style="position: fixed; top: 50px; right: 50px; background: rgba(0,0,0,0.7); color: white; padding: 10px; z-index: 999999;">
                    <div>Delay: <span id="jbbi-delay-display">' . esc_html($delay) . 'ms</span></div>
                    <div>Duration: <span id="jbbi-duration-display">' . esc_html($duration) . 'ms</span></div>
                    <div>Current Image: <span id="jbbi-current-image">0</span></div>
                    <button id="jbbi-timing-slower">-100ms</button>
                    <button id="jbbi-timing-faster">+100ms</button>
                </div>';
                
                // Add debugging script
                wp_add_inline_script('jbbi-rotating-masked-image-script', '
                    jQuery(document).ready(function($) {
                        var currentDelay = ' . esc_js($delay) . ';
                        $("#jbbi-timing-slower").click(function() {
                            currentDelay -= 100;
                            $("#jbbi-delay-display").text(currentDelay + "ms");
                            $(".jbbi-rotating-masked-image").attr("data-delay", currentDelay);
                        });
                        $("#jbbi-timing-faster").click(function() {
                            currentDelay += 100;
                            $("#jbbi-delay-display").text(currentDelay + "ms");
                            $(".jbbi-rotating-masked-image").attr("data-delay", currentDelay);
                        });
                        setInterval(function() {
                            var activeIndex = $(".jbbi-rotating-image.active").index();
                            $("#jbbi-current-image").text(activeIndex);
                        }, 100);
                    });
                ');
            }
        } else {
            // Normal version for frontend - original SVG code
            $output = sprintf(
                '<div class="jbbi-rotating-masked-image" data-delay="%1$s" data-duration="%2$s" data-only-once="%3$s">
                    <div class="jbbi-mask-container">
                        <svg class="jbbi-mask-svg" viewBox="%4$s %5$s %6$s %7$s" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <mask id="%8$s">
                                    <g style="transform-origin: center; transform: rotate(%9$sdeg) scale(%10$s, %11$s)">
                                        <path d="%12$s" fill="white" />
                                    </g>
                                </mask>
                            </defs>
                            <g style="mask: url(#%8$s)">
                                <foreignObject width="100%%" height="100%%" style="overflow: visible;">
                                    <div class="jbbi-images-container" style="transform: scale(%13$s%%) translate(%14$spx, %15$spx);">
                                        %16$s
                                    </div>
                                </foreignObject>
                            </g>
                        </svg>
                    </div>
                </div>',
                esc_attr($delay),
                esc_attr($duration),
                esc_attr($only_once === 'on' ? 'true' : 'false'),
                esc_attr($viewbox_x),
                esc_attr($viewbox_y),
                esc_attr($viewbox_width),
                esc_attr($viewbox_height),
                esc_attr($mask_id),
                esc_attr($rotate_mask),
                esc_attr($mask_width),
                esc_attr($mask_height),
                $mask_path,
                esc_attr($image_size),
                esc_attr($image_pos_x),
                esc_attr($image_pos_y),
                $images_html
            );
        }

        return $output;
    }
}

new JBBI_Rotating_Masked_Image;