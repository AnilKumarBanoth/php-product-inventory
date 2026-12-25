<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory Management | PHP Skills Test</title>
    <!-- Twitter Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
            <i class="bi bi-box-seam me-2"></i> Product Inventory System
        </a>
        <span class="badge bg-light text-primary fs-6 py-2 px-3 fw-semibold">
            <i class="bi bi-database me-1"></i> XML &amp; JSON Storage
        </span>
    </div>
</nav>

<div class="container py-5">
    <!-- Feedback Alerts Container -->
    <div id="alertContainer"></div>

    <!-- Product Input Form Card -->
    <div class="card shadow-sm border-0 mb-5 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 text-dark fw-bold">
                <i class="bi bi-plus-circle-fill text-primary me-2"></i> Add New Product
            </h5>
        </div>
        <div class="card-body p-4">
            <form id="productForm" novalidate>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label for="product_name" class="form-label fw-semibold">
                            Product Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-tag"></i></span>
                            <input type="text" class="form-control" id="product_name" name="product_name" 
                                   placeholder="e.g. Wireless Noise-Cancelling Headphones" required>
                        </div>
                        <div class="invalid-feedback" id="error_product_name"></div>
                    </div>

                    <div class="col-md-3">
                        <label for="quantity" class="form-label fw-semibold">
                            Quantity in Stock <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-boxes"></i></span>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   placeholder="e.g. 25" min="0" step="1" required>
                        </div>
                        <div class="invalid-feedback" id="error_quantity"></div>
                    </div>

                    <div class="col-md-4">
                        <label for="price" class="form-label fw-semibold">
                            Price per Item ($) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-currency-dollar"></i></span>
                            <input type="number" class="form-control" id="price" name="price" 
                                   placeholder="e.g. 79.99" min="0.01" step="0.01" required>
                        </div>
                        <div class="invalid-feedback" id="error_price"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="reset" class="btn btn-outline-secondary me-2 px-4">
                        <i class="bi bi-x-circle me-1"></i> Clear
                    </button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold" id="btnSubmit">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="submitSpinner"></span>
                        <i class="bi bi-check2-circle me-1" id="submitIcon"></i> Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Records Table Card -->
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-dark fw-bold">
                <i class="bi bi-table text-primary me-2"></i> Submitted Product Records
            </h5>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge bg-secondary-subtle text-secondary border px-3 py-2" id="recordCountBadge">
                    0 Records
                </span>
                <button class="btn btn-sm btn-outline-primary" id="btnRefresh" title="Refresh Table">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="productsTable">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="py-3 px-4">Product name</th>
                        <th scope="col" class="py-3 px-4 text-end">Quantity in stock</th>
                        <th scope="col" class="py-3 px-4 text-end">Price per item</th>
                        <th scope="col" class="py-3 px-4 text-center">Datetime submitted</th>
                        <th scope="col" class="py-3 px-4 text-end">Total value number</th>
                        <th scope="col" class="py-3 px-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="productsTableBody">
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="spinner-border spinner-border-sm text-primary me-2"></div>
                            Loading product inventory...
                        </td>
                    </tr>
                </tbody>
                <tfoot class="table-group-divider" id="productsTableFoot">
                    <!-- Dynamic Sum Total Row will be inserted here -->
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Edit Product Modal (Extra Credit) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="editModalLabel">
                    <i class="bi bi-pencil-square me-2"></i> Edit Product
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" novalidate>
                <div class="modal-body p-4">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="mb-3">
                        <label for="edit_product_name" class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_product_name" name="product_name" required>
                        <div class="invalid-feedback" id="error_edit_product_name"></div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_quantity" class="form-label fw-semibold">Quantity in Stock <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_quantity" name="quantity" min="0" step="1" required>
                        <div class="invalid-feedback" id="error_edit_quantity"></div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_price" class="form-label fw-semibold">Price per Item ($) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="edit_price" name="price" min="0.01" step="0.01" required>
                        <div class="invalid-feedback" id="error_edit_price"></div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold" id="btnUpdate">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="updateSpinner"></span>
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Twitter Bootstrap 5.3 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Application Ajax JavaScript -->
<script src="assets/js/app.js"></script>

</body>
</html>
