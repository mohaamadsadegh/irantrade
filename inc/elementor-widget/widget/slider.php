<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Plugin;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
// moh
class LD_SLIDER_SINGLE extends Elementor\Widget_Base
{

    public function get_name()
    {
        return 'ld-single-slider';
    }

    public function get_title()
    {
        return __('سینگل اسلایدر', 'themdoni');
    }
    public function get_icon()
    {
        return 'eicon-slides';
    }
    public function get_categories()
    {
        return ['themsah'];
    }
 
    public function register_controls()
    {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('content', 'rtl_addons_domain'),
            ]
        );

  
        $this->end_controls_section();
    }




    protected function render()
    {

        // get our input from the widget settings.
        $settings = $this->get_settings_for_display(); 
        // get the individual values of the input ?>

        <div class="ld-single-product-slider">
            <div class="swiper slider-swiper">
                <div class="swiper-wrapper">
                   
                        <div class="swiper-slide">
                            <div class="box-slider">
                                <div class="content-box">
                                    <h3 class="title-box">خرید افزونه Profile Builder</h3>
                                    <div class="ld-list">
                                       
                                        <span>ایجاد فرم های غضویت و ورود</span>
                                    </div>
                                    <div class="ld-list">
                                        
                                        <span>ایجاد فرم های غضویت و ورود</span>
                                    </div>
                                    <div class="ld-list">
                                       
                                        <span>ایجاد فرم های غضویت و ورود</span>
                                    </div>

                                    <div class="ld-timer">
                                        <div class="icon"><img src="./assets/img/lkejfioewjfelfer/discount-voucher.svg" alt="" srcset=""></div>
                                        <div><span class="bg-ld-timer" id="seconds"></span>ثانیه</div>
                                        <div><span class="bg-ld-timer" id="minutes"></span>دقیقه</div>
                                        <div><span class="bg-ld-timer" id="hours"></span>ساعت</div>
                                        <div><span class="bg-ld-timer days" id="days"><?= $settings['day_text'] ?></span>روز</div>
                                    </div>
                                    <div class="ld-footer-box">
                                        <div class="off">%90<span>تخفیف</span></div>
                                        <div class="price">
                                            <p>2000<span>تومان</span></p>
                                        </div>
                                        <a href="" class="buy">
                                            <span>خرید</span>
                                            <i class="fa fa-arrow-left"></i>
                                        </a>
                                    </div>
                                </div>
                                <div class="ld-image-box">
                                    <img src="" alt="">
                                </div>

                            </div>
                        </div>
                        <?php
                   ?>

                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <!-- If we need pagination -->
                <div class="swiper-pagination"></div>
            </div>

        </div>

        <?php
    }
    protected function content_template()
    {
    }
}

Plugin::instance()->widgets_manager->register_widget_type( new LD_SLIDER_SINGLE() );