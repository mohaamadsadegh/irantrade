<?php
/*
    Template
    Name: category
     */
?>
<?php get_header() ?>
<div class="container mt-2">
    <div class="breadcrumbs">
        <?php the_breadcrumb(); ?>
    </div>
    <div class="row mt-5">
        <div class="col-md-3 col-12">
            <div class="sidebar">
                <?php dynamic_sidebar('sidebarone'); ?>
                <div class="advertising_baner">
                <img src="<?php echo get_template_directory_uri() ?>./assets/img/Rectangle 75.png" alt="">
                <p class="ide">محل تبلیغات شما</p>
            </div>
            </div>
        </div>


        <div class="col-md-9 col-12">
            <div class="d-md-flex d-block align-items-center justify-content-between">
                <div class="title_page">
                    <h3><?php single_cat_title(); ?></h3>
                   </div>
            </div>

        <div class="archive_article mt-md-2 mt-3">
            <div class="row">
       
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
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
                    'base'         => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                    'prev_text'          => __( 'صفحه قبلی'),
                    'next_text'          => __( 'صفحه بعدی' ),
                )
                ); ?>
        </div>
        </div>
    </div>
</div>
</div>
</div>
<?php get_footer() ?>