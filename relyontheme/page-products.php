<?php
/**
 * Template Name: Products Page
 */
get_header('shop'); ?>

    <!-- ================================================
         HERO SLIDER
         ================================================ -->
    <section class="hero-slider">
        <div class="slider-wrapper">
            <!-- Slide 1 -->
            <div class="slide active" style="background: linear-gradient(135deg, #d4ecd4 0%, #c2e3c2 60%, #b0dab0 100%);">
                <div class="slide-inner">
                    <div class="slide-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image.png" alt="Cold Water Original">
                    </div>
                    <div class="slide-text">
                        <p class="slide-subtitle">Liquid Detergent</p>
                        <h1 class="slide-title">COLD WATER<br>ORIGINAL</h1>
                        <p class="slide-flavor">Floral Fragrance</p>
                        <p class="slide-desc">Discover the power of our cold water original formula. Tough on stains, gentle on fabrics.</p>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="slide" style="background: linear-gradient(135deg, #ede0f8 0%, #dcc8f5 60%, #c9b0f0 100%);">
                <div class="slide-inner">
                    <div class="slide-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/product-1.png" alt="Front Load Original">
                    </div>
                    <div class="slide-text">
                        <p class="slide-subtitle">Liquid Detergent</p>
                        <h1 class="slide-title">FRONT LOAD<br>ORIGINAL</h1>
                        <p class="slide-flavor">Lavender Fragrance</p>
                        <p class="slide-desc">Premium cleaning performance for front-load machines. Keeps whites bright and colors vivid.</p>
                    </div>
                </div>
            </div>
        </div>
        <button class="slider-arrow prev" id="sliderPrev"><i class="fas fa-chevron-left"></i></button>
        <button class="slider-arrow next" id="sliderNext"><i class="fas fa-chevron-right"></i></button>
        <div class="slider-dots" id="sliderDots">
            <button class="dot active" data-index="0"></button>
            <button class="dot" data-index="1"></button>
        </div>
    </section>

    <!-- ================================================
         HORIZONTAL PRODUCT CARDS — 4 x 2 GRID
         ================================================ -->
    <section class="h-products-section">
        <div class="h-product-grid">
            <?php
            $h_products = [
                ['name' => 'Front Load<br>Liquid Detergent', 'bg' => '#004d40', 'img' => 'product-1.png', 'price' => '875', 'old' => '1,749'],
                ['name' => 'Natural Dishwashing<br>Liquid', 'bg' => '#c5c18a', 'img' => 'product-2.png', 'price' => '133', 'old' => '265'],
                ['name' => 'Front Load<br>Liquid Detergent', 'bg' => '#004d40', 'img' => 'product-3.png', 'price' => '293', 'old' => '585'],
                ['name' => 'Hand Wash-Natural<br>&amp; Skin-Friendly', 'bg' => '#c5c18a', 'img' => 'image.png', 'price' => '133', 'old' => '265'],
                ['name' => 'Front Load<br>Liquid Detergent', 'bg' => '#004d40', 'img' => 'product-1.png', 'price' => '875', 'old' => '1,749'],
                ['name' => 'Natural Dishwashing<br>Liquid', 'bg' => '#c5c18a', 'img' => 'product-2.png', 'price' => '133', 'old' => '265'],
                ['name' => 'Front Load<br>Liquid Detergent', 'bg' => '#004d40', 'img' => 'product-3.png', 'price' => '293', 'old' => '585'],
                ['name' => 'Hand Wash-Natural<br>&amp; Skin-Friendly', 'bg' => '#c5c18a', 'img' => 'image.png', 'price' => '133', 'old' => '265'],
            ];
            foreach ($h_products as $prod) : ?>
                <div class="h-product-card">
                    <div class="h-card-header" style="background: <?php echo $prod['bg']; ?>;">
                        <div class="h-card-title-group">
                            <div class="h-card-name"><?php echo $prod['name']; ?></div>
                            <div class="h-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                        <div class="h-card-thumb"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/<?php echo $prod['img']; ?>" alt="<?php echo strip_tags($prod['name']); ?>"></div>
                    </div>
                    <div class="h-card-body">
                        <div class="h-price">Rs. <?php echo $prod['price']; ?> <span class="h-old-price">Rs. <?php echo $prod['old']; ?></span> <span class="h-disc">50% off</span></div>
                        <div class="h-sizes">
                            <div class="h-size active"><b>5</b><span>Liters</span></div>
                            <div class="h-size"><b>2</b><span>Liters</span></div>
                            <div class="h-size"><span>900ml</span></div>
                        </div>
                        <button class="h-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ================================================
         PRODUCT CAROUSEL
         ================================================ -->
    <section class="product-carousel-section">
        <div class="carousel-track-wrapper">
            <div class="carousel-track" id="carouselTrack">
                <?php
                $carousel_items = [
                    ['img' => 'hand-soap.png', 'name' => 'Hand Wash'],
                    ['img' => 'bleach.png', 'name' => 'Bleach'],
                    ['img' => 'liquid-detergent.png', 'name' => 'Liquid Detergents'],
                    ['img' => 'house-cleaner-all-purpose.png', 'name' => 'House Cleaner'],
                    ['img' => 'powder-detergent.png', 'name' => 'Powder Detergents'],
                    ['img' => 'dish-soap.png', 'name' => 'Dish Soap'],
                    ['img' => 'softener.png', 'name' => 'Softener'],
                    ['img' => 'scent-boosters.png', 'name' => 'Stain Remover'],
                    ['img' => 'scent-boosters.png', 'name' => 'Scent Boosters'],
                ];
                foreach ($carousel_items as $item) : ?>
                    <div class="carousel-item">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/<?php echo $item['img']; ?>" alt="<?php echo $item['name']; ?>">
                        <p><?php echo $item['name']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-btn prev" id="carouselPrev"><i class="fas fa-chevron-left"></i></button>
            <button class="carousel-btn next" id="carouselNext"><i class="fas fa-chevron-right"></i></button>
        </div>
        <p class="carousel-caption">Powder Detergents</p>
    </section>

    <!-- Expo Section -->
    <section class="expo-section">
        <div class="container">
            <h2 class="expo-title">Rasrin at SWAK Kerala Retail Expo 2022</h2>
            <div class="expo-content">
                <div class="expo-text">
                    <p>Showcasing innovative cleaning solutions that define the future of home hygiene. Our presentation highlighted the perfect balance between nature and science.</p>
                </div>
                <div class="expo-video">
                    <div class="video-thumb">
                        <div class="yt-thumb-inner">
                            <div class="swak-badge">SWAK<br><span>EXPO</span></div>
                            <div class="yt-title-text">RASRIN PRESENTATION</div>
                            <a href="#" class="yt-watch-btn"><i class="fab fa-youtube"></i> Watch on YouTube</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Flooring Comparison -->
    <section class="comparison-section">
        <div class="comparison-container">
            <div class="comparison-image-box">
                <div class="image-left"></div>
                <div class="image-right"></div>
            </div>
            <div class="comparison-overlay">
                <div class="product-boxes">
                    <div class="p-box black">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/left.png" alt="Granite Cleaner">
                        <span>Granite Cleaner</span>
                    </div>
                    <div class="p-box">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/right.png" alt="Marble Cleaner">
                        <span>Marble & Tiles Cleaner</span>
                    </div>
                </div>
            </div>
            <div class="slider-bar"><div class="slider-handle"><i class="fas fa-chevron-left"></i><i class="fas fa-chevron-right"></i></div></div>
            <div class="comparison-text">
                <h2>MAKE YOUR FLOORING SHINE BRIGHT LIKE NEW</h2>
                <p>Keep your home flooring clean & shinning</p>
                <a href="#" class="btn-shop-now">SHOP NOW</a>
            </div>
        </div>
    </section>

   <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2>Happy Customers</h2>
            <div class="testimonial-grid">
                <!-- Testimonial 1 -->
                <div class="testimonial-card">
                    <span class="t-author">Swathylakshmi</span>
                    <div class="t-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                            class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <span class="t-title">Superior care for high-quality fabrics.</span>
                    <p class="t-content">"As someone who invests in premium clothing, I'm selective about what touches
                        my garments. Mugionline offers the gentle yet powerful cleanse I need. It preserves color,
                        protects delicate materials, and leaves no residue. This detergent truly matches the standard of
                        the wardrobe I take pride in."</p>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card">
                    <span class="t-author">Aiysha</span>
                    <div class="t-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                            class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <span class="t-title">Worth every drop</span>
                    <p class="t-content">"What sets Mugionline apart is its attention to detail. From the elegant scent
                        to the impressive stain removal, everything about it feels thoughtfully crafted. A small amount
                        goes a long way, making the product not just luxurious but efficient. It's easily the best
                        detergent I've used."</p>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card">
                    <span class="t-author">Beryl Robert</span>
                    <div class="t-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                            class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <span class="t-title">A detergent that truly feels luxurious.</span>
                    <p class="t-content">"I never thought a laundry product could elevate my routine, but Mugionline
                        Liquid Detergent exceeded my expectations. The fragrance is refined, the texture is smooth, and
                        the cleaning performance is exceptional. My clothes come out looking brighter, feeling softer,
                        and smelling wonderfully fresh. It's a premium experience in every wash."</p>
                </div>
            </div>
        </div>
    </section>

    <script>
        (function() {
            /* Hero Slider */
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.dot');
            let current = 0;
            function goTo(index) {
                slides[current].classList.remove('active');
                dots[current].classList.remove('active');
                current = (index + slides.length) % slides.length;
                slides[current].classList.add('active');
                dots[current].classList.add('active');
            }
            document.getElementById('sliderPrev').addEventListener('click', () => goTo(current - 1));
            document.getElementById('sliderNext').addEventListener('click', () => goTo(current + 1));
            dots.forEach(dot => dot.addEventListener('click', () => goTo(parseInt(dot.dataset.index))));

            /* Carousel Logic */
            const track = document.getElementById('carouselTrack');
            const items = Array.from(track.querySelectorAll('.carousel-item'));
            items.forEach(item => {
                const clone1 = item.cloneNode(true);
                const clone2 = item.cloneNode(true);
                track.insertBefore(clone1, track.firstChild);
                track.appendChild(clone2);
            });
            const allItems = Array.from(track.querySelectorAll('.carousel-item'));
            function updateActive() {
                const center = track.scrollLeft + (track.offsetWidth / 2);
                let closest = null, min = Infinity;
                allItems.forEach(item => {
                    const dist = Math.abs(center - (item.offsetLeft + item.offsetWidth/2));
                    if(dist < min) { min = dist; closest = item; }
                });
                allItems.forEach(i => i.classList.remove('active'));
                if(closest) {
                    closest.classList.add('active');
                    const cap = document.querySelector('.carousel-caption');
                    const p = closest.querySelector('p');
                    if(cap && p) cap.innerText = p.innerText;
                }
                const total = track.scrollWidth, set = total/3;
                if(track.scrollLeft < 50) track.scrollLeft = set + 50;
                else if(track.scrollLeft > (total - track.offsetWidth - 50)) track.scrollLeft = set + (track.scrollLeft % set);
            }
            track.addEventListener('scroll', updateActive);
            setTimeout(() => { track.scrollLeft = track.scrollWidth/3; }, 100);
            document.getElementById('carouselNext').addEventListener('click', () => track.scrollBy({left: 200, behavior: 'smooth'}));
            document.getElementById('carouselPrev').addEventListener('click', () => track.scrollBy({left: -200, behavior: 'smooth'}));

            /* Comparison Slider */
            const slider = document.querySelector('.comparison-section');
            const handle = document.querySelector('.slider-bar');
            const imgLeft = document.querySelector('.image-left');
            if(slider && handle && imgLeft) {
                let isResizing = false;
                handle.addEventListener('mousedown', () => isResizing = true);
                window.addEventListener('mouseup', () => isResizing = false);
                window.addEventListener('mousemove', (e) => {
                    if(!isResizing) return;
                    const rect = slider.getBoundingClientRect();
                    let x = ((e.pageX - rect.left) / rect.width) * 100;
                    x = Math.max(0, Math.min(100, x));
                    handle.style.left = x + '%';
                    imgLeft.style.width = x + '%';
                });
            }
        })();
    </script>

<?php get_footer('shop'); ?>
