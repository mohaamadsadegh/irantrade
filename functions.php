<?php
require_once __DIR__ . "/inc/elementor-widget/register.php";
require_once __DIR__ . "/inc/wordpress_widget/widget/custom_widget_last_post.php";
require_once __DIR__ . "/inc/wordpress_widget/widget/custom_widget_category.php";
require_once __DIR__ . "/inc/custom_post_type/video_post_type.php";
require_once __DIR__ . '/inc/codestar-framework/core.php';
//require_once __DIR__ . '/template-part/bordcramp.php';
require_once __DIR__ . '/template-part/view-post.php';
if (!function_exists('iran_trade_register_nav_menu')) {
    function iran_trade_register_nav_menu()
    {
        register_nav_menus(array(
            'primary_menus' => __('منوی اصلی', 'iran_trade'),
            'side_menu' => __('منوی کناری', 'iran_trade'),
            'footer_menu' => __('منوی فوتر', 'iran_trade'),
        ));
    }
    add_action('after_setup_theme', 'iran_trade_register_nav_menu', 0);
}
add_theme_support('menus');
function loadfiles()
{
    // style files
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
    wp_enqueue_style('Responsive', get_template_directory_uri() . '/assets/css/responsive.css');
    wp_enqueue_style('jquery.toast', get_template_directory_uri() . '/assets/css/jquery.toast.css');
//    wp_enqueue_style('font-awesome', get_template_directory_uri() . '/assets/css/font-awesome.min.css');
    wp_enqueue_style('swiper', get_template_directory_uri() . '/assets/css/swiper.css');
    wp_enqueue_style('style', get_template_directory_uri() . '/assets/css/style.css');
    wp_enqueue_style('codestarstyle', get_template_directory_uri() . '/assets/css/stylecodestar.css');
    // script files
    wp_enqueue_script('bootstrap.min', get_template_directory_uri() . '/assets/js/bootstrap.min.js');
    wp_enqueue_script('jquery.toast', get_template_directory_uri() . '/assets/js/jquery.toast.js');
    wp_enqueue_script('jquery-3.6.0', get_template_directory_uri() . '/assets/js/jquery-3.6.0.min.js');
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/swiper.js');
    wp_enqueue_script('main', get_template_directory_uri() . '/assets/js/main.js');
    wp_enqueue_script('script', get_template_directory_uri() . '/assets/js/script.js');
}
add_action('wp_enqueue_scripts', 'loadfiles');
// Featured images
add_theme_support('post-thumbnails');
add_image_size('articlethumb', 266, 130, true);
add_image_size('articlethumb2', 50, 50, true);
add_image_size('singlearticle', 926, 452, true);
add_theme_support('title_tag');
//

// 

// Sidebar widget
function custom_sidebar_widget()
{
    register_sidebar(array(
        'name' => 'ستون کناری مقالات',
        'id' => 'sidebarone',
        'before_widget' => ''
    ));
}
add_action('widgets_init', 'custom_sidebar_widget');
function custom_sidebar_product_widget()
{
    register_sidebar(array(
        'name' => 'ستون کناری محصول',
        'id' => 'sidebartwo',
        'before_widget' => ''
    ));
}
add_action('widgets_init', 'custom_sidebar_product_widget');
// Addressing files
/**
 * Filter the except length to 15 words.
 *
 * @param int $length Excerpt length.
 * @return int (Maybe) modified excerpt length.
 */
function wpdocs_custom_excerpt_length($length)
{
    return 15;
}
add_filter('excerpt_length', 'wpdocs_custom_excerpt_length', 999);
/**
 * get post views 
 */
// Get the contact form in the widget
function cf7_themsah()
{
    $forms = get_posts([
        'post_type' => 'wpcf7_contact_form',
        'numberposts' => -1,
    ]);
    $forms_name = [];
    if (!empty($forms) && !is_wp_error($forms)) {
        foreach ($forms as $form) {
            $forms_name[$form->ID] = $form->post_title;
        }
    }
    return $forms_name;
}
// add theme support
add_action('after_setup_theme', 'woocommerce_support');
// woocommerce support gallery
function woocommerce_support()
{
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action( 'init', 'custom_post_type', 0 );

if ( class_exists( 'WooCommerce' ) ) {
    add_theme_support( 'woocommerce', array(
        'wishlist' => array(
            'single_button_position' => 'theme',
            'loop_button_position'   => 'theme',
            'button_type'            => 'theme',
        ),
    ) );
}