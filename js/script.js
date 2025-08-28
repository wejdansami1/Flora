// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Quantity input validation and increment/decrement
    const quantityInputs = document.querySelectorAll('.quantity-input');
    
    quantityInputs.forEach(input => {
        // Get min, max values if they exist
        const min = input.getAttribute('min') ? parseInt(input.getAttribute('min'), 10) : 1;
        const max = input.getAttribute('max') ? parseInt(input.getAttribute('max'), 10) : 99;
        
        // Add event listener for input validation
        input.addEventListener('change', function() {
            let value = parseInt(this.value, 10);
            
            // Ensure value is a number
            if (isNaN(value)) {
                value = min;
            }
            
            // Enforce min and max boundaries
            if (value < min) {
                value = min;
            }
            if (value > max) {
                value = max;
            }
            
            // Update input value
            this.value = value;
        });
        
        // Find increment and decrement buttons related to this input
        const parent = input.parentElement;
        const decrementBtn = parent.querySelector('.quantity-decrement');
        const incrementBtn = parent.querySelector('.quantity-increment');
        
        if (decrementBtn) {
            decrementBtn.addEventListener('click', function() {
                let value = parseInt(input.value, 10);
                if (value > min) {
                    input.value = value - 1;
                    // Trigger change event
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
        
        if (incrementBtn) {
            incrementBtn.addEventListener('click', function() {
                let value = parseInt(input.value, 10);
                if (value < max) {
                    input.value = value + 1;
                    // Trigger change event
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
    });
    
    // Help popup functionality
    const helpIcon = document.querySelector('.help-icon');
    if (helpIcon) {
        helpIcon.addEventListener('click', function() {
            const helpModal = new bootstrap.Modal(document.getElementById('helpModal'));
            helpModal.show();
        });
    }
    
    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });
    
    // Auto-hide alert messages after 5 seconds
    const alertMessages = document.querySelectorAll('.alert');
    alertMessages.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Product image zoom effect on hover
    const productImages = document.querySelectorAll('.product-detail-image');
    productImages.forEach(img => {
        img.addEventListener('mouseover', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        img.addEventListener('mouseout', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Cart quantity update with AJAX
    const cartUpdateForms = document.querySelectorAll('.cart-update-form');
    cartUpdateForms.forEach(form => {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const formData = new FormData(this);
            const productId = formData.get('product_id');
            const quantity = formData.get('quantity');
            
            fetch('update_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update subtotal
                    const subtotalElement = document.getElementById(`subtotal-${productId}`);
                    if (subtotalElement) {
                        subtotalElement.textContent = data.subtotal;
                    }
                    
                    // Update cart total
                    const cartTotalElement = document.getElementById('cart-total');
                    if (cartTotalElement) {
                        cartTotalElement.textContent = data.cart_total;
                    }
                    
                    // Update cart count
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cart_count;
                    }
                    
                    // Show success message
                    const alertElement = document.createElement('div');
                    alertElement.className = 'alert alert-success alert-dismissible fade show';
                    alertElement.role = 'alert';
                    alertElement.innerHTML = `
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                    
                    const cartContainer = document.querySelector('.cart-container');
                    cartContainer.prepend(alertElement);
                    
                    // Auto hide after 3 seconds
                    setTimeout(() => {
                        alertElement.remove();
                    }, 3000);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });
});