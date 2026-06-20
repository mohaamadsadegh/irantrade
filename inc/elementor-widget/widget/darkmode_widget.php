<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
class darkmode_widget extends Elementor\Widget_Base{

    public function get_name(){
        return 'darkmode';
    }

    public function get_title(){
        return esc_html__('دارک مود' , 'textdomain');
    }
    public function get_icon(){
        return 'eicon-site-search';
    }

    public function get_categories(){
        return ['themsah'];
    }
    public function get_keywords()
    {
//        ['دارک'];
    }
    public function register_controls(){





    }





    protected function render() {


        // get our input from the widget settings.
        $settings = $this->get_settings_for_display();

        // get the individual values of the input


        ?>

        <!-- Start rendering the output -->
      <a  class="darkmode_btn"><i class="fa fa-moon"></i></a>
        <!-- End rendering the output -->
<script>
    $( ".darkmode_btn" ).on("click", function() {
        if( $( "body" ).hasClass( "dark-mode" )) {
            $( "body" ).removeClass( "dark-mode" );
            $( ".archive_slider_swiper .box" ).remove( "dark-mode-color" );

        } else {
            $( "body" ).addClass( "dark-mode" );
            $( ".archive_slider_swiper .box" ).addClass( "dark-mode-color" );

        }
    });
</script>
        <?php
    }
    protected function content_template() {}

}
Plugin::instance()->widgets_manager->register_widget_type( new darkmode_widget() );