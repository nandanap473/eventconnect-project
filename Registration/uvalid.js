function validateForm() {
    const email = document.forms["myForm"]["email"].value;
    const password = document.forms["myForm"]["password"].value;
    const confirmPassword = document.forms["myForm"]["confirm_password"].value;
    const mobileNumber = document.forms["myForm"]["phone"].value;

    // Email validation regex
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    // Password validation
    const passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
    if (!passwordPattern.test(password)) {
        alert("Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one number, and one special character.");
        return false;
    }

    // Confirm password validation
    if (password !== confirmPassword) {
        alert("Passwords do not match.");
        return false;
    }

    // Mobile number validation (10 digits, starts with 6-9 for Indian numbers)
    const phonePattern = /^[6-9]\d{9}$/;
    if (!phonePattern.test(mobileNumber)) {
        alert("Please enter a valid 10-digit mobile number starting with 6, 7, 8, or 9.");
        return false;
    }

     // Debugging steps: Log values
     console.log('Email:', email);
     console.log('Password:', password);
     console.log('Mobile Number:', mobileNumber);

    return true; // Form is valid
}
