<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>


    <link rel="stylesheet" href="<?php bloginfo('template_url') ?>/dist/styles/main.css">
    


    <script>
        iconsPath = '<?php bloginfo('template_url') ?>/dist/';
    </script>

    <script src="<?php bloginfo('template_url') ?>/dist/scripts/main.js" defer></script>

</head>
<body <?php body_class(); ?>>
    
    <header class="header">
        <div class="wrapper">

            <a href="<?php bloginfo('url'); ?>" class="logo">
                <svg class="icon icon--md icon--stroke">
                    <use xlink:href="#icon-logo"></use>
                </svg>
                <?php bloginfo('name'); ?>
            </a>
            
            <?php wp_nav_menu(array(
                'theme_location' => 'menu_principal',
                'container_class'=> '',  
                'container' => 'nav',
                'menu_class'=> 'nav__menu',
            )); ?>
        </div>
    </header>