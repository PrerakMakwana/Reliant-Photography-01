<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>
        RELIANT PHOTOGRAPHY
    </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="./style.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&amp;family=Playfair+Display:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
</head>

<!-- Navigation -->
<nav id="navbar">
    <a class="logo" href="#home">
        <img alt="Logo" id="navbarLogo" loading="lazy" src="Logo01.png" />
        <span class="logo-text">
            RELIANT
            <br />
            <span class="logo-p">P</span>HOTOGRAPHY</span>
    </a>
    <div class="nav-links" id="navLinks">
        <a href="#home">
            Home
        </a>
        <a href="#gallery">
            Portfolio
        </a>
        <a href="#services">
            Services
        </a>
        <a href="#testimonials">
            Reviews
        </a>
        <a href="#contact">
            Contact
        </a>
        <a href="#about">
            About
        </a>
    </div>
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars">
        </i>
    </div>
</nav>
<!-- Hero Section -->
<section id="home">
    <img alt="" class="hero-image" loading="lazy" src="./Photos/MY.webp" />
    <div class="hero-overlay">
    </div>
    <div class="hero-content">
        <h1>
            Provide Best Photography Services
        </h1>
        <p>
            Premium photography services that transform moments into timeless art. Specializing in weddings,
            portraits, and commercial photography.
        </p>
        <a class="cta-button" href="#contact">
            Book a Session
        </a>
    </div>
    <a class="scroll-down" href="#gallery">
        <i class="fas fa-chevron-down">
        </i>
    </a>
