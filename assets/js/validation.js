/**
 * Client-side validation for instant feedback.
 * PHP validates everything again on the server, so this is only a convenience.
 */
(function () {
    'use strict';

    const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const USERNAME_RE = /^[A-Za-z0-9_]+$/;

    const rules = {
        '8+ characters': v => v.length >= 8,
        'A–Z': v => /[A-Z]/.test(v),
        'a–z': v => /[a-z]/.test(v),
        '0–9': v => /\d/.test(v),
        'a symbol': v => /[^A-Za-z0-9]/.test(v),
    };

    function setError(input, message) {
        const field = input.closest('.field');
        const box = document.getElementById(input.name + '-error');
        field.classList.toggle('has-error', !!message);
        field.classList.toggle('is-valid', !message && input.value !== '');
        if (box) box.textContent = message || '';
        input.setAttribute('aria-invalid', message ? 'true' : 'false');
        return !message;
    }

    // ---- Validators (mirror the PHP rules) ----
    const validators = {
        email(v) {
            v = v.trim();
            if (!v) return 'Email address is required.';
            if (!EMAIL_RE.test(v)) return 'Please enter a valid email address (e.g. name@example.com).';
            return '';
        },
        username(v) {
            v = v.trim();
            if (!v) return 'Username is required.';
            if (v.length < 3 || v.length > 20) return 'Username must be 3 to 20 characters.';
            if (!USERNAME_RE.test(v)) return 'Use only letters, numbers and underscores.';
            return '';
        },
        password(v, form) {
            if (!v) return 'Password is required.';
            if (form.id !== 'register-form') return '';
            const missing = Object.keys(rules).filter(k => !rules[k](v));
            return missing.length ? 'Password needs: ' + missing.join(', ') + '.' : '';
        },
        confirm_password(v, form) {
            if (!v) return 'Please confirm your password.';
            if (v !== form.password.value) return 'Passwords do not match.';
            return '';
        },
    };

    function validateInput(input, form) {
        const fn = validators[input.name];
        return fn ? setError(input, fn(input.value, form)) : true;
    }

    // ---- Live password requirements hint ----
    function updateStrength(form) {
        const hint = document.getElementById('password-hint');
        if (!hint) return;
        const v = form.password.value;
        const missing = Object.keys(rules).filter(k => !rules[k](v));
        hint.textContent = !v ? '8+ characters with A–Z, a–z, 0–9 & a symbol'
            : missing.length ? 'Still needs: ' + missing.join(', ')
            : 'Strong password ✓';
    }

    // ---- Show / hide password(s) ----
    document.querySelectorAll('.show-pass').forEach(btn => {
        btn.addEventListener('click', () => {
            const inputs = btn.dataset.targets.split(',').map(id => document.getElementById(id));
            const show = inputs[0].type === 'password';
            inputs.forEach(i => { i.type = show ? 'text' : 'password'; });
            btn.textContent = show ? 'hide' : 'show';
        });
    });

    // ---- Wire up forms ----
    document.querySelectorAll('#register-form, #login-form').forEach(form => {
        const inputs = Array.from(form.querySelectorAll('input[name]')).filter(i => validators[i.name]);

        inputs.forEach(input => {
            input.addEventListener('blur', () => validateInput(input, form));
            input.addEventListener('input', () => {
                if (input.closest('.field').classList.contains('has-error')) validateInput(input, form);
                if (input.name === 'password') {
                    updateStrength(form);
                    if (form.confirm_password && form.confirm_password.value) validateInput(form.confirm_password, form);
                }
            });
        });

        form.addEventListener('submit', e => {
            const allValid = inputs.map(i => validateInput(i, form)).every(Boolean);
            if (!allValid) {
                e.preventDefault();
                const first = form.querySelector('.has-error input');
                if (first) first.focus();
                return;
            }
            const btn = form.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.textContent = 'Please wait…';
        });

        if (form.password) updateStrength(form);
    });
})();
