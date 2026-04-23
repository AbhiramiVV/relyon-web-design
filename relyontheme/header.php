<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="contact-info">
                <span><span class="tb-icon phone-icon"><i class="fas fa-phone"></i></span> (406) 555-0120</span>
                <span><span class="tb-icon mail-icon"><i class="fas fa-envelope"></i></span>
                    relyonessentials@gmail.com</span>
            </div>
            <div class="social-links">
                <a href="#" aria-label="Facebook" class="soc-circle soc-fb"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter" class="soc-circle soc-tw"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Pinterest" class="soc-circle soc-pi"><i class="fab fa-pinterest-p"></i></a>
                <a href="#" aria-label="Instagram" class="soc-circle soc-ig"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="YouTube" class="soc-circle soc-yt"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-badge.svg" alt="<?php bloginfo('name'); ?>" class="logo-badge-img">
                </a>
            </div>
            <nav>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                    <li><a href="#">Categories <i class="fas fa-chevron-down"></i></a></li>
                    <li><a href="<?php echo esc_url(home_url('/products')); ?>">New Launches</a></li>
                    <li><a href="<?php echo esc_url(home_url('/products')); ?>">Services</a></li>
                    <li><a href="#">Projects</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </nav>
            <div class="header-icons">
                <i class="fas fa-search"></i>
                <i class="fas fa-user"></i>
                <i class="fas fa-shopping-cart"></i>
                <button class="menu-toggle" aria-label="Toggle menu"><i class="fas fa-bars"></i></button>
            </div>
        </div>
    </header>
