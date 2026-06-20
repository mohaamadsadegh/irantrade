<?php
/**
 * post-type-archive-vide
 *
 * @package
 */
get_header(); ?>
<div class="container mt-2">
    <div class="breadcrumbs">
        <?php the_breadcrumb(); ?>
    </div>
    <div class="row mt-5">
        <div class="col-12">
            <div class="d-md-flex d-block justify-content-between">
                <div class="title_page">
                    <h3><?php wp_title("") ?></h3>
                </div>

                    <div class="filtering">
                    
                        <span>دسته بندی:</span>
<!--                        <select name="" onchange="location = this.value;">-->
<!--                            <option --><?php //echo (isset($_GET['order']) && $_GET['order'] == 'DESC') ? 'selected' : ''; ?><!-- value="--><?php //echo add_query_arg(array('order' => 'DESC'), $current_page); ?><!--">جدیدترین</option>-->
<!--                            <option --><?php //echo (isset($_GET['order']) && $_GET['order'] == 'ASC') ? 'selected' : ''; ?><!-- value="--><?php //echo add_query_arg(array('order' => 'ASC'), $current_page); ?><!--">قدیمی ترین</option>-->
<!--                            <option --><?php //echo (isset($_GET['order']) && $_GET['order'] == 'post_views_count') ? 'selected' : ''; ?><!-- value="--><?php //echo add_query_arg(array('order' => 'post_views_count'), $current_page); ?><!--">پربازدید</option>-->
<!--                        </select>-->
                    </div>
            </div>
   
        </div>
        <div class="archive_video mt-md-1 mt-2">
            <div class="row">
                <?php
                // the query
                $video_query = new WP_Query(array(
                    'post_type' => 'video',
                    'post_per_page' => '12',
                )); ?>
                <?php if ($video_query->have_posts()) : ?>
                    <?php while ($video_query->have_posts()) : $video_query->the_post(); ?>
                <div class="video_box  col-12  col-md-4">
                    <?php the_content(); ?>
                    <a href="<?= the_permalink() ?>">d</a>
                </div>
               
                <?php endwhile;
                else : ?>
                    <p><?php esc_html_e('متاسفانه محتوایی یافت نشد'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="pagination_archive">
            <?php echo paginate_links(
                array(
                    'base'               => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                    'prev_text'          => __('صفحه قبلی'),
                    'next_text'          => __('صفحه بعدی'),
                    'format'             => '?page=%#%',
                    'total'              => $video_query->max_num_pages,
                    'current'            => max(1, get_query_var('paged')),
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
</div>
</div>

<?php get_footer(); ?>