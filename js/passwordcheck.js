document.addEventListener('DOMContentLoaded', function () {
    const password        = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const matchMsg        = document.getElementById('pw-match-msg');
    const submitBtn       = document.getElementById('submit-btn');

    function checkPasswords() {
        if (confirmPassword.value === '') {
            matchMsg.textContent = '';
            submitBtn.disabled = false;
            return;
        }
        if (password.value === confirmPassword.value) {
            matchMsg.textContent = '✅ Passwords match';
            matchMsg.style.color = 'green';
            submitBtn.disabled = false;
        } else {
            matchMsg.textContent = '❌ Passwords do not match';
            matchMsg.style.color = 'red';
            submitBtn.disabled = true;
        }
    }

    if (password && confirmPassword) {
        password.addEventListener('input', checkPasswords);
        confirmPassword.addEventListener('input', checkPasswords);
    }
});