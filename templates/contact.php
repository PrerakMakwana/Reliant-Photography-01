<?php 
require_once 'a.html';
?>
<section id="contact">
    <div class="section-header">
        <h2>Get In Touch</h2>
        <p>Ready to create something beautiful? Contact us to book your session or ask any questions.</p>
    </div>
    <div class="contact-form">
        <div class="form-head">"Book Your Session"</div>
        
        <div id="formMessageBox" class="message" style="display:none;"></div>

        <form id="contactForm">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input class="form-control" id="name" name="name" type="text" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label for="email">Your Email *</label>
                <input class="form-control" id="email" name="email" type="email" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
                <label for="phone">Contact Number *</label>
                <input class="form-control" id="phone" name="phone" type="tel" placeholder="+91 95105 97138">
            </div>

            <div class="form-group">
                <label for="service">Choose Your Function *</label>
                <select class="form-control" id="service" name="service" required>
                    <option value="">Select a service</option>
                    <option value="Pre-wedding">Pre-Wedding</option>
                    <option value="Wedding">Wedding</option>
                    <option value="Engagement">Engagement</option>
                    <option value="Interior">Interior</option>
                    <option value="Fashion">Fashion</option>
                    <option value="Maternity">Maternity</option>
                    <option value="Maternity">Product</option>
                    <option value="Maternity">Jewellery</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="message">Describe Your Dream Session *</label>
                <textarea class="form-control" id="message" name="message" placeholder="Tell us about your vision, preferred location, date, etc..." required></textarea>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">Send Message</button>
        </form>
    </div>
</section>