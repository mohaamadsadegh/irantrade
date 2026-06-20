<?php
/*
    Template Name: Archives
*/
?>
<?php get_header();
   $options = get_option( 'core' ); ?>
<div class="container mt-2">
    <div class="breadcrumbs">
        <?php the_breadcrumb();
        ?>

    </div>
    <div class="row mt-5">
        <?php if($options ['opt-select-sidebar'] == 'option-1'){?>
        <div class="col-md-3 col-12">
        <?php get_sidebar() ; ?>
        </div>
        <div class="col-md-9 col-12">
            <div class="d-md-flex d-block align-items-center justify-content-between">
                <div class="title_page">
                    <h3><?php wp_title("") ?></h3>
                </div>
                <?php if (!is_category()) { ?>
                    <div class="filtering">
                        <?php $current_page = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
                        <span>دسته بندی:</span>
                        <select name="" onchange="location = this.value;">
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'DESC') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'DESC'), $current_page); ?>">جدیدترین</option>
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'ASC') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'ASC'), $current_page); ?>">قدیمی ترین</option>
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'post_views_count') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'post_views_count'), $current_page); ?>">پربازدید</option>
                        </select>
                    </div>
            </div>
        <?php } ?>

        <div class="archive_article mt-md-2 mt-3">
            <div class="row">

                <?php

                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $order = 'DESC';
                $orderby = 'publish_date';

                if (isset($_GET['order']) && $_GET['order'] == 'post_views_count') {
                    $meta_key = 'post_views_count';
                    $order = false;
                    $orderby = 'meta_value_num';
                }
                if (isset($_GET['order']) && $_GET['order'] == 'ASC') {
                    $order = 'ASC';
                }
                if (isset($_GET['order']) && $_GET['order'] == 'DESC') {
                    $order = 'DESC';
                }
                // the query
                $comment_query = new WP_Query(array(
                    'post_type' => 'post',
                    'paged' => $paged,
                    'meta_key' => $meta_key,
                    'orderby' => $orderby,
                    'order' => $order,
                    'post_per_page' => '12',
                )); ?>
             <?php if ($comment_query->have_posts()) : ?>
                        <?php while ($comment_query->have_posts()) : $comment_query->the_post(); ?>
                        <div class="col-md-4 col-sm-6 col-12">
                            <div class="box">
                                <div class="image">
                                    <div class="release_date"><a href="" class="view_deta"><?php the_time('j F Y') ?></a></div>
                                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('articlethumb') ?></a></div>
                                <div class="content">
                                    <a class="title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    <div class="cap"><?php echo get_the_excerpt() ?></div>
                                    <div class="flex">
                                        <div class="cat_widget"><a href="<?php the_category( ' ، ' , ' ','' ); ?>"</a></div>
                                        <a class="arrow_icon" href="<?php the_permalink(); ?>"><i class="fa fa-arrow-left"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile;
                else : ?>
                    <p><?php esc_html_e('متاسفانه محتوایی یافت نشد'); ?></p>
                <?php endif; ?>
            </div>

        </div>
        <div class="pagination_archive">
        <?php echo paginate_links( array(
        'base'               => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
        'prev_text'          => __( 'صفحه قبلی'),
        'next_text'          => __( 'صفحه بعدی' ),
		'format'             => '?page=%#%' ,
		'total'              => $comment_query->max_num_pages,
		'current'            => max( 1, get_query_var('paged') ),
		'aria_current'       => 'page',
		'show_all'           => false,
		'prev_next'          => true,
        'add_fragment'       => '',
		'end_size'           => 2,
		'mid_size'           => 2,
		'add_args'           => array(),
		'before_page_number' => '',
		'after_page_number'  => '',

                )
                ); ?>
        </div>
        </div>
        <?php }elseif ($options ['opt-select-sidebar'] == 'option-2'){ ?>
        <div class="col-md-9 col-12">
                <div class="d-md-flex d-block align-items-center justify-content-between">
                    <div class="title_page">
                        <h3><?php wp_title("") ?></h3>
                    </div>
                    <?php if (!is_category()) { ?>
                    <div class="filtering">
                        <?php $current_page = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
                        <span>دسته بندی:</span>
                        <select name="" onchange="location = this.value;">
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'DESC') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'DESC'), $current_page); ?>">جدیدترین</option>
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'ASC') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'ASC'), $current_page); ?>">قدیمی ترین</option>
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'post_views_count') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'post_views_count'), $current_page); ?>">پربازدید</option>
                        </select>
                    </div>
                </div>
                <?php } ?>

                <div class="archive_article mt-md-2 mt-3">
                    <div class="row">

                        <?php

                        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                        $order = 'DESC';
                        $orderby = 'publish_date';

                        if (isset($_GET['order']) && $_GET['order'] == 'post_views_count') {
                            $meta_key = 'post_views_count';
                            $order = false;
                            $orderby = 'meta_value_num';
                        }
                        if (isset($_GET['order']) && $_GET['order'] == 'ASC') {
                            $order = 'ASC';
                        }
                        if (isset($_GET['order']) && $_GET['order'] == 'DESC') {
                            $order = 'DESC';
                        }
                        // the query
                        $comment_query = new WP_Query(array(
                            'post_type' => 'post',
                            'paged' => $paged,
                            'meta_key' => $meta_key,
                            'orderby' => $orderby,
                            'order' => $order,
                            'post_per_page' => '12',
                        )); ?>
                        <?php if ($comment_query->have_posts()) : ?>
                            <?php while ($comment_query->have_posts()) : $comment_query->the_post(); ?>
                                <div class="col-md-4 col-sm-6 col-12">
                                    <div class="box">
                                        <div class="image">
                                            <div class="release_date"><a href="" class="view_deta"><?php the_time('j F Y') ?></a></div>
                                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('articlethumb') ?></a></div>
                                        <div class="content">
                                            <a class="title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            <div class="cap"><?php echo get_the_excerpt() ?></div>
                                            <div class="flex">
                                                <div class="cat_widget"><a href="<?php the_category( ' ، ' , ' ','' ); ?>"</a></div>
                                                <a class="arrow_icon" href="<?php the_permalink(); ?>"><i class="fa fa-arrow-left"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile;
                        else : ?>
                            <p><?php esc_html_e('متاسفانه محتوایی یافت نشد'); ?></p>
                        <?php endif; ?>
                    </div>

                </div>
                <div class="pagination_archive">
                    <?php echo paginate_links( array(
                            'base'               => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                            'prev_text'          => __( 'صفحه قبلی'),
                            'next_text'          => __( 'صفحه بعدی' ),
                            'format'             => '?page=%#%' ,
                            'total'              => $comment_query->max_num_pages,
                            'current'            => max( 1, get_query_var('paged') ),
                            'aria_current'       => 'page',
                            'show_all'           => false,
                            'prev_next'          => true,
                            'add_fragment'       => '',
                            'end_size'           => 2,
                            'mid_size'           => 2,
                            'add_args'           => array(),
                            'before_page_number' => '',
                            'after_page_number'  => '',

                        )
                    ); ?>
                </div>
            </div>
        <div class="col-md-3 col-12">
                <?php get_sidebar() ; ?>
            </div>
        <?php }elseif ($options ['opt-select-sidebar'] == 'option-3'){  ?>
            <div class="col-md-12 col-12">
                <div class="d-md-flex d-block align-items-center justify-content-between">
                    <div class="title_page">
                        <h3><?php wp_title("") ?></h3>
                    </div>
                    <?php if (!is_category()) { ?>
                    <div class="filtering">
                        <?php $current_page = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>
                        <span>دسته بندی:</span>
                        <select name="" onchange="location = this.value;">
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'DESC') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'DESC'), $current_page); ?>">جدیدترین</option>
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'ASC') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'ASC'), $current_page); ?>">قدیمی ترین</option>
                            <option <?php echo (isset($_GET['order']) && $_GET['order'] == 'post_views_count') ? 'selected' : ''; ?> value="<?php echo add_query_arg(array('order' => 'post_views_count'), $current_page); ?>">پربازدید</option>
                        </select>
                    </div>
                </div>
                <?php } ?>

                <div class="archive_article mt-md-2 mt-3">
                    <div class="row">

                        <?php

                        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                        $order = 'DESC';
                        $orderby = 'publish_date';

                        if (isset($_GET['order']) && $_GET['order'] == 'post_views_count') {
                            $meta_key = 'post_views_count';
                            $order = false;
                            $orderby = 'meta_value_num';
                        }
                        if (isset($_GET['order']) && $_GET['order'] == 'ASC') {
                            $order = 'ASC';
                        }
                        if (isset($_GET['order']) && $_GET['order'] == 'DESC') {
                            $order = 'DESC';
                        }
                        // the query
                        $comment_query = new WP_Query(array(
                            'post_type' => 'post',
                            'paged' => $paged,
                            'meta_key' => $meta_key,
                            'orderby' => $orderby,
                            'order' => $order,
                            'post_per_page' => '12',
                        )); ?>
                        <?php if ($comment_query->have_posts()) : ?>
                            <?php while ($comment_query->have_posts()) : $comment_query->the_post(); ?>
                                <div class="col-md-3 col-sm-6 col-12">
                                    <div class="box">
                                        <div class="image">
                                            <div class="release_date"><a href="" class="view_deta"><?php the_time('j F Y') ?></a></div>
                                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('articlethumb') ?></a></div>
                                        <div class="content">
                                            <a class="title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                            <div class="cap"><?php echo get_the_excerpt() ?></div>
                                            <div class="flex">
                                                <div class="cat_widget"><a href="<?php the_category( ' ، ' , ' ','' ); ?>"</a></div>
                                                <a class="arrow_icon" href="<?php the_permalink(); ?>"><i class="fa fa-arrow-left"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile;
                        else : ?>
                            <p><?php esc_html_e('متاسفانه محتوایی یافت نشد'); ?></p>
                        <?php endif; ?>
                    </div>

                </div>
                <div class="pagination_archive">
                    <?php echo paginate_links( array(
                            'base'               => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                            'prev_text'          => __( 'صفحه قبلی'),
                            'next_text'          => __( 'صفحه بعدی' ),
                            'format'             => '?page=%#%' ,
                            'total'              => $comment_query->max_num_pages,
                            'current'            => max( 1, get_query_var('paged') ),
                            'aria_current'       => 'page',
                            'show_all'           => false,
                            'prev_next'          => true,
                            'add_fragment'       => '',
                            'end_size'           => 2,
                            'mid_size'           => 2,
                            'add_args'           => array(),
                            'before_page_number' => '',
                            'after_page_number'  => '',

                        )
                    ); ?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<!--</div>-->
<!--</div>-->
<?php get_footer() ?>