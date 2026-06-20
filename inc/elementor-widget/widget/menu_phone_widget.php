<?php

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Plugin;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
// moh
class widget_custom_menu_phone extends Elementor\Widget_Base
{

    public function get_name()
    {
        return 'menu_phone';
    }

    public function get_title()
    {
        return esc_html__('منوی موبایل', 'textdomain');
    }
    public function get_icon()
    {
        return ' eicon-nav-menu';
    }
    public function get_custom_help_uri()
    {
        return '';
    }
    public function get_categories()
    {
        return ['themsah'];
    }
    public function get_keywords()
    {
        ['منوی موبایل', 'منو', 'meno'];
    }
    public function register_controls()
    {
        $this->start_controls_section(
            'title_section_nav',
            [
                'label' => 'زیرمنو',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
$this->add_control(
			'icon_nav',
			[
				'label' => esc_html__( 'آیکن منو', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
			]
		);
    
    $this->end_controls_section();
        $this->start_controls_section(
            'title_section_saerch',
            [
                'label' => 'جستجو',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

    $this->add_control(
			'icon_search',
			[
				'label' => esc_html__( 'آیکن جسجتجو', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
			]
		);
    $this->end_controls_section();
    $this->end_controls_section();
        $this->start_controls_section(
            'title_section_search_pop',
            [
                'label' => 'پاپ اپ جستجو',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
            $this->add_control(
			'icon_search_pop',
			[
				'label' => esc_html__( 'ایکن پاپ اپ جستجو', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
			]
		);
    
    $this->end_controls_section();
        $this->start_controls_section(
            'title_section_logo',
            [
                'label' => 'لوگو',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
	$this->add_control(
			'image_logo',
			[
				'label' => esc_html__( 'انتخاب لوگو', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
				'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

    
    $this->end_controls_section();
        $this->start_controls_section(
            'title_section_login',
            [
                'label' => 'عضویت',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
$this->add_control(
			'icon_login',
			[
				'label' => esc_html__( 'آیکون عضویت', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
			]
		);
    
    $this->end_controls_section();
        $this->start_controls_section(
            'title_section_cart',
            [
                'label' => 'سبدخرید',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
$this->add_control(
			'icon_cart',
			[
				'label' => esc_html__( 'آیکون سبد خرید', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-circle',
					'library' => 'fa-solid',
				],
				'recommended' => [
					'fa-solid' => [
						'circle',
						'dot-circle',
						'square-full',
					],
					'fa-regular' => [
						'circle',
						'dot-circle',
						'square-full',
					],
				],
			]
		);
    
    $this->end_controls_section();
    }
    protected function render()
    {


        // get our input from the widget settings.
        $settings = $this->get_settings_for_display();
        // get the individual values of the input

        ?>

          <!-- Start rendering the output -->
 
        <div class="menu_phone">
        <div class="contaent">
            <div class="home menu_phone_icon ">
                <?php \Elementor\Icons_Manager::render_icon( $settings['icon_nav']); ?>
                <div class="home_phone_ul">
                <?php
                $nav_menu = $settings['menu_list'];
                $nav_menu_args = array(
                    'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                    'fallback_cb' => '',
                    'menu' => $nav_menu,
                    'container' => ' ',
                    'menu_class' => '',
                    'link_before' => '<span class="">',
                    'link_after' => '</span>',
                );
                wp_nav_menu($nav_menu_args);

                ?>
                </div>
            </div>
            <div>
             <!--Button trigger modal -->
            <form class="header_search_form" method="get" action="<?php echo home_url( '/' ); ?>">

    <!-- Button trigger modal -->
    <button type="button" class="search_form_btn"  data-bs-toggle="modal" data-bs-target="#phone_Modal">
    <?php \Elementor\Icons_Manager::render_icon( $settings['icon_saerch'], [ 'aria-hidden' => 'true' ] ); ?>
        </button>
    <!-- Modal -->
    <div class="modal fade"  id="phone_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content row">
            <input type="text" class="input_form_search" placeholder="<?php echo $settings['placeholder']; ?>" value="" name="s" value="<?php echo get_search_query() ?>">
            <button type="button" class="button_form_search" data-bs-toggle="modal" data-bs-target="#phone_Modal">
            <?php \Elementor\Icons_Manager::render_icon( $settings['icon_search_pop']); ?>
            </button>
        </div>
    </div>
</div>
</form>
            </div>
            <div class="iameg menu_phone_icon"><?php echo '<img src="' . $settings['image_logo']['url'] . '">'; ?></div>
            <div class="cart_shop menu_phone_icon"><?php \Elementor\Icons_Manager::render_icon( $settings['icon_cart']); ?></div>
             <div class="user menu_phone_icon"><?php \Elementor\Icons_Manager::render_icon( $settings['icon_login']); ?></div>
        </div>
    </div>
        <!-- End rendering the output -->

<?php
    }
    protected function content_template()
    {
    }
}
Plugin::instance()->widgets_manager->register_widget_type(new widget_custom_menu_phone());
