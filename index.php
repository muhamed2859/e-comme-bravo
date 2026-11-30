<?php
require "admin/DB/connection.php";

if(! isset($_GET['page'])){
    $page = 1 ;
}else{
    $page = $_GET['page'];
}
if($page < 1 ){
header("location:index.php?page=1");
}


$limit = 8 ; 


$select = "select * from products";
$result = mysqli_query($connection , $select);
$nop  = mysqli_num_rows($result);
$number_of_pages = ceil($nop / $limit) ;

if($page > $number_of_pages){
    header("location:index.php?page=$number_of_pages");
}


$offset = ($page - 1) * $limit; 

$query = "select p.*, c.name as category_name from products p left join categories c on c.id = p.category_id limit $limit offset $offset";
$run = mysqli_query($connection , $query);
$products = mysqli_fetch_all($run , MYSQLI_ASSOC);



include "layout/navbar.php";

?>

    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Shop Smart. Shop <span class="text-primary">Bravo</span>.</h1>
                    <p class="lead text-muted mb-4">
                        Discover a curated selection of premium electronics, fashion, and lifestyle products in a clean, professional shopping experience.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="products.php" class="btn btn-primary btn-lg px-5">Shop Now</a>
                        <a href="categories.php" class="btn btn-outline-primary btn-lg px-5">Explore Categories</a>
                    </div>
                    <div class="d-flex flex-wrap gap-5 hero-stats">
                        <div>
                            <h4 class="fw-bold mb-0">2K+</h4>
                            <small class="text-muted">Premium Products</small>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">4.9/5</h4>
                            <small class="text-muted">Customer Rating</small>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">24/7</h4>
                            <small class="text-muted">Support</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="hero-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1200&h=800&fit=crop" alt="Shopping Online" class="img-fluid rounded-4 shadow-lg hero-main-img">
                        <div class="hero-floating-card card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&h=200&fit=crop" alt="Headphones" class="rounded me-3 hero-product-thumb">
                                    <div>
                                        <h6 class="mb-1">Wireless Headphones</h6>
                                        <small class="text-muted">Starting at $89.00</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hero-badge card shadow-sm">
                            <div class="card-body py-2 px-3">
                                <small class="text-muted d-block">Secure Checkout</small>
                                <span class="fw-semibold text-success"><i class="bi bi-shield-lock me-1"></i>SSL Encrypted</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Why Choose Bravo</h2>
                <p class="section-subtitle">We're committed to delivering the best shopping experience</p>
            </div>
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <i class="bi bi-truck mb-3"></i>
                        <h5 class="fw-bold mb-2">Free Shipping</h5>
                        <p class="text-muted mb-0 small">Free delivery on orders over $50. Fast and reliable.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <i class="bi bi-shield-check mb-3"></i>
                        <h5 class="fw-bold mb-2">Secure Payments</h5>
                        <p class="text-muted mb-0 small">Your data is protected with industry-leading security.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <i class="bi bi-arrow-repeat mb-3"></i>
                        <h5 class="fw-bold mb-2">Easy Returns</h5>
                        <p class="text-muted mb-0 small">30-day hassle-free return policy on all items.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <i class="bi bi-headset mb-3"></i>
                        <h5 class="fw-bold mb-2">24/7 Support</h5>
                        <p class="text-muted mb-0 small">Our team is always here to help you.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="section-title mb-1">Featured Products</h2>
                    <p class="section-subtitle mb-0">Handpicked products for a premium shopping experience.</p>
                </div>
                <a href="products.php" class="btn btn-outline-primary">View All Products</a>
            </div>
            <div class="row g-4">
                <?php foreach($products as $key => $value ){ ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card product-card h-100">
                        <div class="ratio ratio-4x3">
                            <img src="admin/imges/<?=htmlspecialchars($value['img'], ENT_QUOTES, 'UTF-8')?>" class="card-img-top" alt="<?=htmlspecialchars($value['name'], ENT_QUOTES, 'UTF-8')?>">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <?php if (!empty($value['category_name'])) { ?>
                                <span class="badge bg-primary-subtle text-primary mb-2"><?=htmlspecialchars($value['category_name'], ENT_QUOTES, 'UTF-8')?></span>
                            <?php } ?>
                            <h5 class="card-title"><?=htmlspecialchars($value['name'], ENT_QUOTES, 'UTF-8')?></h5>
                            <p class="card-text text-muted mb-2">13.3" FHD, 16GB RAM, 512GB SSD</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-bold text-primary">$<?=number_format((float)$value['price'], 2)?></span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">In Stock(<?=$value['count']?>)</span>
                            </div>
                            <a href="product-details.php?id=<?=$value['id']?>" class="btn btn-outline-primary w-100 mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
               <?php } ?>
            </div>
            <nav aria-label="..." class="d-flex justify-content-center mt-3">
  <ul class="pagination">
    <li class="page-item  <?= ($page == 1)?"disabled":"" ?>">
    <a class="page-link" href="index.php?page=<?= $page - 1 ?>">Previous</a>
    </li>

    <?php for($x = $page - 2 ; $x <= $page + 2 ; $x++){
        
        if($x <= $number_of_pages && $x > 0){

        
        ?>
    <li class="page-item"><a class="page-link" href="index.php?page=<?= $x ?>"><?= $x ?></a></li>
     <?php } } ?>
   
    
    <li class="page-item <?= ($page == $number_of_pages)?"disabled":""?>"> <a class="page-link" href="index.php?page=<?= $page + 1 ?>">Next</a></li>
  </ul>