</section>
<!-- Portfolio Section -->
<section id="gallery">
    <div class="section-header">
        <h2>
            Our Portfolio
        </h2>
        <p>
            &ldquo;A Repository Of creativity.&rdquo;
        </p>
    </div>
    <div class="portfolio-nav">
        <button class="filter-btn active" data-filter="all">
            All
        </button>
        <button class="filter-btn" data-filter="wedding">
            Wedding
        </button>
        <button class="filter-btn" data-filter="pre-wedding">
            Pre-Wedding
        </button>
        <button class="filter-btn" data-filter="engagement">
            Engagement
        </button>
        <button class="filter-btn" data-filter="maternity">
            Maternity
        </button>
        <button class="filter-btn" data-filter="interior">
            Interior
        </button>
        <button class="filter-btn" data-filter="fashion">
            Fashion
        </button>
        <button class="filter-btn" data-filter="product">
            Product
        </button>
        <button class="filter-btn" data-filter="jewellery">
            Jewellery
        </button>
    </div>
    <div class="gallery-grid all-grid">
        <!-- Only these 6 images will show in the All section -->
        <div class="gallery-item">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP1.webp" />
            <div class="gallery-caption">
                <h3>
                    Santosh &amp; Priya
                </h3>
                <p>
                    Wedding
                </p>
            </div>
        </div>
        <div class="gallery-item">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/4.webp" />
            <div class="gallery-caption">
                <h3>
                    Yash &amp; Bhaviya
                </h3>
                <p>
                    Pre-Wedding
                </p>
            </div>
        </div>
        <div class="gallery-item">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/1.webp" />
            <div class="gallery-caption">
                <h3>
                    Ashwin &amp; Pooja
                </h3>
                <p>
                    Engagement
                </p>
            </div>
        </div>
        <div class="gallery-item">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/1.webp" />
            <div class="gallery-caption">
                <h3>
                    Chintan &amp; Priya
                </h3>
                <p>
                    Maternity
                </p>
            </div>
        </div>
        <div class="gallery-item">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/2.webp" />
            <div class="gallery-caption">
                <h3>
                    Classic vibes
                </h3>
                <p>
                    Interior
                </p>
            </div>
        </div>
        <div class="gallery-item">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/2.webp" />
            <div class="gallery-caption">
                <h3>
                    Fashion in focus
                </h3>
                <p>
                    Fashion
                </p>
            </div>
        </div>
        <div class="gallery-item">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/1.webp" />
            <div class="gallery-caption">
                <h3>
                    Focus On Product
                </h3>
                <p>
                    Product
                </p>
            </div>
        </div>
        <div class="gallery-item">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/6.webp" />
            <div class="gallery-caption">
                <h3>
                    Beauty in every detail
                </h3>
                <p>
                    Jewellery
                </p>
            </div>
        </div>
    </div>
    <!-- Wedding -->
    <div class="gallery-grid wedding-grid" style="display: none;">
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP1.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP02.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP2.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP3.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP4.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP6.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP8.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP9.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP10.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP11.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP12.webp" />
        </div>
        <div class="gallery-item" data-category="wedding">
            <img alt="Wedding Photography" loading="lazy" src="./Photos/Wedding/WP13.webp" />
        </div>
    </div>
    <!-- Pre-Wedding Images -->
    <div class="gallery-grid pre-wedding-grid" style="display: none;">
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/1.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/2.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/3.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/4.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/5.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/6.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/7.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/8.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/9.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/10.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/11.webp" />
        </div>
        <div class="gallery-item" data-category="pre-wedding">
            <img alt="Pre-Wedding Photography" loading="lazy" src="./Photos/Pre-wedding/13.webp" />
        </div>
    </div>
    <!-- Engagement Images -->
    <div class="gallery-grid engagement-grid" style="display: none;">
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/1.webp" />
        </div>
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/2.webp" />
        </div>
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/3.webp" />
        </div>
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/4.webp" />
        </div>
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/5.webp" />
        </div>
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/6.webp" />
        </div>
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/7.webp" />
        </div>
        <div class="gallery-item" data-category="engagement">
            <img alt="Engagement Photography" loading="lazy" src="./Photos/Engagement/8.webp" />
        </div>
    </div>
    <!-- Maternity Images -->
    <div class="gallery-grid maternity-grid" style="display: none;">
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/1.webp" />
        </div>
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/2.webp" />
        </div>
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/3.webp" />
        </div>
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/4.webp" />
        </div>
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/5.webp" />
        </div>
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/6.webp" />
        </div>
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/7.webp" />
        </div>
        <div class="gallery-item" data-category="maternity">
            <img alt="Maternity Photography" loading="lazy" src="./Photos/Maternity/8.webp" />
        </div>
    </div>
    <!-- Interior Images -->
    <div class="gallery-grid interior-grid" style="display: none;">
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/1.webp" />
        </div>
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/2.webp" />
        </div>
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/3.webp" />
        </div>
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/4.webp" />
        </div>
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/5.webp" />
        </div>
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/6.webp" />
        </div>
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/7.webp" />
        </div>
        <div class="gallery-item" data-category="interior">
            <img alt="Interior Photography" loading="lazy" src="./Photos/Interior/8.webp" />
        </div>
    </div>
    <!-- Fashion Images -->
    <div class="gallery-grid fashion-grid" style="display: none;">
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/1.webp" />
        </div>
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/2.webp" />
        </div>
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/3.webp" />
        </div>
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/4.webp" />
        </div>
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/5.webp" />
        </div>
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/6.webp" />
        </div>
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/7.webp" />
        </div>
        <div class="gallery-item" data-category="fashion">
            <img alt="Fashion Photography" loading="lazy" src="./Photos/Fashion/9.webp" />
        </div>
    </div>
    <!-- Product Images -->
    <div class="gallery-grid product-grid" style="display: none;">
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/1.webp" />
        </div>
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/2.webp" />
        </div>
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/3.webp" />
        </div>
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/4.webp" />
        </div>
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/5.webp" />
        </div>
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/6.webp" />
        </div>
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/7.webp" />
        </div>
        <div class="gallery-item" data-category="product">
            <img alt="Product Photography" loading="lazy" src="./Photos/Product/8.webp" />
        </div>
    </div>
    <!-- Jewellery Images -->
    <div class="gallery-grid jewellery-grid" style="display: none;">
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/1.webp" />
        </div>
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/2.webp" />
        </div>
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/3.webp" />
        </div>
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/4.webp" />
        </div>
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/5.webp" />
        </div>
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/6.webp" />
        </div>
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/7.webp" />
        </div>
        <div class="gallery-item" data-category="jewellery">
            <img alt="Jewellery Photography" loading="lazy" src="./Photos/Jewellery/8.webp" />
        </div>
    </div>
