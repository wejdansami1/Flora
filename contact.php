<?php
// Include header
include 'includes/header.php';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real application, you would process the form and send an email
    // For this demo, we'll just show a success message
    setFlashMessage('success', 'Thank you for your message! We will get back to you soon.');
    header('Location: contact.php');
    exit();
}
?>

<!-- Page Header -->
<div class="container mt-5">
    <h1 class="text-center mb-5">Contact Us</h1>
    
    <div class="row">
        <!-- Contact Information -->
        <div class="col-lg-5 mb-4 mb-lg-0">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="card-title mb-4">Get In Touch</h3>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h5>Our Location</h5>
                            <p class="mb-0">123 Flower Street<br>Garden City, SA</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h5>Call Us</h5>
                            <p class="mb-0">(555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h5>Email Us</h5>
                            <p class="mb-0">info@flora.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h5>Opening Hours</h5>
                            <p class="mb-0">
                                Monday - Friday: 9:00 AM - 7:00 PM<br>
                                Saturday: 9:00 AM - 5:00 PM<br>
                                Sunday: Closed
                            </p>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h5>Connect With Us</h5>
                        <div class="d-flex mt-3">
                            <a href="https://www.facebook.com/" class="btn btn-outline-success me-2" data-bs-toggle="tooltip" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/" class="btn btn-outline-success me-2" data-bs-toggle="tooltip" title="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.x.com/" class="btn btn-outline-success me-2" data-bs-toggle="tooltip" title="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.pinterest.com/" class="btn btn-outline-success" data-bs-toggle="tooltip" title="Pinterest"><i class="fab fa-pinterest"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-4">Send Us a Message</h3>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <div class="invalid-feedback">
                                    Please enter your name.
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="email" class="form-label">Your Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                                <div class="invalid-feedback">
                                    Please enter a subject.
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                                <div class="invalid-feedback">
                                    Please enter your message.
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Google Map -->
    <div class="mt-5">
        <h3 class="mb-4">Find Us</h3>
        <div class="ratio ratio-21x9">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.0560595579347!2d-122.41941548468126!3d37.77492977975915!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80858093edc7c7d5%3A0x2bd5d23c12714db8!2sFlower%20Market!5e0!3m2!1sen!2sus!4v1616525795378!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>