</nav>
        </div>
    </section>

    <!-- Promotional Banner -->
    <section class="section-padding">
        <div class="container">
            <div class="promo-section">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2 class="h3 fw-bold mb-2">Upgrade Your Workspace</h2>
                        <p class="mb-0 opacity-90">
                            Save up to 30% on premium laptops, monitors, and accessories curated for productivity and comfort.
                        </p>
                    </div>
                    <div class="col-lg-5 text-lg-end">
                        <span class="badge bg-dark text-primary fw-semibold mb-2 px-3 py-2">Limited Time Offer</span>
                        <div class="mt-2">
                            <a href="products.php" class="btn btn-light me-2">Browse Deals</a>
                            <a href="contact.php" class="btn btn-outline-dark">Talk to Specialist</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section-padding bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">What Our Customers Say</h2>
                <p class="section-subtitle">Real feedback from real shoppers</p>
            </div>
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="quote mb-3">"Amazing quality and fast shipping. Bravo exceeded my expectations!"</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                <span class="fw-bold small">JD</span>
                            </div>
                            <div>
                                <strong>Jane Doe</strong>
                                <small class="d-block text-muted">Verified Buyer</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="quote mb-3">"The best e-commerce experience I've had. Clean design and great support."</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                <span class="fw-bold small">MS</span>
                            </div>
                            <div>
                                <strong>Mike Smith</strong>
                                <small class="d-block text-muted">Verified Buyer</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-fill text-warning me-1"></i>
                            <i class="bi bi-star-half text-warning"></i>
                        </div>
                        <p class="quote mb-3">"Quality products at fair prices. Will definitely shop here again."</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary bg-opacity-25 d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                <span class="fw-bold small">AL</span>
                            </div>
                            <div>
                                <strong>Anna Lee</strong>
                                <small class="d-block text-muted">Verified Buyer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Find answers to common questions</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                    What is your return policy?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We offer a 30-day hassle-free return policy. If you're not satisfied with your purchase, contact us and we'll arrange a return or exchange at no extra cost.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    How long does shipping take?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Standard shipping typically takes 3-5 business days. Express shipping is available for 1-2 day delivery. Free shipping on orders over $50.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    Is my payment information secure?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes! We use industry-standard SSL encryption and never store your full payment details. All transactions are processed through secure payment gateways.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    Do you offer international shipping?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Currently we ship to select countries. Check our shipping page for the full list. International shipping times vary by destination (typically 7-14 business days).
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding">
        <div class="container">
            <div class="cta-section text-center">
                <h2 class="h3 fw-bold mb-3">Ready to Start Shopping?</h2>
                <p class="mb-4 opacity-90">Join thousands of satisfied customers. Create an account for exclusive deals and faster checkout.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="register.php" class="btn btn-light btn-lg px-5">Create Account</a>
                    <a href="products.php" class="btn btn-outline-dark btn-lg px-5">Browse Products</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    
     <?php
include "layout/footer.php";

?>