</section>
<!-- Services Section -->
<section id="services">
    <div class="section-header">
        <h2>
            Our Services
        </h2>
        <p>
            We offer a range of professional photography services tailored to your unique needs.
        </p>
    </div>
    <div class="services-grid">
        <div class="service-card">
            <div class="service-icon">
                <i class="fas fa-ring">
                </i>
            </div>
            <h3>
                Wedding Photography
            </h3>
            <p>
                Capture your special day with our artistic wedding photography services that tell your unique love
                story.
            </p>
            <a href="#">
                Learn More
                <i class="fas fa-arrow-right">
                </i>
            </a>
        </div>
        <div class="service-card">
            <div class="service-icon">
                <i class="fas fa-user-tie">
                </i>
            </div>
            <h3>
                Portrait Photography
            </h3>
            <p>
                Professional portrait sessions that capture your personality and essence in stunning imagery.
            </p>
            <a href="#">
                Learn More
                <i class="fas fa-arrow-right">
                </i>
            </a>
        </div>
        <div class="service-card">
            <div class="service-icon">
                <i class="fas fa-briefcase">
                </i>
            </div>
            <h3>
                Commercial Photography
            </h3>
            <p>
                High-quality commercial photography for brands, products, and corporate needs.
            </p>
            <a href="#">
                Learn More
                <i class="fas fa-arrow-right">
                </i>
            </a>
        </div>
    </div>
</section>
<!-- Testimonials Section -->
<section id="testimonials">
    <div class="section-header">
        <h2>
            Client Testimonials
        </h2>
        <p>
            Hear what our clients have to say about their experience with Reliant Photography.
        </p>
    </div>
    <div class="testimonials-slider">
        <div class="testimonial-slide active">
            <div class="testimonial-content">
                I had an amazing experience working with RELIANT PHOTOGRAPHY Their attention to detail, creativity,
                and professionalism
                truly stood out. The shoot was relaxed and fun, and they made sure I felt comfortable every step of
                the way. The final
                photos were stunning&mdash;beautifully edited and exactly what I was hoping for. Highly recommend to
                anyone looking for
                high-quality photography and a great overall experience!
            </div>
            <div class="testimonial-author">
                <div class="author-img">
                    <img alt="Sarah Johnson" loading="lazy" src="./Photos/Wedding/WP8.webp" />
                </div>
                <div class="author-info">
                    <h4>
                        Darshan &amp; Mansi
                    </h4>
                    <p>
                        Wedding Client
                    </p>
                </div>
            </div>
        </div>
        <div class="testimonial-slide">
            <div class="testimonial-content">
                There are no words to describe how beautifully you have captured our special moments, even not just
                moments you have captured our laughter, emotions shyness and happiness! Your work is really
                appreciated by each of our friends, the candid shots have already won the hearts thank you for such
                an amazing photos and reels and all!
            </div>
            <div class="testimonial-author">
                <div class="author-img">
                    <img alt="Michael Chen" loading="lazy" src="./Photos/Engagement/1.webp" />
                </div>
                <div class="author-info">
                    <h4>
                        Ashwin &amp; Pooja
                    </h4>
                    <p>
                        Engagement Client
                    </p>
                </div>
            </div>
        </div>
        <div class="testimonial-slide">
            <div class="testimonial-content">
                "We couldn't be happier with our pre-wedding photography experience with Reliant Photography They
                made us feel so
                comfortable and truly brought out our personalities in every shot. The photos are breathtaking
                &ndash;
                vibrant, natural, and
                full of emotion. We'll cherish these memories forever. Thank you for such incredible work!"
            </div>
            <div class="testimonial-author">
                <div class="author-img">
                    <img alt="Emma Rodriguez" loading="lazy" src="./Photos/Pre-wedding/4.webp" />
                </div>
                <div class="author-info">
                    <h4>
                        Yash &amp; Bhaviya
                    </h4>
                    <p>
                        Pre-Wedding Client
                    </p>
                </div>
            </div>
        </div>
        <div class="testimonial-slide">
            <div class="testimonial-content">
                "Prerak bhai you are a true rockstar !! 🤩⭐
                We had just 30 mins to get our Baby bump portraits done in a tiny room, but somehow you managed to
                capture the most amazing shots. Your magic behind the lens made every single photo lovable and super
                memorable. 🥰❤
                We will surely recommend you to our family &amp; friends 😍"
            </div>
            <div class="testimonial-author">
                <div class="author-img">
                    <img alt="Emma Rodriguez" loading="lazy" src="./Photos/Maternity/1.webp" />
                </div>
                <div class="author-info">
                    <h4>
                        Chintan &amp; Priya
                    </h4>
                    <p>
                        Maternity Client
                    </p>
                </div>
            </div>
        </div>
        <div class="slider-controls">
            <div class="slider-dot active" data-slide="0">
            </div>
            <div class="slider-dot" data-slide="1">
            </div>
            <div class="slider-dot" data-slide="2">
            </div>
            <div class="slider-dot" data-slide="3">
            </div>
        </div>
    </div>
