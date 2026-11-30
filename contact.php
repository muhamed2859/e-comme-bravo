
<?php
include "layout/navbar.php";

?>
    <main class="page-content">
        <section class="py-4 border-bottom bg-light-subtle">
            <div class="container">
                <h1 class="h3 mb-1">Contact Us</h1>
                <p class="text-muted mb-0">We’d love to hear from you. This form is for UI demo only.</p>
            </div>
        </section>

        <section class="section-padding">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0 rounded-4">
                            <div class="card-body p-4">
                                <h2 class="h5 mb-3">Send a Message</h2>
                                <form>
                                    <div class="mb-3">
                                        <label for="contactName" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="contactName" placeholder="Your full name">
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactEmail" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="contactEmail" placeholder="you@example.com">
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactSubject" class="form-label">Subject</label>
                                        <input type="text" class="form-control" id="contactSubject" placeholder="How can we help?">
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactMessage" class="form-label">Message</label>
                                        <textarea class="form-control" id="contactMessage" rows="5" placeholder="Share the details of your request"></textarea>
                                    </div>
                                    <button type="button" class="btn btn-primary w-100">Submit (UI only)</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0 mb-3">
                            <div class="card-body p-4">
                                <h2 class="h5 mb-3">Contact Details</h2>
                                <p class="text-muted small mb-3">
                                    Bravo is a concept brand created to showcase a modern e-commerce experience.
                                </p>
                                <p class="text-muted small mb-1">
                                    <i class="bi bi-envelope me-2 text-primary"></i>support@bravostore.com
                                </p>
                                <p class="text-muted small mb-1">
                                    <i class="bi bi-telephone me-2 text-primary"></i>+1 (000) 000-0000
                                </p>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-geo-alt me-2 text-primary"></i>Design-first commerce &mdash; accessible from anywhere.
                                </p>
                            </div>
                        </div>
                        <div class="card shadow-sm border-0 rounded-4">
                            <div class="card-body p-4">
                                <h2 class="h6 mb-3">Support Hours</h2>
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Monday &ndash; Friday</span>
                                    <span>09:00 &ndash; 18:00</span>
                                </div>
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Saturday</span>
                                    <span>10:00 &ndash; 15:00</span>
                                </div>
                                <div class="d-flex justify-content-between small text-muted mb-0">
                                    <span>Sunday</span>
                                    <span>Closed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- CTA Section -->
        <section class="section-padding">
            <div class="container">
                <div class="cta-section text-center">
                    <h2 class="h3 fw-bold mb-3">Need Help? We're Here</h2>
                    <p class="mb-4 opacity-90">Our support team is available 24/7 to assist you with any questions.</p>
                    <a href="products.html" class="btn btn-light btn-lg px-5">Browse Products</a>
                </div>
            </div>
        </section>

         <?php
include "layout/footer.php";

?>
   