// Preloader
window.addEventListener("load", function () {
  const preloader = document.querySelector(".preloader");
  setTimeout(() => {
    preloader.classList.add("fade-out");
    setTimeout(() => {
      preloader.style.display = "none";
    }, 500);
  }, 1500);
});

// Mobile Menu Toggle
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

menuToggle.addEventListener("click", () => {
  navLinks.classList.toggle("active");
  menuToggle.innerHTML = navLinks.classList.contains("active")
    ? '<i class="fas fa-times"></i>'
    : '<i class="fas fa-bars"></i>';
});

// Navbar scroll effect
window.addEventListener("scroll", () => {
  const navbar = document.getElementById("navbar");
  const backToTop = document.getElementById("backToTop");
  if (window.scrollY > 100) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }

  if (window.scrollY > 300) {
    backToTop.classList.add("active");
  } else {
    backToTop.classList.remove("active");
  }
  const navbarLogo = document.getElementById("navbarLogo");
  if (window.scrollY > 100) {
    navbarLogo.src = "Logo02.png";
  } else {
    navbarLogo.src = "Logo01.png";
  }


});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();

    const targetId = this.getAttribute("href");
    const targetElement = document.querySelector(targetId);

    if (targetElement) {
      window.scrollTo({
        top: targetElement.offsetTop - 80,
        behavior: "smooth",
      });

      // Close mobile menu if open
      if (navLinks.classList.contains("active")) {
        navLinks.classList.remove("active");
        menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
      }
    }
  });
});

// Portfolio filtering
const filterButtons = document.querySelectorAll(".portfolio-nav button");
const galleryItems = document.querySelectorAll(".gallery-item");

filterButtons.forEach((button) => {
  button.addEventListener("click", () => {
    // Update active button
    filterButtons.forEach((btn) => btn.classList.remove("active"));
    button.classList.add("active");

    const filterValue = button.getAttribute("data-filter");

    // Filter items
    galleryItems.forEach((item) => {
      if (
        filterValue === "all" ||
        item.getAttribute("data-category") === filterValue
      ) {
        item.style.display = "block";
      } else {
        item.style.display = "none";
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const filterButtons = document.querySelectorAll('.filter-btn');
  const galleryGrids = document.querySelectorAll('.gallery-grid');

  filterButtons.forEach(button => {
    button.addEventListener('click', function () {
      // Remove active class from all buttons
      filterButtons.forEach(btn => btn.classList.remove('active'));
      // Add active class to clicked button
      this.classList.add('active');

      const filterValue = this.getAttribute('data-filter');

      // Hide all gallery grids
      galleryGrids.forEach(grid => {
        grid.style.display = 'none';
      });

      // Show the selected gallery grid
      document.querySelector(`.${filterValue}-grid`).style.display = 'grid';
    });
  });
});

// Testimonial slider
const testimonialSlides = document.querySelectorAll(".testimonial-slide");
const sliderDots = document.querySelectorAll(".slider-dot");
let currentSlide = 0;

function showSlide(index) {
  testimonialSlides.forEach((slide) => slide.classList.remove("active"));
  sliderDots.forEach((dot) => dot.classList.remove("active"));

  testimonialSlides[index].classList.add("active");
  sliderDots[index].classList.add("active");
  currentSlide = index;
}

sliderDots.forEach((dot, index) => {
  dot.addEventListener("click", () => showSlide(index));
});

// Auto-rotate testimonials
setInterval(() => {
  currentSlide = (currentSlide + 1) % testimonialSlides.length;
  showSlide(currentSlide);
}, 5000);

// Form submission
const contactForm = document.getElementById("contactForm");

if (contactForm) {
  contactForm.addEventListener("submit", (e) => {
    e.preventDefault();

    // Here you would typically send the form data to your server
    // For this example, we'll just show an alert
    alert("Thank you for your message! We will get back to you soon.");
    contactForm.reset();
  });
}

// Animation on scroll
const animateOnScroll = () => {
  const elements = document.querySelectorAll(".fade-in-up");

  elements.forEach((element) => {
    const elementPosition = element.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;

    if (elementPosition < windowHeight - 100) {
      element.style.opacity = "1";
      element.style.transform = "translateY(0)";
    }
  });
};

window.addEventListener("scroll", animateOnScroll);
window.addEventListener("load", animateOnScroll);

// Wedding Gallery Filter
document.addEventListener("DOMContentLoaded", function () {
  // Filter functionality
  const filterButtons = document.querySelectorAll(".portfolio-nav button");
  const galleryItems = document.querySelectorAll(".gallery-item");

  filterButtons.forEach((button) => {
    button.addEventListener("click", function () {
      // Remove active class from all buttons
      filterButtons.forEach((btn) => btn.classList.remove("active"));
      // Add active class to clicked button
      this.classList.add("active");

      const filterValue = this.getAttribute("data-filter");

      galleryItems.forEach((item) => {
        if (
          item.getAttribute("data-category") === filterValue
        ) {
          item.style.display = "block";
        } else {
          item.style.display = "none";
        }
      });
    });
  });

  // Testimonial slider
  const testimonialSlides = document.querySelectorAll(".testimonial-slide");
  const sliderDots = document.querySelectorAll(".slider-dot");
  let currentSlide = 0;

  function showSlide(index) {
    testimonialSlides.forEach((slide) => slide.classList.remove("active"));
    sliderDots.forEach((dot) => dot.classList.remove("active"));

    testimonialSlides[index].classList.add("active");
    sliderDots[index].classList.add("active");
    currentSlide = index;
  }

  sliderDots.forEach((dot, index) => {
    dot.addEventListener("click", () => showSlide(index));
  });

  // Auto-rotate testimonials
  setInterval(() => {
    currentSlide = (currentSlide + 1) % testimonialSlides.length;
    showSlide(currentSlide);
  }, 5000);
});

// Gallery filter and preloader script
document.addEventListener("DOMContentLoaded", function () {
  // Filter functionality for both buttons and nav links
  function filterGallery(category) {
    const galleryItems = document.querySelectorAll(".gallery-item");
    const filterButtons = document.querySelectorAll(".portfolio-nav button");
    const navLinks = document.querySelectorAll(".nav-link");

    // Update active state for filter buttons
    filterButtons.forEach((button) => {
      button.classList.remove("active");
      if (button.getAttribute("data-filter") === category) {
        button.classList.add("active");
      }
    });

    // Update active state for nav links
    navLinks.forEach((link) => {
      link.classList.remove("active");
      if (link.getAttribute("data-filter") === category) {
        link.classList.add("active");
      }
    });

    // Filter gallery items
    galleryItems.forEach((item) => {
      if (
        category === "all" ||
        item.getAttribute("data-category") === category
      ) {
        item.style.display = "block";
        setTimeout(() => {
          item.style.opacity = "1";
        }, 50);
      } else {
        item.style.opacity = "0";
        setTimeout(() => {
          item.style.display = "none";
        }, 300);
      }
    });
  }

  // Button filter event listeners
  const filterButtons = document.querySelectorAll(".portfolio-nav button");
  filterButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const filterValue = this.getAttribute("data-filter");
      filterGallery(filterValue);
    });
  });

  // Nav link filter event listeners
  const navLinks = document.querySelectorAll(".nav-link[data-filter]");
  navLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const filterValue = this.getAttribute("data-filter");
      filterGallery(filterValue);

      // Scroll to gallery section
      document.getElementById("gallery").scrollIntoView({
        behavior: "smooth",
      });
    });
  });

  // Preloader
  window.addEventListener("load", function () {
    const preloader = document.querySelector(".preloader");
    preloader.classList.add("fade-out");
    setTimeout(() => {
      preloader.style.display = "none";
    }, 500);
  });

  // Back to top button
  const backToTop = document.querySelector(".back-to-top");
  window.addEventListener("scroll", function () {
    if (window.pageYOffset > 300) {
      backToTop.classList.add("active");
    } else {
      backToTop.classList.remove("active");
    }
  });

  // Mobile menu toggle
  const menuToggle = document.getElementById("menuToggle");
  const navLinksContainer = document.getElementById("navLinks");

  menuToggle.addEventListener("click", function () {
    navLinksContainer.classList.toggle("active");
  });
});

