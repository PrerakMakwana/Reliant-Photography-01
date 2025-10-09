<?php $reviews = getReviews($pdo); ?>
<section id="reviews">
    <div class="section-header">
        <h2>Leave a Review</h2>
        <p>We'd love to hear your feedback!</p>
    </div>

    <div class="review-form-container">
        <div class="star-rating-container">
            <h3>Click to rate:</h3>
            <div class="stars">
                <i class="fas fa-star" data-rating="1"></i>
                <i class="fas fa-star" data-rating="2"></i>
                <i class="fas fa-star" data-rating="3"></i>
                <i class="fas fa-star" data-rating="4"></i>
                <i class="fas fa-star" data-rating="5"></i>
            </div>
        </div>

        <div id="review-form-fields" style="display: none;">
            <form id="reviewForm">
                <input type="hidden" name="rating" id="rating-input" value="0">
                <div class="form-group">
                    <label for="reviewer_name">Your Name *</label>
                    <input class="form-control" id="reviewer_name" name="reviewer_name" type="text" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <label for="review_text">Your Review *</label>
                    <textarea class="form-control" id="review_text" name="review_text" placeholder="Share your experience..." required></textarea>
                </div>
                <button type="submit" class="submit-btn" id="submitReviewBtn">Submit Review</button>
            </form>
            <div id="reviewMessageBox" class="message" style="display:none;"></div>
        </div>
    </div>

    <div class="section-header">
        <h2>What Our Clients Say</h2>
    </div>
    <div class="reviews-grid">
        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $review): ?>
            <div class="review-card">
                <div class="review-stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <i class="fas fa-star <?= $i < $review['rating'] ? 'filled' : '' ?>"></i>
                    <?php endfor; ?>
                </div>
                <p class="review-text">"<?= htmlspecialchars($review['review_text']) ?>"</p>
                <p class="reviewer-name">- <?= htmlspecialchars($review['reviewer_name']) ?></p>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Be the first to leave a review!</p>
        <?php endif; ?>
    </div>
</section>