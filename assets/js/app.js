/**
 * Product Inventory Application Logic
 *
 * Handles Ajax communication, client validation, dynamic table rendering,
 * and inline/modal editing (Extra Credit).
 */

document.addEventListener('DOMContentLoaded', function () {
    const productForm = document.getElementById('productForm');
    const editForm = document.getElementById('editForm');
    const productsTableBody = document.getElementById('productsTableBody');
    const productsTableFoot = document.getElementById('productsTableFoot');
    const recordCountBadge = document.getElementById('recordCountBadge');
    const alertContainer = document.getElementById('alertContainer');
    const btnRefresh = document.getElementById('btnRefresh');
    const editModalEl = document.getElementById('editModal');
    const editModal = new bootstrap.Modal(editModalEl);

    // Initial load
    fetchProducts();

    // Refresh button click
    btnRefresh.addEventListener('click', function () {
        fetchProducts();
    });

    // Form submission
    productForm.addEventListener('submit', function (e) {
        e.preventDefault();
        clearValidationErrors('productForm');

        const productName = document.getElementById('product_name').value.trim();
        const quantity = document.getElementById('quantity').value;
        const price = document.getElementById('price').value;

        // Client-side validation
        let hasError = false;
        if (!productName) {
            showFieldError('product_name', 'Please provide a product name.');
            hasError = true;
        }
        if (quantity === '' || parseInt(quantity, 10) < 0) {
            showFieldError('quantity', 'Quantity must be 0 or greater.');
            hasError = true;
        }
        if (price === '' || parseFloat(price) <= 0) {
            showFieldError('price', 'Price must be greater than zero.');
            hasError = true;
        }

        if (hasError) return;

        // Submit via Ajax
        const btnSubmit = document.getElementById('btnSubmit');
        const submitSpinner = document.getElementById('submitSpinner');
        const submitIcon = document.getElementById('submitIcon');

        btnSubmit.disabled = true;
        submitSpinner.classList.remove('d-none');
        submitIcon.classList.add('d-none');

        const payload = {
            product_name: productName,
            quantity: parseInt(quantity, 10),
            price: parseFloat(price)
        };

        fetch('api.php?action=store', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    showAlert('success', response.message || 'Product successfully recorded!');
                    productForm.reset();
                    renderTable(response.data, response.sum_total);
                } else {
                    if (response.errors) {
                        Object.keys(response.errors).forEach(field => {
                            showFieldError(field, response.errors[field]);
                        });
                    } else {
                        showAlert('danger', response.message || 'Failed to add product.');
                    }
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('danger', 'Network or server error occurred.');
            })
            .finally(() => {
                btnSubmit.disabled = false;
                submitSpinner.classList.add('d-none');
                submitIcon.classList.remove('d-none');
            });
    });

    // Edit form submission (Extra credit)
    editForm.addEventListener('submit', function (e) {
        e.preventDefault();
        clearValidationErrors('editForm');

        const id = document.getElementById('edit_id').value;
        const productName = document.getElementById('edit_product_name').value.trim();
        const quantity = document.getElementById('edit_quantity').value;
        const price = document.getElementById('edit_price').value;

        let hasError = false;
        if (!productName) {
            showFieldError('edit_product_name', 'Please provide a product name.');
            hasError = true;
        }
        if (quantity === '' || parseInt(quantity, 10) < 0) {
            showFieldError('edit_quantity', 'Quantity must be 0 or greater.');
            hasError = true;
        }
        if (price === '' || parseFloat(price) <= 0) {
            showFieldError('edit_price', 'Price must be greater than zero.');
            hasError = true;
        }

        if (hasError) return;

        const btnUpdate = document.getElementById('btnUpdate');
        const updateSpinner = document.getElementById('updateSpinner');

        btnUpdate.disabled = true;
        updateSpinner.classList.remove('d-none');

        const payload = {
            id: id,
            product_name: productName,
            quantity: parseInt(quantity, 10),
            price: parseFloat(price)
        };

        fetch('api.php?action=update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    editModal.hide();
                    showAlert('success', response.message || 'Product updated successfully!');
                    renderTable(response.data, response.sum_total);
                } else {
                    showAlert('danger', response.message || 'Failed to update product.');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('danger', 'Error updating product.');
            })
            .finally(() => {
                btnUpdate.disabled = false;
                updateSpinner.classList.add('d-none');
            });
    });

    // Fetch and render products
    function fetchProducts() {
        fetch('api.php?action=list')
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    renderTable(response.data, response.sum_total);
                } else {
                    showEmptyState('Error loading products from server.');
                }
            })
            .catch(err => {
                console.error(err);
                showEmptyState('Unable to communicate with the server.');
            });
    }

    // Render table rows and footer sum
    function renderTable(products, sumTotal) {
        recordCountBadge.textContent = `${products.length} ${products.length === 1 ? 'Record' : 'Records'}`;

        if (!products || products.length === 0) {
            showEmptyState('No products submitted yet. Use the form above to add your first product.');
            productsTableFoot.innerHTML = '';
            return;
        }

        let rowsHtml = '';
        products.forEach(p => {
            const priceFormatted = formatCurrency(p.price);
            const totalFormatted = formatCurrency(p.total_value);

            rowsHtml += `
                <tr id="row_${escapeHtml(p.id)}">
                    <td class="px-4 fw-medium text-dark">${escapeHtml(p.product_name)}</td>
                    <td class="px-4 text-end">${parseInt(p.quantity, 10).toLocaleString()}</td>
                    <td class="px-4 text-end">$${priceFormatted}</td>
                    <td class="px-4 text-center text-muted">
                        <span class="badge bg-light text-dark border">
                            <i class="bi bi-clock me-1"></i>${escapeHtml(p.datetime_submitted)}
                        </span>
                    </td>
                    <td class="px-4 text-end fw-semibold text-primary">$${totalFormatted}</td>
                    <td class="px-4 text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-primary btn-action btn-edit" 
                                    data-id="${escapeHtml(p.id)}" 
                                    data-name="${escapeHtml(p.product_name)}" 
                                    data-qty="${p.quantity}" 
                                    data-price="${p.price}" 
                                    title="Edit Product">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-action btn-delete" 
                                    data-id="${escapeHtml(p.id)}" 
                                    title="Delete Product">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        productsTableBody.innerHTML = rowsHtml;

        // Sum Total Footer Row (Strict Requirement)
        const sumFormatted = formatCurrency(sumTotal);
        productsTableFoot.innerHTML = `
            <tr class="sum-total-row">
                <td colspan="4" class="px-4 text-uppercase">Sum Total of All Total Values:</td>
                <td class="px-4 text-end text-primary fw-bold fs-5">$${sumFormatted}</td>
                <td class="px-4 text-center">
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        <i class="bi bi-check-all me-1"></i>Calculated
                    </span>
                </td>
            </tr>
        `;

        // Attach action handlers
        attachActionListeners();
    }

    // Attach Edit and Delete buttons
    function attachActionListeners() {
        // Edit buttons
        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const qty = this.getAttribute('data-qty');
                const price = this.getAttribute('data-price');

                document.getElementById('edit_id').value = id;
                document.getElementById('edit_product_name').value = name;
                document.getElementById('edit_quantity').value = qty;
                document.getElementById('edit_price').value = price;

                clearValidationErrors('editForm');
                editModal.show();
            });
        });

        // Delete buttons
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                if (confirm('Are you sure you want to delete this product?')) {
                    deleteProduct(id);
                }
            });
        });
    }

    // Delete product Ajax call
    function deleteProduct(id) {
        fetch('api.php?action=delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id })
        })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    showAlert('info', 'Product removed.');
                    renderTable(response.data, response.sum_total);
                } else {
                    showAlert('danger', response.message || 'Failed to delete product.');
                }
            })
            .catch(err => {
                console.error(err);
                showAlert('danger', 'Error connecting to server.');
            });
    }

    // Display empty table state
    function showEmptyState(message) {
        productsTableBody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                    ${escapeHtml(message)}
                </td>
            </tr>
        `;
    }

    // Helpers
    function showAlert(type, message) {
        alertContainer.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : (type === 'danger' ? 'exclamation-triangle-fill' : 'info-circle-fill')} me-2"></i>
                ${escapeHtml(message)}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        setTimeout(() => {
            const current = alertContainer.querySelector('.alert');
            if (current) {
                bootstrap.Alert.getOrCreateInstance(current).close();
            }
        }, 5000);
    }

    function showFieldError(field, message) {
        const input = document.getElementById(field);
        const feedback = document.getElementById('error_' + field);
        if (input) input.classList.add('is-invalid');
        if (feedback) feedback.textContent = message;
    }

    function clearValidationErrors(formId) {
        const form = document.getElementById(formId);
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
    }

    function formatCurrency(val) {
        const num = parseFloat(val) || 0;
        return num.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});
