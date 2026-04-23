<?php get_header(); ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="promo-box">
                <h2>FLAT</h2>
                <div class="discount">50<span class="pct">%</span></div>
                <h2>OFF</h2>
                <div class="shop-now-wrapper">
                    <a href="<?php echo esc_url(home_url('/products')); ?>" class="shop-now">Shop Now</a>
                </div>
            </div>
            <div class="hero-image-wrapper">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-product.png" alt="Featured Product – RELY ON Fabric Conditioner">
            </div>
            <div class="hero-text">
                <h3>Luxury Care For<br>Every Fabric <span class="arrow">&raquo;</span></h3>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <h2 class="section-title">Explore our <span>Cleaning Service</span></h2>
            <div class="services-grid">
                <div class="service-item">
                    <div class="icon-circle">
                        <i class="fas fa-wine-glass-alt"></i>
                    </div>
                    <p>Dish &<br>Kitchen Care</p>
                </div>
                <div class="service-item">
                    <div class="icon-circle">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <p>Laundry &<br>Fabric Care</p>
                </div>
                <div class="service-item">
                    <div class="icon-circle">
                        <i class="fas fa-bath"></i>
                    </div>
                    <p>Bathroom &<br>Toilet Care</p>
                </div>
                <div class="service-item">
                    <div class="icon-circle">
                        <i class="fas fa-spray-can"></i>
                    </div>
                    <p>Cleaning<br>Accessories</p>
                </div>
                <div class="service-item">
                    <div class="icon-circle">
                        <i class="fas fa-broom"></i>
                    </div>
                    <p>Floor &<br>Surface Care</p>
                </div>
                <div class="service-item">
                    <div class="icon-circle">
                        <i class="fas fa-hands-bubbles"></i>
                    </div>
                    <p>Hand Washes</p>
                </div>
                <div class="service-item">
                    <div class="icon-circle">
                        <i class="fas fa-water"></i>
                    </div>
                    <p>Delicate<br>Surfaces</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="product-grid">
                <!-- Product 1 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product-1.png" alt="Front Load Liquid Detergent">
                    </div>
                    <div class="product-info">
                        <div class="rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span>225 reviews</span>
                        </div>
                        <h4>Front Load Liquid Detergent –<br>Lavender - 5 Litres</h4>
                        <div class="price">
                            Rs. 875 <span class="old-price">Rs. 1,749</span> <span class="discount-label">50% off</span>
                        </div>
                        <div class="size-options">
                            <div class="size-pill circle active"><span>5</span><span>Litres</span></div>
                            <div class="size-pill circle disabled"><span>3</span><span>Litres</span></div>
                            <div class="size-pill circle"><span>2</span><span>Litres</span></div>
                            <div class="size-pill">900ml</div>
                        </div>
                        <button class="add-to-cart"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product-2.png" alt="Natural Dishwashing Liquid">
                    </div>
                    <div class="product-info">
                        <div class="rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span>376 reviews</span>
                        </div>
                        <h4>Natural Dishwashing Liquid –<br>Lime - 750ml</h4>
                        <div class="price">
                            Rs. 133 <span class="old-price">Rs. 265</span> <span class="discount-label">50% off</span>
                        </div>
                        <div class="size-options">
                            <div class="size-pill active">750ml</div>
                            <div class="size-pill circle"><span>2</span><span>Litres</span></div>
                            <div class="size-pill circle"><span>3</span><span>Litres</span></div>
                            <div class="size-pill circle"><span>5</span><span>Litres</span></div>
                        </div>
                        <button class="add-to-cart"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product-3.png" alt="Front Load Liquid Detergent">
                    </div>
                    <div class="product-info">
                        <div class="rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span>334 reviews</span>
                        </div>
                        <h4>Front Load Liquid Detergent –<br>Lavender - 2 Litres</h4>
                        <div class="price">
                            Rs. 293 <span class="old-price">Rs. 585</span> <span class="discount-label">50% off</span>
                        </div>
                        <div class="size-options">
                            <div class="size-pill circle active"><span>2</span><span>Litres</span></div>
                            <div class="size-pill circle"><span>3</span><span>Litres</span></div>
                            <div class="size-pill circle"><span>5</span><span>Litres</span></div>
                            <div class="size-pill">900ml</div>
                        </div>
                        <button class="add-to-cart"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image.png" alt="Hand Wash">
                    </div>
                    <div class="product-info">
                        <div class="rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <span>469 reviews</span>
                        </div>
                        <h4>Hand Wash – Natural & Skin-Friendly - Lavender - 500ml</h4>
                        <div class="price">
                            Rs. 133 <span class="old-price">Rs. 265</span> <span class="discount-label">50% off</span>
                        </div>
                        <div class="size-options">
                            <div class="size-pill active">500ml</div>
                            <div class="size-pill">2 Litres</div>
                            <div class="size-pill">5 Litres</div>
                        </div>
                        <button class="add-to-cart"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Banner -->
    <section class="video-banner">
        <div class="play-overlay"><div class="play-btn"><i class="fas fa-play"></i></div></div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/video-banner.png" alt="Cleaning Professional">
    </section>

    <!-- Info Sections -->
    <section class="info-section">
        <div class="container">
            <div class="info-grid">
                <div class="info-card coconut">
                    <div class="info-content">
                        <h3>The Power of Coconut</h3>
                        <p>Discover the natural cleaning power of coconut-based surfactants. Gentle on your skin and the environment, yet tough on stains and grease.</p>
                    </div>
                    <div class="info-image coconut-img-wrapper">
                        <div class="dashed-circle">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/coconut.svg" alt="Coconut">
                        </div>
                    </div>
                </div>

                <div class="info-card about">
                    <div class="info-content">
                        <h3>Our Mission</h3>
                        <p>At RELY ON Essentials, we are dedicated to providing reliable cleaning and safety solutions that simplify your life and protect your home.</p>
                    </div>
                    <div class="info-image founder-img-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/founder.png" alt="Founder">
                        <div class="founder-box">
                            <strong>Simran Khara</strong>
                            <span>Founder at Koparo</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php get_footer(); ?>
