document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('login-form-submit');
    const idInput = document.getElementById('studentID');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', () => {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
        });
    }

    if (submitBtn && idInput && passwordInput) {
        submitBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (!idInput.value.trim() || !passwordInput.value.trim()) {
                alert('Please enter your Student ID/Email and Password.');
                return;
            }
            alert(`Signing in as ${idInput.value.trim()}...`);
        });
    }
});