<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-primary">Product Inventory</h1>
                <p class="lead text-muted">Manage your product stock with ease</p>
            </div>
        </div>

        <!-- Add Product Form -->
        <div class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Product</h5>
            </div>
            <div class="card-body">
                <form id="productForm" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="product_name" class="form-label fw-semibold">Product Name</label>
                            <input type="text" class="form-control" id="product_name" name="product_name" required>
                            <div class="invalid-feedback">Please enter a product name.</div>
                        </div>
                        <div class="col-md-3">
                            <label for="quantity" class="form-label fw-semibold">Quantity in Stock</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="0" required>
                            <div class="invalid-feedback">Please enter a valid quantity.</div>
                        </div>
                        <div class="col-md-3">
                            <label for="price" class="form-label fw-semibold">Price per Item ($)</label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                            <div class="invalid-feedback">Please enter a valid price.</div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                                <span class="spinner-border spinner-border-sm d-none" id="submitSpinner"></span>
                                Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Inventory Records</h5>
                <span class="badge bg-light text-dark" id="recordCount">0 records</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0" id="productsTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Product Name</th>
                                <th class="text-center">Quantity in Stock</th>
                                <th class="text-end">Price per Item</th>
                                <th class="text-center">Datetime Submitted</th>
                                <th class="text-end">Total Value</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productsBody">
                            <tr id="emptyRow">
                                <td colspan="6" class="text-center text-muted py-4">No products added yet.</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-group-divider">
                            <tr class="table-primary fw-bold">
                                <td colspan="4" class="text-end fs-5">Total Sum:</td>
                                <td class="text-end fs-5 text-success" id="totalSum">$0.00</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm" class="needs-validation" novalidate>
                        <input type="hidden" id="edit_id">
                        <div class="mb-3">
                            <label for="edit_product_name" class="form-label fw-semibold">Product Name</label>
                            <input type="text" class="form-control" id="edit_product_name" required>
                            <div class="invalid-feedback">Please enter a product name.</div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_quantity" class="form-label fw-semibold">Quantity in Stock</label>
                            <input type="number" class="form-control" id="edit_quantity" min="0" required>
                            <div class="invalid-feedback">Please enter a valid quantity.</div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_price" class="form-label fw-semibold">Price per Item ($)</label>
                            <input type="number" class="form-control" id="edit_price" step="0.01" min="0" required>
                            <div class="invalid-feedback">Please enter a valid price.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="saveEditBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="editSpinner"></span>
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto" id="toastTitle">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>