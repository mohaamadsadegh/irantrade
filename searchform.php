<div class="sidebar_search">
    <form method="get" action="<?php echo home_url('/'); ?>">
        <input type="text" placeholder="<?php echo esc_attr_x('جستجو...', 'placeholder') ?>" value="<?php echo get_search_query() ?>" name="s" value="">
        <a href="" class="icon_search"><i class="fa fa-search"></i></a>
    </form>
</div>