</section>
<!-- Contact Section -->
<section id="contact">
    <div class="section-header">
        <h2>
            Get In Touch
        </h2>
        <p>
            Ready to create something beautiful together? Contact us to book your session or ask any questions.
        </p>
    </div>
    <div class="contact-form">
        <div class="form-head">
            "Book Your Session"
        </div>
    </div>
    <?php require_once 'a.html' ?>
    <!-- Horizontal Contact Info Section -->
    <div class="horizontal-contact-info">
        <!-- Instagram -->
        <div class="contact-card">
            <a href="https://www.instagram.com/reliant_photography" target="_blank">
                <div class="contact-icon">
                    <i class="fab fa-instagram">
                    </i>
                </div>
            </a>
            <div class="contact-text">
                <h3>
                    Instagram Us
                </h3>
                <p>
                    reliant_photography
                </p>
            </div>
        </div>
        <!-- Call -->
        <div class="contact-card">
            <a href="https://wa.me/919510597138" target="_blank">
                <div class="contact-icon">
                    <i class="fas fa-phone">
                    </i>
                </div>
            </a>
            <div class="contact-text">
                <h3>
                    Call Us
                </h3>
                <p>
                    +91 95105 97138
                </p>
            </div>
        </div>
        <!-- Email -->
        <div class="contact-card">
            <a href="https://mail.google.com/mail/?view=cm&amp;to=makwanaprerak2003@gmail.com" target="_blank">
                <div class="contact-icon">
                    <i class="fas fa-envelope">
                    </i>
                </div>
            </a>
            <div class="contact-text">
                <h3>
                    Email Us
                </h3>
                <p>
                    makwanaprerak2003@gmail.com
                </p>
            </div>
        </div>
        <!-- Location -->
        <div class="contact-card">
            <a
                href="https://www.google.com/maps/dir//near+Momai+Nagar,+near+Railway+Station,+Momai+Nagar,+Jalaram+Nagar,+Jamnagar,+Gujarat+361008/@22.4935375,69.9752403,12z/data=!4m8!4m7!1m0!1m5!1m1!1s0x3957419d429b7e81:0x49b0f279b3c10dd5!2m2!1d70.0576166!2d22.4935829?entry=ttu&g_ep=EgoyMDI1MDkzMC4wIKXMDSoASAFQAw%3D%3D">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt">
                    </i>
                </div>
            </a>
            <div class="contact-text">
                <h3>
                    Visit Us
                </h3>
                <p>
                    Near Railway Station, Momai Nagar, Jalaram Nagar
                    <br />
                    Jamnagar, Gujarat 361008
                </p>
            </div>
        </div>
    </div>
