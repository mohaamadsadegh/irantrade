<div class="sidebar">
        <?php dynamic_sidebar('sidebarone');
        $options = get_option( 'core' ); // unique id of the framework
        ?>

    <?php if($options ['opt-switcher-1']){  ?>
        <div class="advertising_baner">
            <img src="<?php echo $options['opt-background-2']['background-image']['url'] ?>" alt="">
            <p class="ide"><?php  echo $options['opt-text_ide']; ?></p>

        </div>

    <?php } ?>
    </div>
