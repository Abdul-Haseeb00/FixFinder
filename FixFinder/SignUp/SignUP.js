const email = document.getElementById('email');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm-password');
        const emailFeedback = document.getElementById('email-feedback');
        const passwordFeedback = document.getElementById('password-feedback');
        const confirmPasswordFeedback = document.getElementById('confirm-password-feedback');

        email.addEventListener('input', () => {
            if (email.value.includes('@')) {
                emailFeedback.innerText = 'Valid email address';
                emailFeedback.className = 'feedback success';
                emailFeedback.style.display = 'block';
            } else {
                emailFeedback.textContent = 'Please enter a valid email address';
                emailFeedback.className = 'feedback error';
                emailFeedback.style.display = 'block';
            }
        });

        password.addEventListener('input', () => {
            if (password.value.length >= 8) {
                passwordFeedback.innerText = 'Strong password';
                passwordFeedback.className = 'feedback success';
                passwordFeedback.style.display = 'block';
            } else {
                passwordFeedback.innerText = 'Password must be at least 8 characters long';
                passwordFeedback.className = 'feedback error';
                passwordFeedback.style.display = 'block';
            }
        });

        confirmPassword.addEventListener('input', () => {
            if (confirmPassword.value === password.value) {
                confirmPasswordFeedback.textContent = 'Passwords match';
                confirmPasswordFeedback.className = 'feedback success';
                confirmPasswordFeedback.style.display = 'block';
            } else {
                confirmPasswordFeedback.textContent = 'Passwords do not match';
                confirmPasswordFeedback.className = 'feedback error';
                confirmPasswordFeedback.style.display = 'block';
            }
        });