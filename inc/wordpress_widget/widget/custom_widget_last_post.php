<?php
function hstngr_register_widget()
{
    register_widget('custom_widget');
}

add_action('widgets_init', 'hstngr_register_widget');

class custom_widget extends WP_Widget
{
    function __construct()
    {
        parent::__construct(
            // widget ID
            'custom_widget',
            // widget name
            __('ویجت اختصاصی اخرین مقالات', ' custom_widget_domain'),
            // widget description
            array(
                'description' => __('نمایش اخرین مقالات', 'custom_widget_domain'),
            )
        );
    }
  

  
    public function widget($args, $instance)
    {
        ?>
        <div class="recent_articles">
        <div class="latest_articles">
        
    <?php 
        if (!isset($args['widget_id'])) {
            $args['widget_id'] = $this->id;
        }

        $default_title = __('Recent Posts');
        $title         = (!empty($instance['title'])) ? $instance['title'] : $default_title;

        /** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
        $title = apply_filters('widget_title', $title, $instance, $this->id_base);

        $number = (!empty($instance['number'])) ? absint($instance['number']) : 5;
        if (!$number) {
            $number = 5;
        }
        $show_date = isset($instance['show_date']) ? $instance['show_date'] : false;
        $show_image = isset($instance['show_image']) ? $instance['show_image'] : false;
        $r = new WP_Query(

            apply_filters(
                'widget_posts_args',
                array(
                    'posts_per_page'      => $number,
                    'no_found_rows'       => true,
                    'post_status'         => 'publish',
                    'ignore_sticky_posts' => true,
                ),
                $instance
            )
        );

        if (!$r->have_posts()) {
            return;
        }
?>

        <?php echo $args['before_widget']; ?>

        <?php
        if ($title) {
            echo $args['before_title'] . $title . $args['after_title'];
        }

        $format = current_theme_supports('html5', 'navigation-widgets') ? 'html5' : 'xhtml';

        /** This filter is documented in wp-includes/widgets/class-wp-nav-menu-widget.php */
        $format = apply_filters('navigation_widgets_format', $format);

        if ('html5' === $format) {
            // The title may be filtered: Strip out HTML and make sure the aria-label is never empty.
            $title      = trim(strip_tags($title));
            $aria_label = $title ? $title : $default_title;
            echo '<nav aria-label="' . esc_attr($aria_label) . '">';
        }
        echo '<svg " width="36" height="5" viewBox="0 0 36 5" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M1 1C1 1 3.19583 4.00338 5.20369 4C7.20684 3.99663 7.38945 1.00337 9.3926 1C11.4005 0.996622 11.5884 4 13.5963 4C15.6042 4 15.7921 0.996618 17.8 1C19.8031 1.00337 19.9858 3.99663 21.9889 4C23.9968 4.00338 24.1847 0.999998 26.1926 1C28.2005 1 28.3884 4 30.3963 4C32.4042 4 34.6 1 34.6 1" stroke="#28B992" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
         ';
         echo '</svg>';
        ?>

        <ul >
            <?php foreach ($r->posts as $recent_post) : ?>
                <?php
                $post_title   = get_the_title($recent_post->ID);
                $title        = (!empty($post_title)) ? $post_title : __('(no title)');
                $aria_current = '';

                if (get_queried_object_id() === $recent_post->ID) {
                    $aria_current = ' aria-current="page"';
                }
                ?>
                <div class="box">
                <?php if ($show_image) : ?>
                <div class="image">
                <img src="<?php echo get_the_post_thumbnail_url($recent_post->ID); ?>">
                </div>
                <?php endif; ?>
                <div class="content">
                    <a class="title" href="<?php the_permalink($recent_post->ID); ?>" <?php echo $aria_current; ?>><?php echo $title; ?></a>
                    <?php if ($show_date) : ?>
                        <p class="date"><?php echo get_the_time(); ?></p>
                    <?php endif; ?>
                    </div>
                    </div>
            <?php endforeach; ?>
                    </ul>
        </div>
    </div>
    
        <?php
        if ('html5' === $format) {
            echo '</nav>';
        }
   
        echo $args['after_widget'];
    }



    public function form($instance)
    {
        $title     = isset($instance['title']) ? esc_attr($instance['title']) : '';
        $number    = isset($instance['number']) ? absint($instance['number']) : 5;
        $show_date = isset($instance['show_date']) ? (bool) $instance['show_date'] : false;
        $show_image = isset($instance['show_image']) ? $instance['show_image'] : false;
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo $title; ?>" />
        </p>

        <p>
            <label for="<?php echo $this->get_field_id('number'); ?>"><?php _e('Number of posts to show:'); ?></label>
            <input class="tiny-text" id="<?php echo $this->get_field_id('number'); ?>" name="<?php echo $this->get_field_name('number'); ?>" type="number" step="1" min="1" value="<?php echo $number; ?>" size="3" />
        </p>

        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_date); ?> id="<?php echo $this->get_field_id('show_date'); ?>" name="<?php echo $this->get_field_name('show_date'); ?>" />
            <label for="<?php echo $this->get_field_id('show_date'); ?>"><?php _e('Display post date?'); ?></label>
        </p>
        <p>
            <input class="checkbox" type="checkbox" <?php checked($show_image); ?> id="<?php echo $this->get_field_id('show_image'); ?>" name="<?php echo $this->get_field_name('show_image'); ?>" />
            <label for="<?php echo $this->get_field_id('show_image'); ?>"><?php _e('Display post image?'); ?></label>
        </p>
<?php
    }
}