// Zoom and Navigate Photos in Specific Sections
document.addEventListener("DOMContentLoaded", function () {
  const zoomSections = [
    "wedding",
    "pre-wedding",
    "engagement",
    "maternity",
    "interior",
    "fashion",
    "product",
    "jewellery",
  ];

  const overlay = document.getElementById("imageOverlay");
  const overlayImage = document.getElementById("overlayImage");

  let currentImages = []; // Images in the current category
  let currentIndex = 0;   // Currently viewed image index

  zoomSections.forEach((category) => {
    const images = document.querySelectorAll(
      `.gallery-item[data-category="${category}"] img`
    );

    images.forEach((img, index) => {
      img.addEventListener("click", () => {
        currentImages = Array.from(images);
        currentIndex = index;

        overlayImage.src = img.src;
        overlay.style.display = "flex";
      });
    });
  });

  // Close on ESC
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      overlay.style.display = "none";
      overlayImage.src = "";
    }

    // Navigate right → next image
    if (e.key === "ArrowRight" && overlay.style.display === "flex") {
      currentIndex = (currentIndex + 1) % currentImages.length;
      overlayImage.src = currentImages[currentIndex].src;
    }

    // Navigate left ← previous image
    if (e.key === "ArrowLeft" && overlay.style.display === "flex") {
      currentIndex =
        (currentIndex - 1 + currentImages.length) % currentImages.length;
      overlayImage.src = currentImages[currentIndex].src;
    }
  });

  // Click outside to close
  overlay.addEventListener("click", () => {
    overlay.style.display = "none";
    overlayImage.src = "";
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const allGalleryItems = document.querySelectorAll(".gallery-item");

  allGalleryItems.forEach((item) => {
    // Find the caption text
    const caption = item.querySelector(".gallery-caption p");
    let category = "all";

    if (caption) {
      category = caption.textContent.trim().toLowerCase().replace(/\s+/g, "-");
    } else if (item.dataset.category) {
      category = item.dataset.category.trim().toLowerCase();
    }

    item.addEventListener("click", function () {
      // Find the matching filter button
      const filterBtn = document.querySelector(`.filter-btn[data-filter="${category}"]`);
      if (filterBtn) {
        filterBtn.click();
      }
    });
  });
});
