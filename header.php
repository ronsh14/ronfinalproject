<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header" style="background-color:rgb(13, 35, 77); padding: 25px 0;">
    <div class="container" style="max-width: 1200px; margin: auto; display: flex; justify-content: space-between; align-items: center; padding: 0 20px;">
        
        <!-- Site Title or Logo -->
        <div class="site-branding">
            <a href="<?php echo esc_url(home_url('/')); ?>" style="color: white; font-size: 24px; font-weight: bold; text-decoration: none;">
                <?php bloginfo('name'); ?>
            </a>
        </div>

        <!-- Hardcoded Menu -->
       <nav class="main-navigation">
    <ul class="main-menu">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li><a href="<?php echo esc_url(home_url('/about-us')); ?>">About Us</a></li>
        <li><a href="<?php echo esc_url(home_url('/autoparts')); ?>">AutoParts</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
    </ul>
</nav>


    </div>
</header>
