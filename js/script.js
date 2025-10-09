document.addEventListener('DOMContentLoaded', function () {

    // --- Preloader ---
    const preloader = document.querySelector(".preloader");
    if (preloader) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                preloader.classList.add("fade-out");
                setTimeout(() => {
                    preloader.style.display = "none";
                }, 500);
            }, 500);
        });
    }

    // --- Navbar Effects ---
    const navbar = document.getElementById("navbar");
    const backToTop = document.getElementById("backToTop");
    const navbarLogo = document.getElementById("navbarLogo");

    if (navbar) {
        window.addEventListener("scroll", () => {
            const scrollPosition = window.scrollY;

            if (scrollPosition > 100) {
                navbar.classList.add("scrolled");
                if (navbarLogo) navbarLogo.src = "Logo02.png";
            } else {
                navbar.classList.remove("scrolled");
                if (navbarLogo) navbarLogo.src = "Logo01.png";
            }

            if (backToTop) {
                if (scrollPosition > 300) {
                    backToTop.classList.add("active");
                } else {
                    backToTop.classList.remove("active");
                }
            }
        });
    }

    // --- Mobile Menu Toggle ---
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");
    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", () => {
            navLinks.classList.toggle("active");
            menuToggle.innerHTML = navLinks.classList.contains("active") ?
                '<i class="fas fa-times"></i>' :
                '<i class="fas fa-bars"></i>';
        });
    }

    // --- Smooth Scrolling for All Anchor Links ---
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const targetId = this.getAttribute("href");
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80, // Offset for fixed navbar
                    behavior: "smooth",
                });
                if (navLinks && navLinks.classList.contains("active")) {
                    navLinks.classList.remove("active");
                    if (menuToggle) menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            }
        });
    });

    // --- Unified Portfolio Gallery Logic ---
    const gallerySection = document.getElementById('gallery');
    if (gallerySection) {
        const portfolioNav = gallerySection.querySelector('.portfolio-nav');
        const galleryGrids = gallerySection.querySelectorAll('.gallery-grid');

        if (portfolioNav && galleryGrids.length > 0) {
            const filterButtons = portfolioNav.querySelectorAll('.filter-btn');

            function filterPortfolio(filterValue) {
                if (!filterValue) return;

                filterButtons.forEach(btn => btn.classList.remove('active'));
                const activeButton = portfolioNav.querySelector(`.filter-btn[data-filter="${filterValue}"]`);
                if (activeButton) {
                    activeButton.classList.add('active');
                }

                galleryGrids.forEach(grid => {
                    grid.style.display = 'none';
                });
                const targetGrid = gallerySection.querySelector(`.${filterValue}-grid`);
                if (targetGrid) {
                    targetGrid.style.display = 'grid';
                }
            }

            filterButtons.forEach(button => {
                button.addEventListener("click", function () {
                    const filterValue = this.getAttribute('data-filter');
                    filterPortfolio(filterValue);
                });
            });

            gallerySection.addEventListener('click', function(e) {
                const item = e.target.closest('.gallery-item');
                if (!item) return;

                const parentGrid = item.closest('.gallery-grid');
                if (parentGrid && parentGrid.classList.contains('all-grid')) {
                    const category = item.dataset.category;
                    if (category) {
                        e.stopImmediatePropagation();
                        filterPortfolio(category);
                    }
                }
            });
        }
    }

    // --- Image Zoom (Lightbox) Logic ---
    const imageOverlay = document.getElementById("imageOverlay");
    const overlayImage = document.getElementById("overlayImage");
    if (imageOverlay && overlayImage && gallerySection) {
        let currentImages = [];
        let currentIndex = 0;

        gallerySection.addEventListener('click', function(e) {
            const img = e.target.closest('.gallery-item img');
            if (!img) return;

            const parentGrid = img.closest('.gallery-grid');
            if (parentGrid && parentGrid.classList.contains('all-grid')) {
                return;
            }

            const category = img.closest('.gallery-item').dataset.category;
            const imagesInGrid = document.querySelectorAll(`.gallery-grid.${category}-grid .gallery-item img`);
            
            currentImages = Array.from(imagesInGrid);
            currentIndex = currentImages.findIndex(el => el.src === img.src);

            overlayImage.src = img.src;
            imageOverlay.style.display = "flex";
        });

        imageOverlay.addEventListener("click", () => {
            imageOverlay.style.display = "none";
        });

        document.addEventListener("keydown", (e) => {
            if (imageOverlay.style.display !== "flex") return;
            if (e.key === "Escape") imageOverlay.style.display = "none";
            if (e.key === "ArrowRight") {
                currentIndex = (currentIndex + 1) % currentImages.length;
                overlayImage.src = currentImages[currentIndex].src;
            }
            if (e.key === "ArrowLeft") {
                currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
                overlayImage.src = currentImages[currentIndex].src;
            }
        });
    }

    // --- Modern Contact Form Submission ---
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const submitBtn = document.getElementById('submitBtn');
            const messageBox = document.getElementById('formMessageBox');
            const formData = new FormData(contactForm);

            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';
            messageBox.style.display = 'none';
            messageBox.className = 'message';

            try {
                const response = await fetch('process_contact.php', { method: 'POST', body: formData });
                const result = await response.json();
                if (response.ok && result.success) {
                    messageBox.textContent = '✅ ' + result.message;
                    messageBox.className = 'message success show';
                    contactForm.reset();
                } else {
                    messageBox.textContent = '❌ Error: ' + (result.message || 'An unknown error occurred.');
                    messageBox.className = 'message error show';
                }
            } catch (error) {
                messageBox.textContent = '❌ Network Error: Could not submit the form.';
                messageBox.className = 'message error show';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Send Message';
                messageBox.style.display = 'block';
                setTimeout(() => { messageBox.style.display = 'none'; }, 7000);
            }
        });
    }
});

