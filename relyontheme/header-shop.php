<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="shop-header">
        <nav class="shop-nav">
            <div class="nav-left">
                <a href="#">About Us</a>
                <a href="#">Products</a>
                <a href="#">Sustainability</a>
                <a href="#">FAQ's</a>
                <a href="#">Contact</a>
            </div>

            <div class="nav-center">
                <div class="logo-circle">
                    <span class="rely">RELY</span><span class="on">ON</span>
                    <div class="essentials">ESSENTIALS</div>
                    <div class="subtext">Reliable Cleaning &amp; Safety Solutions</div>
                </div>
            </div>

            <div class="nav-right">
                <span class="follow-text">Follow us</span>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            </div>
        </nav>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="go-back-btn">Go Back</a>
    </header>
