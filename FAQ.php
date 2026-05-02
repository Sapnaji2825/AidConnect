<?php
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'FAQ';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <span class="badge text-bg-light mb-3">FAQ</span>
        <h1 class="fw-bold mb-2">Material donation questions.</h1>
        <p class="text-white-50 mb-0">General information for donating and requesting clothes, accessories, books, footwear, electronics, and other useful items.</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="surface-card p-4">
                    <span class="icon-box"><i class="bi bi-info-circle"></i></span>
                    <h2 class="h5 fw-bold mt-3">Important note</h2>
                    <p class="text-muted mb-0">This project is for learning and material donation workflows. For real community use, verify donations, recipient needs, pickup logistics, and local safety rules.</p>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne" aria-expanded="true" aria-controls="faqOne">
                                Who can donate materials?
                            </button>
                        </h2>
                        <div id="faqOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Any registered user can list reusable materials. The offer stores category, item name, condition, quantity, transfer method, collection center, notes, and availability.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTwo" aria-expanded="false" aria-controls="faqTwo">
                                How do I search for donated items?
                            </button>
                        </h2>
                        <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Open Find Materials, choose the category or item name, and review available donation cards with donor contact and collection center information.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqThree" aria-expanded="false" aria-controls="faqThree">
                                Can collection centers be managed?
                            </button>
                        </h2>
                        <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Admin users can add, edit, and delete collection center records from the admin dashboard. Donation offers, requests, and donation records can reference a center.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFour" aria-expanded="false" aria-controls="faqFour">
                                Are passwords secure?
                            </button>
                        </h2>
                        <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. New passwords are stored with PHP password_hash using bcrypt, and login checks use password_verify. SQL writes use prepared statements.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqFive" aria-expanded="false" aria-controls="faqFive">
                                What is the admin login?
                            </button>
                        </h2>
                        <div id="faqFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                After importing the SQL file, use admin@aidconnect.local with password password. Change this password after testing.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
