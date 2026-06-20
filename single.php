<?php get_header() ?>
<div class="container mt-2 ">
    <div class="breadcrumbs">
        <?php the_breadcrumb(); ?>
    </div>
    <div class="row mt-lg-5">
        <div class="col-md-3 col-12 order_sidbar">
            <div class="sidebar">
                <?php dynamic_sidebar('sidebarone'); ?>
            </div>
        </div>
        <div class="col-md-9 col-12 order_content">
            <div class="single_content">
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                        <?php gt_set_post_view(); ?>
                        <div class="title_page">
                            <h3><?php wp_title("") ?></h3>
                        </div>
                        <div class="top_content">
                            <div class="deta"><img src="<?php echo get_template_directory_uri() ?>/assets/img/Icon(14).svg" alt=""><?php the_time('j F Y') ?></div>
                            <div class="user_view_comint">
                                <div class="view"><img src="<?php echo get_template_directory_uri() ?>/assets/img/Icon(11).svg"></img> <?php comments_number('بدون دیدگاه', 'دیدگاه', '% دیدگاه'); ?></div>
                                <div class="comint"><img src="<?php echo get_template_directory_uri() ?>/assets/img/Icon(12).svg"></img><?php echo gt_get_post_view(); ?></div>
                                <div class="user"><img src="<?php echo get_template_directory_uri() ?>/assets/img/Icon(13).svg"></img><?php the_author() ?></div>
                            </div>
                        </div>
                        <div class="content mt-3">
                            <div class="image"><?php echo the_post_thumbnail("singlearticle") ?></div>
                            <div style="padding:20px; ">
                                <div class="paragrap">
                                    <?php the_content() ?>
                                </div>
                                <div class="categories"><span>دسته بندی: </span>
                                    <?php the_category(' ، '); ?>
                                </div>
                                <hr>
                                <div class="tag_share">
                                    <div class="tag">
                                        <span>برچسب ها :</span>
                                        <?php the_tags('', ' ') ?>
                                    </div>
                                    <div class="share ">
                                        <h6 title="دریافت لینک مقاله">اشتراک گذاری مقاله</h6>
                                        <span title="دریافت لینک مقاله" href="" class=""><img src="<?php echo get_template_directory_uri() ?>/assets/img/Vector(2).svg" alt=""></span>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="btn_group">
                            <div class="next_btn"><span><i class="fa fa-arrow-right"></i><?php next_post_link('%link', '%title', false, ' ', 'category'); ?>
                                </span></div>
                            <div class="pre_btn"><span><?php previous_post_link('%link', '%title', false, ' ', 'category'); ?><i class="fa fa-arrow-left"></i></span></div>
                        </div>
                    <?php endwhile;
                else : ?>
                    <p><?php esc_html_e('دوست عزیز متاسفانه موردی یافت نشد'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-3"></div>
        <div class="col-md-9 order-last">
            <div class="commint">
            <h3 class="title_commit">دیدگاه ها</h3> 
                <?php
             if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;
                ?>
            </div>
        </div>
    </div>
</div>
<?php get_footer() ?>