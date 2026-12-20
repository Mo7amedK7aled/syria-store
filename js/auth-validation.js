document.addEventListener('DOMContentLoaded', () => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i;

    const setError = (field, message) => {
        const error = document.querySelector(`[data-error-for="${field.id}"]`);
        const wrapper = field.closest('.input-wrap');
        if (error) error.textContent = message || '';
        if (wrapper) {
            wrapper.classList.toggle('invalid', Boolean(message));
            wrapper.classList.toggle('valid', !message && field.value.trim() !== '');
        }
    };

    const validateField = (field) => {
        const value = field.value.trim();
        const rule = field.dataset.validate;

        if (rule === 'name') {
            if (value.length < 2) return setError(field, 'Must be at least 2 characters.'), false;
        }

        if (rule === 'email') {
            if (!emailRegex.test(value)) return setError(field, 'Enter a valid email address.'), false;
        }

        if (rule === 'password') {
            // Login only checks that something was typed: older passwords must keep working.
            if (value.length < 1) return setError(field, 'Please enter your password.'), false;
        }

        if (rule === 'new-password') {
            if (value.length < 8) return setError(field, 'Password must be at least 8 characters.'), false;
            if (!/[A-Z]/.test(value)) return setError(field, 'Password must contain at least one uppercase letter.'), false;
            if (!/[a-z]/.test(value)) return setError(field, 'Password must contain at least one lowercase letter.'), false;
            if (!/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(value)) return setError(field, 'Password must contain at least one special character (!@#$%^&*...).'), false;
            if (/\s/.test(value)) return setError(field, 'Password must not contain spaces.'), false;
        }

        if (rule === 'confirm-password') {
            const password = document.getElementById('password');
            if (value !== password.value) return setError(field, 'Passwords do not match.'), false;
        }

        setError(field, '');
        return true;
    };

    document.querySelectorAll('[data-toggle-password]').forEach(button => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.togglePassword);
            if (!target) return;
            const visible = target.type === 'text';
            target.type = visible ? 'password' : 'text';
            button.innerHTML = visible ? '<i class="fa-regular fa-eye"></i>' : '<i class="fa-regular fa-eye-slash"></i>';
            button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
        });
    });

    ['login-form', 'signup-form'].forEach(formId => {
        const form = document.getElementById(formId);
        if (!form) return;

        const fields = form.querySelectorAll('[data-validate]:not([type="checkbox"])');
        fields.forEach(field => {
            field.addEventListener('input', () => validateField(field));
            field.addEventListener('blur', () => validateField(field));
        });

        form.addEventListener('submit', (event) => {
            let ok = true;
            fields.forEach(field => {
                if (!validateField(field)) ok = false;
            });

            const terms = form.querySelector('#agree-terms');
            if (terms && !terms.checked) {
                const error = document.querySelector('[data-error-for="agree-terms"]');
                if (error) error.textContent = 'Please agree to the terms first.';
                ok = false;
            } else if (terms) {
                const error = document.querySelector('[data-error-for="agree-terms"]');
                if (error) error.textContent = '';
            }

            if (!ok) event.preventDefault();
        });
    });
});
