// Function to toggle between Login and Register forms
function toggleForm(formType) {
    // Prevent default anchor click behavior if called from an <a> tag
    if (event) {
        event.preventDefault();
    }

    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (formType === 'register') {
        loginForm.classList.remove('active');
        registerForm.classList.add('active');
    } else if (formType === 'login') {
        registerForm.classList.remove('active');
        loginForm.classList.add('active');
    }
}