</section>
<!-- Footer -->
<section id="about">
    <!-- Back to Top Button -->
    <a class="back-to-top" href="#home" id="backToTop">
        <i class="fas fa-arrow-up">
        </i>
    </a>
</section>
<footer>
    <div class="footer-container">
        <div class="footer-col footer-about">
            <h3>
                RELIANT Photography
            </h3>
            <p>
                Premium photography services that transform moments into timeless art. Specializing in weddings,
                portraits, and commercial photography.
            </p>
            <div class="social-links">
                <a href="https://www.instagram.com/reliant_photography/" target="_blank">
                    <i class="fab fa-instagram">
                    </i>
                </a>
                <a href="mailto:makwanaprerak2003@gmail.com">
                    <i class="fab fa-google">
                    </i>
                </a>
                <a class="link whatsapp-link" href="https://wa.me/919510597138" target="_blank">
                    <i class="fab fa-whatsapp">
                    </i>
                </a>
                <a href="https://www.google.com/maps/place/near Momai Nagar, near Railway Station, Momai Nagar, Jalaram Nagar, 361008"
                    target="_blank">
                    <i class="fas fa-map-marker-alt">
                    </i>
                </a>
            </div>
        </div>
        <div class="footer-col">
            <h3>
                Quick Links
            </h3>
            <ul class="footer-links">
                <li>
                    <a href="#home">
                        Home
                    </a>
                </li>
                <li>
                    <a href="#gallery">
                        Portfolio
                    </a>
                </li>
                <li>
                    <a href="#services">
                        Services
                    </a>
                </li>
                <li>
                    <a href="#testimonials">
                        Testimonials
                    </a>
                </li>
                <li>
                    <a href="#contact">
                        Contact
                    </a>
                </li>
                <li>
                    <a href="#about">
                        About Us
                    </a>
                </li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>
                Services
            </h3>
            <ul class="footer-links">
                <li>
                    <a href="#wedding">
                        Wedding Photography
                    </a>
                </li>
                <li>
                    <a href="#pre-wedding">
                        Pre-Wedding Photography
                    </a>
                </li>
                <li>
                    <a href="#engagement">
                        Engagement Photography
                    </a>
                </li>
                <li>
                    <a href="#maternity">
                        Maternity Photography
                    </a>
                </li>
                <li>
                    <a href="#interior">
                        Interior Photography
                    </a>
                </li>
                <li>
                    <a href="#fashion">
                        Fashion Photography
                    </a>
                </li>
                <li>
                    <a href="#product">
                        Product Photography
                    </a>
                </li>
                <li>
                    <a href="#jewellery">
                        Jewellery Photography
                    </a>
                </li>
            </ul>
        </div>
        <div class="footer-col footer-contact">
            <h3>
                Contact Info
            </h3>
            <p>
                <i class="fab fa-instagram">
                </i>
                reliant_photography
            </p>
            <p>
                <i class="fas fa-phone">
                </i>
                +91 95105 97138
            </p>
            <p>
                <i class="fas fa-map-marker-alt">
                </i>
                near Momai Nagar, near Railway Station, Momai Nagar,
                Jalaram
                Nagar, Jamnagar, Gujarat 361008
            </p>
            <p>
                <i class="fas fa-envelope">
                </i>
                makwanaprerak2003@gmail.com
            </p>
            <p>
                <i class="fas fa-clock">
                </i>
                24 * 7
            </p>
        </div>
    </div>
    <div class="copyright">
        <p>
            &copy; RELIANT Photography. All Rights Reserved.
        </p>
    </div>
</footer>
<script src="script.js">
</script>
<!-- Image Zoom Overlay -->
<div class="image-overlay" id="imageOverlay">
    <img alt="Zoomed Image" id="overlayImage" loading="lazy" src="">
    </img>
</div>
</script>
</body>

</html>