<?php
// This is a confirmation message to ensure this file is being loaded.

function getPortfolioImages($pdo, $category = 'all') {
    if (!$pdo) return []; // prevent errors if db connection fails
    if ($category == 'all') {
        $stmt = $pdo->query("SELECT * FROM portfolio_images");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM portfolio_images WHERE category = ?");
        $stmt->execute([$category]);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getServices($pdo) {
    if (!$pdo) return []; // prevent errors if db connection fails
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllReviewsAndTestimonials($pdo) {
    if (!$pdo) return [];

    $all_items = [];

    // Get old testimonials
    try {
        $stmt_testimonials = $pdo->query("SELECT author_name, testimonial_text, author_image_url, author_title, NULL as rating, 'testimonial' as type FROM testimonials");
        $testimonials = $stmt_testimonials->fetchAll(PDO::FETCH_ASSOC);
        $all_items = array_merge($all_items, $testimonials);
    } catch (PDOException $e) {
        error_log("Error fetching testimonials: " . $e->getMessage());
    }

    // Get new reviews from the reviews table
    try {
        $stmt_reviews = $pdo->query("SELECT reviewer_name as author_name, review_text as testimonial_text, NULL as author_image_url, 'Client Review' as author_title, rating, 'review' as type FROM reviews ORDER BY submission_date DESC");
        $reviews = $stmt_reviews->fetchAll(PDO::FETCH_ASSOC);
        $all_items = array_merge($reviews, $all_items); // New reviews first
    } catch (PDOException $e) {
        error_log("Error fetching reviews: " . $e->getMessage());
    }

    return $all_items;
}

// Another confirmation to show the file has been fully read
?>