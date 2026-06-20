<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $my_options = get_option( 'core' ); // prefix of framework?>
    <title><?php echo $my_options['title_site'];
        wp_title(' | '); ?></title>
    <?php wp_head(); ?>
</head>

<body <?php body_class() ?> >


