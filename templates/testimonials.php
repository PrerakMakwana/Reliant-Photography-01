<?php $all_reviews_and_testimonials = getAllReviewsAndTestimonials($pdo); ?>
<section id="testimonials">
    <div class="section-header">
        <h2>Drop a Review</h2>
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
        <h2>Client Testimonials</h2>
        <p>Hear what our clients have to say about their experience with Reliant Photography.</p>
    </div>
    
    <div class="testimonials-slider">
        <?php if (!empty($all_reviews_and_testimonials)): ?>
            <?php foreach ($all_reviews_and_testimonials as $index => $item): ?>
            <div class="testimonial-slide <?= $index === 0 ? 'active' : '' ?>">
                
                <?php if ($item['type'] === 'review'): ?>
                    <div class="review-stars">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <i class="fas fa-star <?= $i < $item['rating'] ? 'filled' : '' ?>"></i>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>

                <div class="testimonial-content">"<?= htmlspecialchars($item['testimonial_text']) ?>"</div>
                <div class="testimonial-author">
                    <?php if (!empty($item['author_image_url'])): ?>
                    <div class="author-img">
                        <img alt="<?= htmlspecialchars($item['author_name']) ?>" loading="lazy" src="<?= htmlspecialchars($item['author_image_url']) ?>" />
                    </div>
                    <?php endif; ?>
                    <div class="author-info">
                        <h4><?= htmlspecialchars($item['author_name']) ?></h4>
                        <p><?= htmlspecialchars($item['author_title']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center;">Be the first to leave a review!</p>
        <?php endif; ?>
        
        <button class="slider-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
        <button class="slider-btn next-btn"><i class="fas fa-chevron-right"></i></button>

        <div class="slider-dots-container">
             <?php if (!empty($all_reviews_and_testimonials) && count($all_reviews_and_testimonials) > 1): ?>
                <?php for ($i = 0; $i < count($all_reviews_and_testimonials); $i++): ?>
                <div class="slider-dot <?= $i === 0 ? 'active' : '' ?>"></div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </div>
</section>