// --- Review Form Logic ---
const stars = document.querySelectorAll('.stars .fa-star');
const ratingInput = document.getElementById('rating-input');
const reviewFormFields = document.getElementById('review-form-fields');
let selectedRating = 0;

if (stars.length > 0) {
    stars.forEach(star => {
        star.addEventListener('click', () => {
            selectedRating = star.dataset.rating;
            ratingInput.value = selectedRating;
            stars.forEach(s => {
                s.classList.toggle('selected', s.dataset.rating <= selectedRating);
            });
            reviewFormFields.style.display = 'block';
        });

        star.addEventListener('mouseover', () => {
            const rating = star.dataset.rating;
            stars.forEach(s => {
                s.classList.toggle('hover', s.dataset.rating <= rating);
            });
        });

        star.addEventListener('mouseout', () => {
            stars.forEach(s => s.classList.remove('hover'));
        });
    });
}


const reviewForm = document.getElementById('reviewForm');
if (reviewForm) {
    reviewForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const submitBtn = document.getElementById('submitReviewBtn');
        const messageBox = document.getElementById('reviewMessageBox');
        const formData = new FormData(reviewForm);

        if (selectedRating === 0) {
            messageBox.textContent = '❌ Please select a star rating.';
            messageBox.className = 'message error show';
            messageBox.style.display = 'block';
            setTimeout(() => { messageBox.style.display = 'none'; }, 7000);
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
        messageBox.style.display = 'none';
        messageBox.className = 'message';

        try {
            const response = await fetch('submit_review.php', { method: 'POST', body: formData });
            const result = await response.json();
            if (response.ok && result.success) {
                messageBox.textContent = '✅ ' + result.message;
                messageBox.className = 'message success show';
                reviewForm.reset();
                stars.forEach(s => s.classList.remove('selected'));
                reviewFormFields.style.display = 'none';
                // You might want to reload the reviews section here to show the new review instantly
            } else {
                messageBox.textContent = '❌ Error: ' + (result.message || 'An unknown error occurred.');
                messageBox.className = 'message error show';
            }
        } catch (error) {
            messageBox.textContent = '❌ Network Error: Could not submit your review.';
            messageBox.className = 'message error show';
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Review';
            messageBox.style.display = 'block';
            setTimeout(() => { messageBox.style.display = 'none'; }, 7000);
        }
    });
}
// --- Manual Testimonial Slider ---
const testimonialSlides = document.querySelectorAll(".testimonial-slide");
const sliderDots = document.querySelectorAll(".slider-dot");
const prevBtn = document.querySelector(".prev-btn");
const nextBtn = document.querySelector(".next-btn");

if (testimonialSlides.length > 1) {
    let currentSlide = 0;

    function showSlide(index) {
        // Hide all slides
        testimonialSlides.forEach(slide => slide.classList.remove("active"));
        // Deactivate all dots
        sliderDots.forEach(dot => dot.classList.remove("active"));

        // Show the correct slide and activate the corresponding dot
        testimonialSlides[index].classList.add("active");
        sliderDots[index].classList.add("active");
        currentSlide = index;
    }

    nextBtn.addEventListener("click", () => {
        let nextSlide = (currentSlide + 1) % testimonialSlides.length;
        showSlide(nextSlide);
    });

    prevBtn.addEventListener("click", () => {
        let prevSlide = (currentSlide - 1 + testimonialSlides.length) % testimonialSlides.length;
        showSlide(prevSlide);
    });
    
    sliderDots.forEach((dot, index) => {
        dot.addEventListener("click", () => showSlide(index));
    });
}