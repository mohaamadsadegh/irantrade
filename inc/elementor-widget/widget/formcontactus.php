<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Plugin;

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


	class Contact_Form extends \Elementor\Widget_Base {
		public function get_name() {
			return 'Contact-Form';
		}

		public function get_title() {
			return __( 'Contact Form ', 'text-domain' );
		}
		
		public function get_icon()
		{
		  return ' eicon-form-horizontal';
		}
		
		public function get_categories()
		{
			return [ 'basic' ];
		}
		
	   
		protected function _register_controls() {
			
			$this->start_controls_section(
				'section_icon',
				[
					'label' => esc_html__( 'محتوا', 'textdomain' ),
					'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
				]
			);
	
			$this->add_control(
                'border_style',
                [
                    'label' => esc_html__( 'انتخاب فرم', 'textdomain' ),
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'options' => cf7_themsah(),
                    
                ]
            );
	
			$this->end_controls_section();
			
			$this->start_controls_section(
                'style_section',
                [
                    'label' => esc_html__( 'محتوا', 'textdomain' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                ]
            );
			$this->add_control(
				'Margin',
				[
					'label' => esc_html__( 'فاصله خارجی', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'custom' ],
					'selectors' => [
						'{{WRAPPER}} .User-message' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						'{{WRAPPER}} .box-contact' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);
			$this->add_control(
				' padding',
				[
					'label' => esc_html__( 'فاصله داخلی', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'custom' ],
					'selectors' => [
						'{{WRAPPER}} .box-contact' => ' padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						'{{WRAPPER}} textarea' => ' padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						
					],
				]
			);
			
			$this->add_control(
				' border-radius',
				[
					'label' => esc_html__( 'انحنای حاشیه ها', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'custom' ],
					'selectors' => [
						'{{WRAPPER}} .box-contact' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						'{{WRAPPER}}  textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);
            $this->add_control(
				'text_align',
				[
					'label' => esc_html__( 'چینش افقی', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::CHOOSE,
					'options' => [
						'left' => [
							'title' => esc_html__( 'Left', 'textdomain' ),
							'icon' => 'eicon-text-align-left',
						],
						'center' => [
							'title' => esc_html__( 'Center', 'textdomain' ),
							'icon' => 'eicon-text-align-center',
						],
						'right' => [
							'title' => esc_html__( 'Right', 'textdomain' ),
							'icon' => 'eicon-text-align-right',
						],
					],
					'default' => 'center',
					'toggle' => true,
					'selectors' => [
						'{{WRAPPER}} .form' => 'text-align: {{VALUE}};',
					],
				]
			);
			
			$this->add_control(
				'text_color',
				[
					'label' => esc_html__( 'رنگ متن نگهدارنده', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						'{{WRAPPER}}  input::placeholder' => 'color: {{VALUE}}',
						'{{WRAPPER}}  textarea::placeholder' => 'color: {{VALUE}}',
					],
				]
			);
			
			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'border',
					'selector' =>'{{WRAPPER}} .box-contact',
				]
			);
			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'border2',
					'selector' =>'{{WRAPPER}} .User-message',
				]
			);
			
			
			
			
			$this->end_controls_section();
			$this->start_controls_section(
                'style_section_Button',
                [
                    'label' => esc_html__( 'دکمه', 'textdomain' ),
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
					
                ]
            );
			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				[
					'name' => 'background',
					'types' => [ 'classic', 'gradient', 'video' ],
					'selector' => '{{WRAPPER}} .box-submit',
				]
			);
			$this->add_control(
				'text_color_Button',
				[
					'label' => esc_html__( 'رنگ متن دکمه', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'selectors' => [
						
						'{{WRAPPER}}  .box-submit' => 'color: {{VALUE}}',
					],
				]
			);
			$this->add_group_control(
				\Elementor\Group_Control_Border::get_type(),
				[
					'name' => 'border-submit',
					'selector' =>'{{WRAPPER}} .box-submit',
				]
			);
			$this->add_control(
				' padding-submit',
				[
					'label' => esc_html__( 'فاصله داخلی', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'custom' ],
					'selectors' => [
						'{{WRAPPER}} .box-submit' => ' padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						
					],
				]
			);
			$this->add_control(
				'text_align_submit',
				[
					'label' => esc_html__( 'چینش افقی متن دکمه', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::CHOOSE,
					'options' => [
						'left' => [
							'title' => esc_html__( 'Left', 'textdomain' ),
							'icon' => 'eicon-text-align-left',
						],
						'center' => [
							'title' => esc_html__( 'Center', 'textdomain' ),
							'icon' => 'eicon-text-align-center',
						],
						'right' => [
							'title' => esc_html__( 'Right', 'textdomain' ),
							'icon' => 'eicon-text-align-right',
						],
					],
					'default' => 'center',
					'toggle' => true,
					'selectors' => [
						'{{WRAPPER}} .box-submit' => 'text-align: {{VALUE}};',
					],
				]
			);
			
			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				[
					'name' => 'box_shadow',
					'selector' => '{{WRAPPER}} .box-submit',
				]
			);
	
			$this->add_control(
				' border-radius-submit',
				[
					'label' => esc_html__( 'انحنای حاشیه ها', 'textdomain' ),
					'type' => \Elementor\Controls_Manager::DIMENSIONS,
					'size_units' => [ 'px', '%', 'em', 'custom' ],
					'selectors' => [
						'{{WRAPPER}} .box-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					],
				]
			);
			$this->end_controls_section();
			
			
				
		}   
		protected function render() {
			$settings = $this->get_settings_for_display();
			 echo do_shortcode('[contact-form-7 id="'. $settings['border_style'].'" title="Contact form 1 "]'); 
		}

		protected function _content_template() {
			
		}
	}
	// register widget
	Plugin::instance()->widgets_manager->register_widget_type(new Contact_Form());