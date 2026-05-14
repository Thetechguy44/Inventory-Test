document.addEventListener('DOMContentLoaded', function() {
    const productForm = document.getElementById('productForm');
    const productsBody = document.getElementById('productsBody');
    const totalSumEl = document.getElementById('totalSum');
    const recordCountEl = document.getElementById('recordCount');
    const submitBtn = document.getElementById('submitBtn');
    const submitSpinner = document.getElementById('submitSpinner');
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const saveEditBtn = document.getElementById('saveEditBtn');
    const editSpinner = document.getElementById('editSpinner');
    const toastEl = document.getElementById('liveToast');
    const toast = new bootstrap.Toast(toastEl);
    
    // Load initial data
    loadProducts();
    
    // Form submission
    productForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (!productForm.checkValidity()) {
            productForm.classList.add('was-validated');
            return;
        }
        
        const formData = {
            product_name: document.getElementById('product_name').value,
            quantity: parseInt(document.getElementById('quantity').value),
            price: parseFloat(document.getElementById('price').value)
        };
        
        setLoading(submitBtn, submitSpinner, true);
        
        try {
            const response = await fetch('/api/products', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (response.ok) {
                showToast('Success', 'Product added successfully!');
                productForm.reset();
                productForm.classList.remove('was-validated');
                loadProducts();
            } else {
                showToast('Error', result.error || 'Failed to add product');
            }
        } catch (error) {
            showToast('Error', 'Network error occurred');
        } finally {
            setLoading(submitBtn, submitSpinner, false);
        }
    });
    
    // Load products
    async function loadProducts() {
        try {
            const response = await fetch('/api/products');
            const data = await response.json();
            
            renderProducts(data.products, data.total_sum);
        } catch (error) {
            showToast('Error', 'Failed to load products');
        }
    }
    
    // Render products table
    function renderProducts(products, totalSum) {
        productsBody.innerHTML = '';
        
        if (products.length === 0) {
            productsBody.innerHTML = `
                <tr id="emptyRow">
                    <td colspan="6" class="text-center text-muted py-4">No products added yet.</td>
                </tr>
            `;
            recordCountEl.textContent = '0 records';
            totalSumEl.textContent = '$0.00';
            return;
        }
        
        recordCountEl.textContent = `${products.length} record${products.length !== 1 ? 's' : ''}`;
        
        products.forEach(product => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="fw-semibold">${escapeHtml(product.product_name)}</td>
                <td class="text-center">${product.quantity}</td>
                <td class="text-end">$${parseFloat(product.price).toFixed(2)}</td>
                <td class="text-center text-muted">${formatDate(product.datetime_submitted)}</td>
                <td class="text-end fw-bold text-success">$${parseFloat(product.total_value).toFixed(2)}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-outline-warning edit-btn" data-id="${product.id}">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                </td>
            `;
            productsBody.appendChild(row);
        });
        
        totalSumEl.textContent = '$' + parseFloat(totalSum).toFixed(2);
        
        // Attach edit listeners
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                openEditModal(this.dataset.id);
            });
        });
    }
    
    // Open edit modal
    async function openEditModal(id) {
        const products = await fetch('/api/products').then(r => r.json());
        const product = products.products.find(p => p.id === id);
        
        if (!product) return;
        
        document.getElementById('edit_id').value = product.id;
        document.getElementById('edit_product_name').value = product.product_name;
        document.getElementById('edit_quantity').value = product.quantity;
        document.getElementById('edit_price').value = product.price;
        
        editModal.show();
    }
    
    // Save edit
    saveEditBtn.addEventListener('click', async function() {
        const editForm = document.getElementById('editForm');
        
        if (!editForm.checkValidity()) {
            editForm.classList.add('was-validated');
            return;
        }
        
        const id = document.getElementById('edit_id').value;
        const formData = {
            product_name: document.getElementById('edit_product_name').value,
            quantity: parseInt(document.getElementById('edit_quantity').value),
            price: parseFloat(document.getElementById('edit_price').value)
        };
        
        setLoading(saveEditBtn, editSpinner, true);
        
        try {
            const response = await fetch(`/api/products/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            
            if (response.ok) {
                showToast('Success', 'Product updated successfully!');
                editModal.hide();
                editForm.classList.remove('was-validated');
                loadProducts();
            } else {
                showToast('Error', result.error || 'Failed to update product');
            }
        } catch (error) {
            showToast('Error', 'Network error occurred');
        } finally {
            setLoading(saveEditBtn, editSpinner, false);
        }
    });
    
    // Helper functions
    function setLoading(btn, spinner, loading) {
        btn.disabled = loading;
        spinner.classList.toggle('d-none', !loading);
    }
    
    function showToast(title, message) {
        document.getElementById('toastTitle').textContent = title;
        document.getElementById('toastMessage').textContent = message;
        toastEl.classList.toggle('bg-danger', title === 'Error');
        toastEl.classList.toggle('text-white', title === 'Error');
        toast.show();
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleString();
    }
});