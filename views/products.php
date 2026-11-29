<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track your Canva social media template catalog</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?= isset($aproduct) ? 'Edit Product' : 'Product Form' ?>
                </h5>
                <small class="text-muted">Fill in the details of a template</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num" value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Template Name" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price (RM) <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : '' ?>" required min="0" step="0.01">
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand / Creator <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $brands = ['CanvaCraft', 'Studio Luxe', 'PixelVibe', 'Minimalist Lab'];
                    $selectedBrand = $aproduct['fld_product_brand'] ?? '';
                    ?>
                    <select name="product_brand" id="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand) ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Custom categorical field 1: Format/Platform -->
                <div class="col-md-3">
                    <label for="product_format" class="form-label">Format / Platform <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $formats = [
                        'Presentation',
                        'Instagram Carousel',
                        'Instagram Story / Reels',
                        'LinkedIn Carousel',
                        'TikTok Graphic',
                        'Facebook Banner'
                    ];
                    $selectedFormat = $aproduct['fld_product_format'] ?? '';
                    ?>
                    <select name="product_format" id="product_format" class="form-select" required>
                        <option value="">Select Format</option>
                        <?php foreach ($formats as $format): ?>
                            <option value="<?= htmlspecialchars($format) ?>" <?= $selectedFormat === $format ? 'selected' : '' ?>><?= htmlspecialchars($format) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Custom categorical field 2: Niche/Theme -->
                <div class="col-md-3">
                    <label for="product_niche" class="form-label">Niche / Theme <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $niches = [
                        'Business & Marketing',
                        'Portfolio',
                        'Fashion & Beauty',
                        'Coaching & Education',
                        'Real Estate',
                        'Fitness & Wellness',
                        'E-Commerce'
                    ];
                    $selectedNiche = $aproduct['fld_product_niche'] ?? '';
                    ?>
                    <select name="product_niche" id="product_niche" class="form-select" required>
                        <option value="">Select Niche</option>
                        <?php foreach ($niches as $niche): ?>
                            <option value="<?= htmlspecialchars($niche) ?>" <?= $selectedNiche === $niche ? 'selected' : '' ?>><?= htmlspecialchars($niche) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="quantity" class="form-label">License Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : '' ?>" required min="0">
                </div>
                <div class="col-md-3">
                    <label for="product_image" class="form-label">Image Filename</label>
                    <input name="product_image" id="product_image" type="text" class="form-control" placeholder="e.g. 1a.png" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_image'] ?? '') : '' ?>">
                </div>
            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
                <?php if (isset($aproduct)): ?>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all Canva templates in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['fld_product_num']) ?></td>
                                <td><?= htmlspecialchars($product['fld_product_name']) ?></td>
                                <td>RM <?= number_format((float) $product['fld_product_price'], 2) ?></td>
                                <td><?= htmlspecialchars($product['fld_product_brand']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>productcontroller/edit/<?= rawurlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-warning" title="Edit Template">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>images/<?= htmlspecialchars($product['fld_product_image'] ?? '') ?>" target="_blank" class="btn btn-sm btn-info text-white" title="View Template Image">
                                        <i class="bi bi-image"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>productcontroller/delete/<?= rawurlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-danger" title="Delete Template" onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
