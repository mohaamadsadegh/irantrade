<?php

/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.4.0
 */

defined('ABSPATH') || exit;

get_header('shop');


?>
<div class="container mt-2">

    <?php
 /*
*
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
    do_action('woocommerce_before_main_content'); ?>

    <div class="row mt-5">
        <div class="col-md-3 col-12 order_sidbar">
            <div class="sidebar">
                <?php
                /*
                *
                * Hook: woocommerce_sidebar.
                *
                * @hooked woocommerce_get_sidebar - 10
                */
                do_action('woocommerce_sidebar');
                ?>

            </div>
        </div>
        <div class="col-md-9 col-12 order_content">
            <div class="d-flex align-items-center justify-content-between">
                <div class="title_page">
                    <header class="woocommerce-products-header">
                        <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
                            <div class="woocommerce-products-header__title title_page page-title">
                                <h3><?php woocommerce_page_title(); ?></h3>
                            </div>
                        <?php endif; ?>
                </div>
                <?php do_action('woocommerce_before_shop_loop'); ?>
            </div>
            <div class="archive_shop mt-md-3 mt-2">

                <?php

                if (woocommerce_product_loop()) {

                    woocommerce_product_loop_start();
                    if (wc_get_loop_prop('total')) {
                        while (have_posts()) {
                            the_post();

                            /**
                             * Hook: woocommerce_shop_loop.
                             */
                            do_action('woocommerce_shop_loop');

                            wc_get_template_part('content', 'product');
                        }
                    }

                    woocommerce_product_loop_end();
                ?>


                <?php
                    /**
                     * Hook: woocommerce_after_shop_loop.
                     *
                     * @hooked woocommerce_pagination - 10
                     */
                    do_action('woocommerce_after_shop_loop');
                } else {
                    /**
                     * Hook: woocommerce_no_products_found.
                     *
                     * @hooked wc_no_products_found - 10
                     */
                    do_action('woocommerce_no_products_found');
                }





                get_footer('shop');
                ?>
               

              

            </div>

        </div>

    </div>
</div>
</div>












<?php
/**
 * Hook: woocommerce_archive_description.
 *
 * @hooked woocommerce_taxonomy_archive_description - 10
 * @hooked woocommerce_product_archive_description - 10
 */
do_action('woocommerce_archive_description');




/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action('woocommerce_after_main_content');
