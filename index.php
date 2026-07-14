<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowCare - Skincare Store</title>

    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main>

    <!-- Hero Section Start -->
    <section class="hero">

        <div class="container">

            <div class="hero-content">

                <h1>Reveal Your Natural Glow</h1>

                <p>
                    Discover premium skincare products made with natural
                    ingredients for healthy, radiant, and beautiful skin.
                </p>

                <div class="hero-buttons">
                    <a href="products.php" class="btn shop-btn">Shop Now</a>
                    <a href="about.php" class="btn learn-btn">Learn More</a>
                </div>

            </div>

            <div class="hero-image">
                <img src="images/hero.png" alt="GlowCare Skincare">
            </div>

        </div>

    </section>
    <!-- Hero Section End -->

    <!-- Featured Categories Start -->
    <section class="categories">

        <div class="container">

            <div class="section-title">
                <h2>Shop By Category</h2>
                <p>Find the perfect skincare products for your daily routine.</p>
            </div>

            <div class="category-grid">

                <div class="category-card">
                    <img src="images/categories/cleanser.jpg" alt="Cleanser">
                    <h3>Cleanser</h3>
                </div>

                <div class="category-card">
                    <img src="images/categories/serum.jpg" alt="Serum">
                    <h3>Serum</h3>
                </div>

                <div class="category-card">
                    <img src="images/categories/moisturizer.jpg" alt="Moisturizer">
                    <h3>Moisturizer</h3>
                </div>

                <div class="category-card">
                    <img src="images/categories/sunscreen.jpg" alt="Sunscreen">
                    <h3>Sunscreen</h3>
                </div>

            </div>

        </div>

    </section>
    <!-- Featured Categories End -->

    <!-- Featured Products Start -->
    <section class="featured-products">

        <div class="container">

            <div class="section-title">
                <h2>Featured Products</h2>
                <p>Our best-selling skincare essentials.</p>
            </div>

            <div class="product-grid">

                <div class="product-card">
                    <img src="images/products/product1.jpg" alt="Vitamin C Serum">
                    <h3>Vitamin C Serum</h3>
                    <p class="price">₹799</p>
                    <a href="product.php" class="btn">View Details</a>
                </div>

                <div class="product-card">
                    <img src="images/products/product2.jpg" alt="Face Cleanser">
                    <h3>Face Cleanser</h3>
                    <p class="price">₹499</p>
                    <a href="product.php" class="btn">View Details</a>
                </div>

                <div class="product-card">
                    <img src="images/products/product3.jpg" alt="Moisturizer">
                    <h3>Moisturizer</h3>
                    <p class="price">₹699</p>
                    <a href="product.php" class="btn">View Details</a>
                </div>

                <div class="product-card">
                    <img src="images/products/product4.jpg" alt="Sunscreen SPF 50">
                    <h3>Sunscreen SPF 50</h3>
                    <p class="price">₹599</p>
                    <a href="product.php" class="btn">View Details</a>
                </div>

            </div>

        </div>

    </section>
    <!-- Featured Products End -->

    <!-- Why Choose Us Start -->
    <section class="why-choose-us">

        <div class="container">

            <div class="section-title">
                <h2>Why Choose GlowCare?</h2>
                <p>We are committed to providing the best skincare experience.</p>
            </div>

            <div class="features">

                <div class="feature-box">
                    <h3>🌿 Natural Ingredients</h3>
                    <p>Made with carefully selected natural ingredients for healthy skin.</p>
                </div>

                <div class="feature-box">
                    <h3>🚚 Free Shipping</h3>
                    <p>Free delivery on orders above ₹999 across India.</p>
                </div>

                <div class="feature-box">
                    <h3>✔ Dermatologist Tested</h3>
                    <p>All products are dermatologist tested for safety and quality.</p>
                </div>

                <div class="feature-box">
                    <h3>💳 Secure Payment</h3>
                    <p>Fast and secure payment with multiple payment options.</p>
                </div>

            </div>

        </div>

    </section>
    <!-- Why Choose Us End -->

    <!-- Customer Reviews Start -->
    <section class="testimonials">

        <div class="container">

            <div class="section-title">
                <h2>What Our Customers Say</h2>
                <p>Real reviews from our happy customers.</p>
            </div>

            <div class="testimonial-grid">

                <div class="testimonial-card">
                    <p>
                        "I've been using GlowCare products for 3 months, and my skin has never looked better!"
                    </p>
                    <h4>- Priya Patel</h4>
                </div>

                <div class="testimonial-card">
                    <p>
                        "The Vitamin C Serum is amazing. My skin feels fresh and glowing every day."
                    </p>
                    <h4>- Riya Shah</h4>
                </div>

                <div class="testimonial-card">
                    <p>
                        "Excellent quality products and super fast delivery. Highly recommended!"
                    </p>
                    <h4>- Neha Mehta</h4>
                </div>

            </div>

        </div>

    </section>
    <!-- Customer Reviews End -->

     <!-- Newsletter Section Start -->
    <section class="newsletter">

        <div class="container">

            <div class="newsletter-content">

                <h2>Subscribe to Our Newsletter</h2>

                <p>
                    Get the latest skincare tips, exclusive offers, and new product updates.
                </p>

                <form action="#" method="POST" class="newsletter-form">

                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email address"
                        required
                    >

                    <button type="submit" class="btn">
                        Subscribe
                    </button>

                </form>

            </div>

        </div>

    </section>
    <!-- Newsletter Section End -->
</main>

    <?php include 'includes/footer.php'; ?>

    <script src="js/script.js"></script>

</body>
</html>