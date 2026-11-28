<?php
$productCount = 20;
$customerCount = 20;
$staffCount = 10;
$orderCount = 10;

if (class_exists('Database')) {
    try {
        $dbConn = (new Database())->getConnection();
        $productCount  = (int) $dbConn->query("SELECT COUNT(*) FROM tbl_products_a223500")->fetchColumn();
        $customerCount = (int) $dbConn->query("SELECT COUNT(*) FROM tbl_customers_a223500")->fetchColumn();
        $staffCount    = (int) $dbConn->query("SELECT COUNT(*) FROM tbl_staffs_a223500")->fetchColumn();
        $orderCount    = (int) $dbConn->query("SELECT COUNT(*) FROM tbl_orders_a223500")->fetchColumn();
    } catch (Throwable $e) {
        // Fallback to seeded defaults if unavailable
    }
}

ob_start();
?>

<!-- Welcome Banner -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-primary mb-2">Canva Social Media Templates</span>
                <h2 class="display-6 fw-bold mb-2">Welcome to CanvaCraft Studio</h2>
                <p class="lead text-muted mb-3">
                    Your all-in-one digital inventory platform for customizable Canva social media templates, carousels, stories, and visual branding assets.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-primary">
                        <i class="bi bi-box-seam me-1"></i>Explore Templates
                    </a>
                    <a href="<?= BASE_URL ?>ordercontroller" class="btn btn-outline-secondary">
                        <i class="bi bi-cart me-1"></i>View Orders
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <div class="p-3 bg-light rounded-circle d-inline-block border">
                    <i class="bi bi-palette2 text-primary" style="font-size: 5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3 text-primary">
                    <i class="bi bi-images fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Templates</h6>
                    <h3 class="fw-bold mb-0"><?= htmlspecialchars((string) $productCount) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success">
                    <i class="bi bi-people fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Customers</h6>
                    <h3 class="fw-bold mb-0"><?= htmlspecialchars((string) $customerCount) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3 text-warning">
                    <i class="bi bi-person-badge fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Staff Members</h6>
                    <h3 class="fw-bold mb-0"><?= htmlspecialchars((string) $staffCount) ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3 text-info">
                    <i class="bi bi-cart-check fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0">Total Orders</h6>
                    <h3 class="fw-bold mb-0"><?= htmlspecialchars((string) $orderCount) ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template Preview Section -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-images text-primary me-2"></i>
                    Template Previews
                </h5>
                <small class="text-muted">Featured presentation templates available in the catalog</small>
            </div>
            <div class="col-auto">
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-grid me-1"></i>View All in Catalog &rarr;
                </a>
            </div>
        </div>

        <hr>

        <div class="row g-4">
            <!-- Template 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border">
                    <img src="<?= BASE_URL ?>images/1a.png" class="card-img-top border-bottom" alt="Grey Bold Minimalist Project Proposal Presentation">
                    <div class="card-body d-flex flex-column p-3">
                        <span class="badge bg-primary align-self-start mb-2">Presentation</span>
                        <h6 class="card-title fw-bold mb-1">Grey Bold Minimalist Project Proposal</h6>
                        <small class="text-muted mb-3">Studio Luxe &bull; 3 Slides</small>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">RM 18.00</span>
                            <a href="<?= BASE_URL ?>productcontroller" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border">
                    <img src="<?= BASE_URL ?>images/2a.png" class="card-img-top border-bottom" alt="Blue White Modern UI Core Style Social Media Manager Portfolio Presentation">
                    <div class="card-body d-flex flex-column p-3">
                        <span class="badge bg-primary align-self-start mb-2">Presentation</span>
                        <h6 class="card-title fw-bold mb-1">Blue White Modern UI Portfolio</h6>
                        <small class="text-muted mb-3">PixelVibe &bull; 3 Slides</small>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">RM 22.00</span>
                            <a href="<?= BASE_URL ?>productcontroller" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border">
                    <img src="<?= BASE_URL ?>images/3a.png" class="card-img-top border-bottom" alt="Blue Bold Project Proposal Presentation">
                    <div class="card-body d-flex flex-column p-3">
                        <span class="badge bg-primary align-self-start mb-2">Presentation</span>
                        <h6 class="card-title fw-bold mb-1">Blue Bold Project Proposal</h6>
                        <small class="text-muted mb-3">CanvaCraft &bull; 5 Slides</small>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">RM 20.00</span>
                            <a href="<?= BASE_URL ?>productcontroller" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border">
                    <img src="<?= BASE_URL ?>images/4a.png" class="card-img-top border-bottom" alt="Red and Beige Bold Modern Professional Business Pitch Deck Presentation">
                    <div class="card-body d-flex flex-column p-3">
                        <span class="badge bg-primary align-self-start mb-2">Presentation</span>
                        <h6 class="card-title fw-bold mb-1">Red &amp; Beige Bold Pitch Deck</h6>
                        <small class="text-muted mb-3">Minimalist Lab &bull; 5 Slides</small>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">RM 25.00</span>
                            <a href="<?= BASE_URL ?>productcontroller" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye me-1"></i>View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features & Module Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-box-seam-fill text-primary fs-1 mb-3 d-block"></i>
                <h5 class="card-title">Templates Catalog</h5>
                <p class="card-text text-muted small">Manage Canva templates, formats, niche categories, and prices.</p>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-sm btn-outline-primary stretched-link">Manage Products</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-people-fill text-success fs-1 mb-3 d-block"></i>
                <h5 class="card-title">Customer Base</h5>
                <p class="card-text text-muted small">Track registered customers and their contact details.</p>
                <a href="<?= BASE_URL ?>customercontroller" class="btn btn-sm btn-outline-success stretched-link">Manage Customers</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-person-badge-fill text-warning fs-1 mb-3 d-block"></i>
                <h5 class="card-title">Staff Management</h5>
                <p class="card-text text-muted small">Manage staff members and support representatives.</p>
                <a href="<?= BASE_URL ?>staffcontroller" class="btn btn-sm btn-outline-warning stretched-link">Manage Staffs</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center p-4">
                <i class="bi bi-receipt-cutoff text-info fs-1 mb-3 d-block"></i>
                <h5 class="card-title">Orders &amp; Invoices</h5>
                <p class="card-text text-muted small">Process orders, add items, and generate printable invoices.</p>
                <a href="<?= BASE_URL ?>ordercontroller" class="btn btn-sm btn-outline-info stretched-link">Manage Orders</a>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
