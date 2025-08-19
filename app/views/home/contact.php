<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Horizon Realty</title>
 <link rel="stylesheet" href="/assets/css/home/contact.css">
 
</head>
<body>
<?php include __DIR__ . '/../includes/header.php'; ?>

    <div class="breadcrumb">
        <a href="index.html">Home</a> &gt; <span>Contact</span>
    </div>

    <div class="page-header">
        <h1>Contact Us</h1>
    </div>

    <div class="container">
        <div class="section-title">
            <h2>Get In Touch</h2>
            <p>We're here to answer your questions and help you with all your real estate needs</p>
        </div>

        <div class="contact-container">
            <div class="contact-info">
                <h3>Contact Information</h3>
                
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-content">
                        <h4>Headquarters</h4>
                        <p>1234 Real Estate Avenue<br>Beverly Hills, CA 90210</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-content">
                        <h4>Phone</h4>
                        <a href="tel:+15551234567">(555) 123-4567</a>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <a href="mailto:info@horizonrealty.com">info@horizonrealty.com</a>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">🕒</div>
                    <div class="info-content">
                        <h4>Business Hours</h4>
                        <p>Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Saturday: 10:00 AM - 4:00 PM<br>
                        Sunday: Closed</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">🏢</div>
                    <div class="info-content">
                        <h4>Other Locations</h4>
                        <p><strong>San Francisco Office</strong><br>
                        456 Bay Street, San Francisco, CA 94133</p>
                        <p><strong>New York Office</strong><br>
                        789 Park Avenue, New York, NY 10022</p>
                    </div>
                </div>
            </div>
            
            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form>
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <select id="subject">
                            <option value="">Select a subject</option>
                            <option value="buying">Buying a Property</option>
                            <option value="selling">Selling a Property</option>
                            <option value="renting">Renting a Property</option>
                            <option value="valuation">Property Valuation</option>
                            <option value="management">Property Management</option>
                            <option value="other">Other Inquiry</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-block">Send Message</button>
                </form>
            </div>
        </div>

        <div class="office-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3304.453012593843!2d-118.4008377245373!3d34.0737340731435!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2bc85f02a7b6d%3A0x3a3a3a3a3a3a3a3a!2sBeverly%20Hills%2C%20CA%2090210!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" allowfullscreen="" loading="lazy"></iframe>
        </div>

        <div class="faq-section">
            <div class="section-title">
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions about our services</p>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How do I schedule a property viewing?</span>
                    <span>➕</span>
                </div>
                <div class="faq-answer">
                    <p>You can schedule a viewing by calling our office directly, using the contact form on this page, or through your assigned agent. We typically respond to viewing requests within 24 hours.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>What areas do you serve?</span>
                    <span>➕</span>
                </div>
                <div class="faq-answer">
                    <p>We primarily serve the Los Angeles, San Francisco, and New York metropolitan areas, but we have partner agencies nationwide that can assist with properties outside our immediate service areas.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How much does it cost to list my property with Horizon Realty?</span>
                    <span>➕</span>
                </div>
                <div class="faq-answer">
                    <p>Our commission structure is competitive and tailored to each property. Contact us for a personalized consultation where we can discuss pricing based on your property's value, location, and specific needs.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you offer virtual tours?</span>
                    <span>➕</span>
                </div>
                <div class="faq-answer">
                    <p>Yes! We provide professional 3D virtual tours for all our listings, allowing potential buyers to explore properties remotely. We can also arrange live virtual showings with one of our agents.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <div class="faq-question">
                    <span>How long does the buying/selling process typically take?</span>
                    <span>➕</span>
                </div>
                <div class="faq-answer">
                    <p>The timeline varies depending on market conditions, property type, and individual circumstances. On average, selling takes 4-8 weeks from listing to closing, while buying can take 6-10 weeks from offer to closing. We'll provide a personalized timeline during our initial consultation.</p>
                </div>
            </div>
        </div>

        <div class="contact-cta">
            <h2>Ready to Take the Next Step?</h2>
            <p>Our team is standing by to help you with all your real estate needs. Contact us today to schedule a consultation.</p>
            <a href="tel:+15551234567" class="btn">Call Now</a>
            <a href="#" class="btn btn-outline">Email Us</a>
        </div>
    </div>

   <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // FAQ toggle functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                faqItem.classList.toggle('active');
                
                // Change icon
                const icon = question.querySelector('span:last-child');
                if (faqItem.classList.contains('active')) {
                    icon.textContent = '➖';
                } else {
                    icon.textContent = '➕';
                }
            });
        });
    </script>
</body>
</html>