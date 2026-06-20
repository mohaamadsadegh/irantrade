<?php
 $args =  array(
    'post_id'=> get_the_ID(),
    'order' => 'DISC',
 );
 $comments_query = new WP_Comment_Query;
 $comments = $comments_query->query($args);
    var_dump($comment);
//  if($comment)