<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

class Elementor_Ajax_Categories_Widget extends Widget_Base {

    public function get_name() {
        return 'ajax_categories';
    }

    public function get_title() {
        return __( 'AJAX Categories', 'textdomain' );
    }

    public function get_icon() {
        return 'eicon-product-categories';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [ 'label' => __( 'Settings', 'textdomain' ) ]
        );

        // Taxonomy
        $this->add_control(
            'taxonomy',
            [
                'label'   => __( 'Taxonomy', 'textdomain' ),
                'type'    => Controls_Manager::SELECT,
                'options' => $this->get_taxonomies(),
                'default' => 'product_cat',
            ]
        );

        // Include
        $this->add_control(
            'include_terms',
            [
                'label'       => __( 'Include Terms', 'textdomain' ),
                'type'        => Controls_Manager::SELECT2,
                'options'     => $this->get_all_terms(),
                'multiple'    => true,
                'label_block' => true,
            ]
        );

        // Exclude
        $this->add_control(
            'exclude_terms',
            [
                'label'       => __( 'Exclude Terms', 'textdomain' ),
                'type'        => Controls_Manager::SELECT2,
                'options'     => $this->get_all_terms(),
                'multiple'    => true,
                'label_block' => true,
            ]
        );

        // Hide Empty
        $this->add_control(
            'hide_empty',
            [
                'label'        => __( 'Hide Empty Categories', 'textdomain' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        
        // Hide Count
        $this->add_control(
            'hide_count',
            [
                'label'        => __( 'Hide Count', 'textdomain' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'no',
                'separator' => 'before',
            ]
        );

        // Categories per load
        $this->add_control(
            'per_page',
            [
                'label'   => __( 'Categories Per Load', 'textdomain' ),
                'type'    => Controls_Manager::NUMBER,
                'default' => 6,
                'min'     => 1,
            ]
        );

        // Responsive Columns
        $this->add_responsive_control(
            'columns',
            [
                'label'   => __( 'Columns', 'textdomain' ),
                'type'    => Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 6,
                'default' => 3,
                'selectors' => [
                    '{{WRAPPER}} ul.terms' => 'grid-template-columns: repeat({{VALUE}}, 1fr); list-style: none; padding: 0;',
                    '{{WRAPPER}} ul.terms li a' => 'display: block;',
                ],
            ]
        );

        // Hide image
        $this->add_control(
            'no_image',
            [
                'label'        => __( 'Hide Term Image?', 'textdomain' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'no',
                'separator' => 'before',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Image_Size::get_type(),
            [
                'name'    => 'term_image_size', // IMPORTANT: unique name
                'default' => 'medium',
                'condition' => [
                    'no_image[url]!' => 'yes',
                ],
            ]
        );

        //Custom image field meta
        $this->add_control(
            'term_image_meta',
            [
                'label'       => __( 'Term Image Meta Field', 'textdomain' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'condition' => [
                    'no_image[url]!' => 'yes',
                ],
                'separator' => 'after',
                'description' => __( 'Meta field name for term image (Return type: ID)', 'textdomain' ),
                'dynamic'     => [
                    'active' => true,
                ],
            ]
        );

        // Hide Description
        $this->add_control(
            'hide_desc',
            [
                'label'        => __( 'Hide Description', 'textdomain' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'no',
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'description_limit',
            [
                'label'       => __( 'Description Word Limit', 'textdomain' ),
                'type'        => Controls_Manager::NUMBER,
                'min'         => 0,
                'step'        => 1,
                'default'     => 20,
                'description'=> __( 'Set 0 to show full text', 'textdomain' ),
                'condition' => [
                    'hide_desc!' => 'yes',
                ],
            ]
        );


        // Hide See All Link
        $this->add_control(
            'hide_see_all',
            [
                'label'        => __( 'Hide See All Link', 'textdomain' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        //See All Link Label
        $this->add_control(
            'see_all_label',
            [
                'label'       => __( 'See All Label', 'textdomain' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'separator' => 'before',
                'condition' => [
                    'hide_see_all!' => 'yes',
                ],
                'description' => __( 'Modify the lable of the See All button (Default: See All)', 'textdomain' ),
                'dynamic'     => [
                    'active' => false, // 🔥 enables Dynamic Tags
                ],
            ]
        );

        // Hide Load More Button
        $this->add_control(
            'hide_load_more',
            [
                'label'        => __( 'Hide Load More Button', 'textdomain' ),
                'type'         => Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default'      => 'no',
                'separator' => 'before',
            ]
        );

        //Load More Button Label
        $this->add_control(
            'load_more_btn_label',
            [
                'label'       => __( 'Load More Button Label', 'textdomain' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'separator' => 'before',
                'condition' => [
                    'hide_load_more!' => 'yes',
                ],
                'description' => __( 'Modify the lable of the Load More button (Default: Load More)', 'textdomain' ),
                'dynamic'     => [
                    'active' => false, // 🔥 enables Dynamic Tags
                ],
            ]
        );


		$this->add_control(
			'taxonomy_order',
			[
				'label' => esc_html__( 'Select Order', 'textdomain' ),
				'type' => Controls_Manager::SELECT,
				'options' => array('asc'=> 'Ascending', 'desc'=>'Descending'),
                'default' => 'asc',
			]
		);

        $this->end_controls_section();

        /**
         * ===============================
         * STYLE TAB
         * ===============================
         */
        $this->start_controls_section(
            'section_style_layout',
            [
                'label' => __( 'Layout', 'textdomain' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'columns_gap',
            [
                'label' => __( 'Columns Gap', 'textdomain' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
                'default' => [
					'unit' => 'px',
					'size' => 10,
				],
                'selectors' => [
                    '{{WRAPPER}} ul.terms' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'rows_gap',
            [
                'label' => __( 'Rows Gap', 'textdomain' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
                'default' => [
					'unit' => 'px',
					'size' => 10,
				],
                'selectors' => [
                    '{{WRAPPER}} ul.terms' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label' => __( 'Alignment', 'textdomain' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [ 'title' => __( 'Left' ), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => __( 'Center' ), 'icon' => 'eicon-text-align-center' ],
                    'right' => [ 'title' => __( 'Right' ), 'icon' => 'eicon-text-align-right' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} ul.terms' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'box_border',
                'label' => __( 'Border', 'textdomain' ),
                'selector' => '{{WRAPPER}} ul.terms li',
            ]
        );

        $this->add_responsive_control(
            'box_border_radius',
            [
                'label' => __( 'Border Radius', 'textdomain' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', 'rem', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} ul.terms li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'box_padding',
            [
                'label' => __( 'Padding', 'textdomain' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', 'rem', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} ul.terms li a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'box_shadow',
                'label' => __( 'Box Shadow', 'textdomain' ),
                'selector' => '{{WRAPPER}} ul.terms li',
            ]
        );

        $this->start_controls_tabs( 'box_states' );

        $this->start_controls_tab(
            'box_normal',
            [ 'label' => __( 'Default', 'textdomain' ) ]
        );

        $this->add_control(
            'box_bg_color',
            [
                'label' => __( 'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} ul.terms li' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        
        $this->end_controls_tab();

        $this->start_controls_tab(
            'tab_button_hover',
            [ 'label' => __( 'Hover', 'textdomain' ) ]
        );

         $this->add_control(
            'box_hover_bg_color',
            [
                'label' => __( 'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ul.terms li:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'box_hover_border_color',
            [
                'label' => __( 'Border Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} ul.terms li:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_hover_shadow',
                'selector' => '{{WRAPPER}} ul.terms li:hover',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_control(
            'transition_duration',
            [
                'label' => __( 'Transition Duration', 'textdomain' ),
                'type'  => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 's', 'ms' ],
                'range' => [
                    's' => [
                        'min' => 0,
                        'max' => 3,
                        'step' => 0.1,
                    ],
                    'ms' => [
                        'min' => 0,
                        'max' => 3000,
                        'step' => 50,
                    ],
                ],
                'default' => [
                    'size' => 0.3,
                    'unit' => 's',
                ],
                'selectors' => [
                    '{{WRAPPER}} ul li.term,
                    {{WRAPPER}} .seeAllBtn,
                    {{WRAPPER}} .elementor-button' =>
                        'transition-duration: {{SIZE}}{{UNIT}};',
                ],
            ]
        );


        $this->end_controls_section();

        /**
         * === Image Section ===
         */
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => __( 'Image', 'textdomain' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
			'image_width',
			[
				'label' => esc_html__( 'Width', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'em' => [
						'min' => 0,
						'max' => 20,
					],
					'rem' => [
						'min' => 0,
						'max' => 20,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors' => [
					'{{WRAPPER}} ul.terms li img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
			'image_height',
			[
				'label' => esc_html__( 'Height', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'em' => [
						'min' => 0,
						'max' => 20,
					],
					'rem' => [
						'min' => 0,
						'max' => 20,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors' => [
					'{{WRAPPER}} ul.terms li img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
            'object_fit',
            [
                'label' => __( 'Object Fit', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => [
                    'cover'      => __( 'Cover', 'textdomain' ),
                    'contain'    => __( 'Contain', 'textdomain' ),
                    'fill'       => __( 'Fill', 'textdomain' ),
                    'none'       => __( 'None', 'textdomain' ),
                    'scale-down' => __( 'Scale Down', 'textdomain' ),
                ],
                'condition' => [
                    'image_height!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} ul.terms li img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'object_position',
            [
                'label' => __( 'Object Position', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'center center',
                'options' => [
                    'center center' => __( 'Center Center', 'textdomain' ),
                    'top center'    => __( 'Top Center', 'textdomain' ),
                    'bottom center' => __( 'Bottom Center', 'textdomain' ),
                    'center left'   => __( 'Center Left', 'textdomain' ),
                    'center right'  => __( 'Center Right', 'textdomain' ),
                    'top left'      => __( 'Top Left', 'textdomain' ),
                    'top right'     => __( 'Top Right', 'textdomain' ),
                    'bottom left'   => __( 'Bottom Left', 'textdomain' ),
                    'bottom right'  => __( 'Bottom Right', 'textdomain' ),
                ],
                'condition' => [
                    'image_height!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} ul.terms li img' => 'object-position: {{VALUE}};',
                ],
            ]
        );


        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border',
                'label' => __( 'Border', 'textdomain' ),
                'selector' => '{{WRAPPER}} ul.terms li img',
            ]
        );

        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => __( 'Border Radius', 'textdomain' ),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} ul.terms li img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'image_spacing',
            [
                'label' => __( 'Spacing', 'textdomain' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'selectors' => [
                    '{{WRAPPER}} ul.terms li img' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        /**
         * === Title ===
         */
        $this->start_controls_section(
            'section_style_title',
            [
                'label' => __( 'Title', 'textdomain' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __( 'Color', 'textdomain' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .term__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'selector' => '{{WRAPPER}} .term__title',
            ]
        );

        $this->add_control(
			'title_bottom_gap',
			[
				'label' => esc_html__( 'Bottom Gap', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'em' => [
						'min' => 0,
						'max' => 20,
					],
					'rem' => [
						'min' => 0,
						'max' => 20,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors' => [
					'{{WRAPPER}} .term__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->end_controls_section();

        /**
         * === Description ===
         */
        $this->start_controls_section(
            'section_style_description',
            [
                'label' => __( 'Description', 'textdomain' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => __( 'Color', 'textdomain' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .term__desc' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'selector' => '{{WRAPPER}} .term__desc',
            ]
        );

        $this->end_controls_section();

        /**
         * === Count ===
         */
        $this->start_controls_section(
            'section_style_count',
            [
                'label' => __( 'Count', 'textdomain' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'count_label_color',
            [
                'label' => __( 'Label Color', 'textdomain' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} span.count_label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'count_color',
            [
                'label' => __( 'Count Color', 'textdomain' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} span.count' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'label' => __( 'Count Label Typography', 'textdomain' ),
                'name' => 'count_label_typography',
                'selector' => '{{WRAPPER}} span.count_label',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [   
                'label' => __( 'Count Typography', 'textdomain' ),
                'name' => 'count_typography',
                'selector' => '{{WRAPPER}} span.count',
            ]
        );

        $this->add_control(
			'count_bottom_gap',
			[
				'label' => esc_html__( 'Bottom Gap', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'em' => [
						'min' => 0,
						'max' => 20,
					],
					'rem' => [
						'min' => 0,
						'max' => 20,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => '',
				],
				'selectors' => [
					'{{WRAPPER}} .post_count' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->end_controls_section();


        // See All Styling

        $this->start_controls_section(
            'see_all_button',
            [
                'label' => __( 'See All Button', 'textdomain' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->start_controls_tabs( 'see_all_button_states' );

        $this->start_controls_tab(
            'see_all_button_normal',
            [ 'label' => __( 'Default', 'textdomain' ) ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} .seeAllBtn',
            ]
        );

        $this->add_control(
            'see_all_text_color',
            [
                'label' => __( 'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .seeAllBtn' => 'color: {{VALUE}};',
                ],
            ]
        );


        $this->end_controls_tab();

        $this->start_controls_tab(
            'see_all_hover',
            [ 'label' => __( 'Hover', 'textdomain' ) ]
        );

        $this->add_control(
            'see_all_hover_text_color',
            [
                'label' => __( 'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .seeAllBtn:hover,
                    {{WRAPPER}} .seeAllBtn:focus' => 'color: {{VALUE}};',
                ],
            ]
        );


        $this->end_controls_tab();
        $this->end_controls_tabs();



        $this->end_controls_section();


        // Button Styling

        $this->start_controls_section(
            'section_button',
            [
                'label' => __( 'Button', 'textdomain' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->start_controls_tabs( 'tabs_button_states' );

        $this->start_controls_tab(
            'tab_button_normal',
            [ 'label' => __( 'Default', 'textdomain' ) ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'selector' => '{{WRAPPER}} button',
            ]
        );

        $this->add_control(
            'button_text_color',
            [
                'label' => __( 'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_bg_color',
            [
                'label' => __( 'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'button_border',
                'selector' => '{{WRAPPER}} button',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_shadow',
                'selector' => '{{WRAPPER}} button',
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => __( 'Padding', 'textdomain' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', 'rem', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
			'button_distance',
			[
				'label' => esc_html__( 'Distance', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'em' => [
						'min' => 0,
						'max' => 20,
					],
					'rem' => [
						'min' => 0,
						'max' => 20,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 20,
				],
				'selectors' => [
					'{{WRAPPER}} button' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

        $this->add_control(
            'button_alignment',
            [
                'label' => __( 'Alignment', 'textdomain' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [ 'title' => __( 'Left' ), 'icon' => 'eicon-text-align-left' ],
                    'center' => [ 'title' => __( 'Center' ), 'icon' => 'eicon-text-align-center' ],
                    'right' => [ 'title' => __( 'Right' ), 'icon' => 'eicon-text-align-right' ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .load_more_wrapper' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'button_hover',
            [ 'label' => __( 'Hover', 'textdomain' ) ]
        );

        $this->add_control(
            'button_hover_text_color',
            [
                'label' => __( 'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} button:hover,
                    {{WRAPPER}} button:focus' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_bg_color',
            [
                'label' => __( 'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} button:hover,
                    {{WRAPPER}} button:focus' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'button_hover_border_color',
            [
                'label' => __( 'Border Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'condition' => [
                    'button_border_border!' => '',
                ],
                'selectors' => [
                    '{{WRAPPER}} button:hover,
                    {{WRAPPER}} button:focus' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'button_hover_shadow',
                'selector' => '{{WRAPPER}} button:hover',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();



        $this->end_controls_section();

    }

    protected function render() {

        $settings   = $this->get_settings_for_display();
        $taxonomy   = $settings['taxonomy'];
        $include    = ! empty( $settings['include_terms'] ) ? array_map( 'intval', $settings['include_terms'] ) : [];
        $exclude    = ! empty( $settings['exclude_terms'] ) ? array_map( 'intval', $settings['exclude_terms'] ) : [];
        $hide_empty = $settings['hide_empty'] === 'yes';
        $per_page   = absint( $settings['per_page'] );
        $taxonomy_order = $settings['taxonomy_order'];

        $args = [
            'taxonomy'   => $taxonomy,
            'hide_empty' => $hide_empty,
            'number'     => $per_page,
            'order'      => $taxonomy_order, 
        ];

        if ( $include ) $args['include'] = $include;
        if ( $exclude ) $args['exclude'] = $exclude;

        $terms = get_terms( $args );

        $total_terms = wp_count_terms( [
            'taxonomy'   => $taxonomy,
            'hide_empty' => $hide_empty,
            'include'    => $include ?: '',
            'exclude'    => $exclude ?: '',
        ] );
        $meta_field = ! empty( $settings['term_image_meta'] )
            ? $settings['term_image_meta']
            : '';
        $loadmore_btn_label = ! empty( $settings['load_more_btn_label'] )
            ? $settings['load_more_btn_label']
            : 'Load more';

        $see_all_label = ! empty( $settings['see_all_label'] )
            ? $settings['see_all_label']
            : 'See all';
        ?>

        <div class="ajax-category-wrapper"
            data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>"
            data-include='<?php echo wp_json_encode( $include ); ?>'
            data-exclude='<?php echo wp_json_encode( $exclude ); ?>'
            data-hide-empty="<?php echo esc_attr( $hide_empty ? 1 : 0 ); ?>"
            data-per-page="<?php echo esc_attr( $per_page ); ?>"
            data-total="<?php echo esc_attr( $total_terms ); ?>"
            data-meta-field="<?php echo esc_attr( $settings['term_image_meta'] ); ?>"
            data-image-size="<?php echo esc_attr( $settings['term_image_size_size'] ); ?>"
            data-hide-image="<?php echo esc_attr( $settings['no_image'] ?? '' ); ?>"
            data-hide-desc="<?php echo esc_attr( $settings['hide_desc'] ?? '' ); ?>"
            data-hide-count="<?php echo esc_attr( $settings['hide_count'] ?? '' ); ?>"
            data-hide-see-all="<?php echo esc_attr( $settings['hide_see_all'] ?? '' ); ?>"
            data-description-limit="<?php echo esc_attr( $settings['description_limit'] ?? 0 ); ?>">


            <ul class="<?php echo esc_attr( $taxonomy ); ?>_terms terms elementor-grid">
                <?php if ( $terms && ! is_wp_error( $terms ) ) :
                    foreach ( $terms as $term ) :
                        $thumbnail_id = '';
                        if ( function_exists( 'get_field' ) && $meta_field ) {
                            $thumbnail_id = get_field( $meta_field, $taxonomy . '_' . $term->term_id );
                        }

                        // Optional Woo fallback
                        if ( empty( $meta_field ) ) {
                            $thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
                            // if ( $thumbnail_id ) {
                            //     $image = wp_get_attachment_url( $thumbnail_id );
                            // }
                        }
                        
                        ?>
                        <li class="<?php echo esc_attr( $taxonomy ); ?>_term term">
                            <a href="<?php echo esc_url( get_term_link( $term ) ); ?>">
                                <?php if ( ( empty( $settings['no_image'] ) || $settings['no_image'] !== 'yes' ) && $thumbnail_id ) : ?>
                                    <?php echo wp_get_attachment_image( $thumbnail_id, $settings['term_image_size_size'] ); ?>
                                <?php endif;
                                echo '<h2 class="term__title">';
                                echo esc_html( $term->name );
                                echo '</h2>';
                                if ( empty( $settings['hide_desc'] ) || $settings['hide_desc'] !== 'yes' ) {

                                    $limit = isset( $settings['description_limit'] ) ? absint( $settings['description_limit'] ) : 0;
                                    $desc  = $term->description;

                                    if ( ! empty( $desc ) ) {

                                        // Remove shortcodes first
                                        $desc = strip_shortcodes( $desc );

                                        // Trim if limit > 0
                                        if ( $limit > 0 ) {
                                            $desc = wp_trim_words(
                                                wp_strip_all_tags( $desc ),
                                                $limit,
                                                '…'
                                            );
                                        }

                                        echo '<p class="term__desc">' . wp_kses_post( $desc ) . '</p>';
                                    }
                                }
                                if ( empty( $settings['hide_count'] ) || $settings['hide_count'] !== 'yes' ) {
                                    echo '<div class="post_count"><span class="count_label">Total: </span><span class="count">' . intval( $term->count ) . '</span></div>';
                                }

                                if ( empty( $settings['hide_see_all'] ) || $settings['hide_see_all'] !== 'yes' ) {
                                    echo '<span class="seeAllBtn">'.$see_all_label.'</span>';
                                }
                                ?>
                            </a>
                        </li>
                    <?php endforeach; endif; ?>
            </ul>
            <?php if ( $total_terms > $per_page && ( empty( $settings['hide_load_more'] ) || $settings['hide_load_more'] !== 'yes' ) ) : ?>
            <div class="load_more_wrapper"><button class="button elementor-button load-more-cats"><?php echo $loadmore_btn_label; ?></button></div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function get_taxonomies() {
        $taxes = get_taxonomies( [ 'public' => true ], 'objects' );
        $options = [];
        foreach ( $taxes as $tax ) {
            $options[ $tax->name ] = $tax->label;
        }
        return $options;
    }

    private function get_all_terms() {
        $terms = get_terms( [ 'hide_empty' => false ] );
        $options = [];
        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
                $options[ $term->term_id ] = $term->name;
            }
        }
        return $options;
    }
}