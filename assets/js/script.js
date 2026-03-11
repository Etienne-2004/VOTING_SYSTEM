// Voting System JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Select All functionality
    const selectAllCheckboxes = document.querySelectorAll('#selectAll');
    selectAllCheckboxes.forEach(selectAll => {
        selectAll.addEventListener('change', function() {
            const checkboxes = this.closest('table').querySelectorAll('input[type="checkbox"]:not(#selectAll)');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    });

    // Delete confirmation
    const deleteButtons = document.querySelectorAll('.delete-position, .delete-candidate, .delete-voter');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            const name = this.dataset.name || 'this item';
            
            if (confirm(`Are you sure you want to delete ${name}? This action cannot be undone.`)) {
                // Perform delete action (you'll need to implement this)
                console.log(`Deleting item ${id}`);
            }
        });
    });

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });

    // Password strength indicator
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        input.addEventListener('input', function() {
            const password = this.value;
            const strength = checkPasswordStrength(password);
            
            // Remove existing strength indicators
            this.parentNode.querySelectorAll('.password-strength').forEach(el => el.remove());
            
            // Add strength indicator
            const strengthDiv = document.createElement('div');
            strengthDiv.className = 'password-strength mt-1 small';
            
            if (password.length === 0) {
                strengthDiv.innerHTML = '';
            } else if (strength === true) {
                strengthDiv.innerHTML = '<span class="text-success">✓ Strong password</span>';
            } else {
                strengthDiv.innerHTML = `<span class="text-danger">⚠ ${strength}</span>`;
            }
            
            this.parentNode.appendChild(strengthDiv);
        });
    });

    // Phone number formatting
    const phoneInputs = document.querySelectorAll('input[pattern="07[38]\\d{7}"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
            
            if (this.value.length === 10 && !this.value.match(/^07[38]/)) {
                this.setCustomValidity('Phone number must start with 078 or 073');
            } else {
                this.setCustomValidity('');
            }
        });
    });

    // Auto-capitalize names
    const nameInputs = document.querySelectorAll('input[pattern="[A-Za-z ]+"]');
    nameInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^A-Za-z ]/g, '');
            
            // Capitalize first letter of each word
            if (this.value.length > 0) {
                this.value = this.value.toLowerCase().replace(/\b\w/g, l => l.toUpperCase());
            }
        });
    });

    // File upload validation
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Check file size (50KB max)
                if (file.size > 50 * 1024) {
                    alert('File size must be less than 50KB');
                    this.value = '';
                    return;
                }
                
                // Check file type
                if (!file.type.match('image/jpeg') && !file.type.match('image/jpg')) {
                    alert('Only JPG images are allowed');
                    this.value = '';
                    return;
                }
            }
        });
    });
});

// Password strength checker
function checkPasswordStrength(password) {
    if (password.length < 8) {
        return "Password must be at least 8 characters long";
    }
    if (!/[A-Z]/.test(password)) {
        return "Password must contain at least one uppercase letter";
    }
    if (!/[a-z]/.test(password)) {
        return "Password must contain at least one lowercase letter";
    }
    if (!/[0-9]/.test(password)) {
        return "Password must contain at least one number";
    }
    if (!/[^A-Za-z0-9]/.test(password)) {
        return "Password must contain at least one special character";
    }
    return true;
}

// Show loading state on buttons
function showLoading(button) {
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="loading-spinner"></span> Loading...';
    button.disabled = true;
    
    return function() {
        button.innerHTML = originalText;
        button.disabled = false;
    };
}

// AJAX helper function
function ajaxRequest(url, data, callback) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                callback(JSON.parse(xhr.responseText));
            } else {
                console.error('Request failed');
            }
        }
    };
    
    const formData = new URLSearchParams();
    for (const key in data) {
        formData.append(key, data[key]);
    }
    
    xhr.send(formData);
}