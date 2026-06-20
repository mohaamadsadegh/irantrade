<?php if (have_comments()) {

    $args =  array(
        'post_id' => get_the_ID(),
        'order' => 'DISC',
    );
    $comments_query = new WP_Comment_Query;
    $comments = $comments_query->query($args);
    if ($comment) {
?>

        <div class='custom_comments'>
        <h3 class="title_commit">دیدگاه ها</h3>
            <ol class="wl_comments">
                <?php
                foreach ($comments as $comment) {
                    $avatar = get_avatar_url($comment->camment_author_email, array('size' => 20));
                ?>
                    <li>
                        <div class="image"><img src="<?php echo esc_url($avatar) ?>" alt="<?php echo $comment->comment_author ?>"></div>
                        <ins><?php $comment->comment_date ?></ins>
                        <span><?php echo $comment->comment_author ?></span>
                        <p><?php echo $comment->comment_content ?></p>
                    </li>
                <?php
                }
                ?>
            </ol>
        </div>
<?php

    }

}else{
    echo '<div class="frist_commint"><h4>اولین نفری باشید که در مورد این مقاله نظر ارسال می کنید</h4></div>';
}
?>


<?php
function custom_comment($comment, $args, $depth)
{

?>
    <li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
        <div id="comment-<?php comment_ID() ?>">

        <div class="d-md-flex justify-content-between">
            <div class="comment-author vcard">
                <div class="image"><?php echo get_avatar($comment->comment_author_email); ?></div>
                <div class="name_user"><?php echo get_comment_author_link() ?></div>
                <div class="deta_comment">
                    <div class="comment-meta commentmetadata">
                    <a class="comment-date" href="<?php echo get_comment_link($comment->comment_ID) ?>"><?php echo get_comment_date(); ?></a>
                    <?php edit_comment_link('Edit') ?>
                    </div>
                </div>
                </div>
            <div class="resend_commint">
            <div class="reply">
                <?php comment_reply_link(array('depth' => $depth, 'max_depth' => $args['max_depth'])) ?>
                <div class="reply_icon"><a class="fa fa-reply"></a></div>
            </div>
            </div>
        </div>
      

        <?php if ($comment->comment_approved == 0) { ?>
                <h6 class="send_admin_comment">کاربر گرامی دیدگاه شما در حال بررسی می باشد</h6>
            <?php } ?>


            <div class="comment-text">
                <?php comment_text(); ?>
            </div>

            
        </div>
    </li>
<?php
}
?>
    <ol class="comments" id="comments">
        <?php
        wp_list_comments(
            array(
                'style' => 'ol',
                'max_depth' => '5',
                'callback' => 'custom_comment'
            )
        );
        ?>
        <div class="nav-links">
            <div class="nav-previous">
                <?php previous_comments_link('Older Comments'); ?>
            </div>
            <div class="nav-next">
                <?php previous_comments_link('Newer Comments'); ?>
            </div>
        </div>
    </ol>
<div class="custom_form">
    <?php
    $user = wp_get_current_user();
    $commenter = wp_get_current_commenter();
    $req = get_option('require_name_email');
    $aria_req = ($req ? "aria-required='true'" : '');
?>

<?php
    $fields = array(
        'author' => '<div class="comment-form-author">' .
            ($req ? '<span class="required">*</span>' : '') .
            '<input placeholder="نام" id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) .
            '" size=""' . $aria_req . ' /></div>',
        'email' =>
        '<div class="comment-form-email"> ' .
            ($req ? '<span class="required">*</span>' : '') .
            '<input placeholder="ایمیل" id="email" name="email" type="text" value="' . esc_attr($commenter['comment_author_email']) .
            '" size=""' . $aria_req . ' /></div>',
    );

?>
<div class="formr">
<?php

    $args = array(
        'fields' => apply_filters('comment_form_default_fields', $fields),
        'id_submit' => 'submit',
        'class_submit' => 'submit',
        'name_submit' => 'submit',
        'id_form' => 'commentform',
        'class_form' => 'comment-form',
        'title_reply' => __('<h3 class="title_commit">فرم دیدگاه</h3>'),
        'title_reply_to' => __(' در حال پاسخ دادن به کامنت %s'),
        'cancel_reply_link' => __('لغو ارسال '),
        'label_submit' => __('ارسال دیدگاه'),
        'format' => 'html5',
        'comment_field' => '<div class="comment-form-comment"><textarea id="comment" name="comment" aria-required="true" placeholder="متن شما"></textarea></div>',
       
    );
    comment_form($args)
    ?>
</div>

</div>