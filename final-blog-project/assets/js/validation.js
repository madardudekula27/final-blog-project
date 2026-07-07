// Registration Form Validation
function validateRegister() {

    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();
    let confirm = document.getElementById("confirm_password").value.trim();

    if (name == "") {
        alert("Please enter your name");
        return false;
    }

    if (email == "") {
        alert("Please enter your email");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        alert("Enter a valid email address");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters");
        return false;
    }

    if (password != confirm) {
        alert("Passwords do not match");
        return false;
    }

    return true;
}


// Login Validation
function validateLogin() {

    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    if (email == "") {
        alert("Enter Email");
        return false;
    }

    if (password == "") {
        alert("Enter Password");
        return false;
    }

    return true;
}


// Blog Post Validation
function validatePost() {

    let title = document.getElementById("title").value.trim();
    let content = document.getElementById("content").value.trim();

    if (title == "") {
        alert("Title cannot be empty");
        return false;
    }

    if (content == "") {
        alert("Content cannot be empty");
        return false;
    }

    if (content.length < 20) {
        alert("Content should contain at least 20 characters");
        return false;
    }

    return true;
}