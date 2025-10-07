document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Password validation
        const password = document.getElementById('password').value;
        if (password.length < 8) {
            alert('Password must be at least 8 characters long');
            isValid = false;
        }
        
        if (!/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(password)) {
            alert('Password must contain at least one uppercase letter, one lowercase letter, and one number');
            isValid = false;
        }
        
        // Phone validation (Pakistani format)
        const phone = document.querySelector('input[name="phone"]').value;
        if (!/^(\+92|0)[0-9]{10}$/.test(phone)) {
            alert('Please enter a valid Pakistani phone number');
            isValid = false;
        }
        
        // Consent validation
        const consent = document.getElementById('consent');
        if (!consent.checked) {
            alert('You must accept the Terms & Conditions');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
});