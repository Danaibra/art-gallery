import { Api } from '../api.js';
import { setBusy, setFieldError } from '../ui.js';

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const views = document.querySelectorAll('[data-view]');
const tabs = document.querySelectorAll('[data-tab]');
const resetTokenInput = document.getElementById('reset-token');

function showView(name) {
    let activeTab = 'login';
    if (name === 'register') {
        activeTab = 'register';
    }

    for (let i = 0; i < views.length; i++) {
        views[i].hidden = views[i].dataset.view !== name;
    }

    for (let i = 0; i < tabs.length; i++) {
        if (tabs[i].dataset.tab === activeTab) {
            tabs[i].classList.add('active');
            tabs[i].setAttribute('aria-current', 'true');
        } else {
            tabs[i].classList.remove('active');
            tabs[i].removeAttribute('aria-current');
        }
    }
}

function showMessage(element, text, colorClass) {
    element.textContent = text;
    element.classList.remove('text-danger', 'text-success');
    element.classList.add(colorClass);
}

function validateField(form, field) {
    const action = form.dataset.action;
    const value = field.value.trim();
    const raw = field.value;

    if (field.name === 'name') {
        return setFieldError(field, value === '' ? 'Please enter your name.' : '');
    }

    if (field.name === 'email') {
        if (value === '') {
            return setFieldError(field, 'Please enter your email address.');
        }
        return setFieldError(field, EMAIL_RE.test(value) ? '' : 'Please enter a valid email address.');
    }

    if (field.name === 'password') {
        if (raw.trim() === '') {
            return setFieldError(field, 'Please enter your password.');
        }
        if ((action === 'auth.register' || action === 'auth.reset') && raw.length < 8) {
            return setFieldError(field, 'Password must be at least 8 characters.');
        }
        return setFieldError(field, '');
    }

    if (field.name === 'confirm_password') {
        const pass = form.elements.namedItem('password').value;
        if (raw.trim() === '') {
            return setFieldError(field, 'Please confirm your password.');
        }
        return setFieldError(field, raw === pass ? '' : 'Passwords do not match.');
    }

    return true;
}

function validateForm(form) {
    let valid = true;
    const fields = form.querySelectorAll('input:not([type="hidden"])');
    for (let i = 0; i < fields.length; i++) {
        if (!validateField(form, fields[i])) {
            valid = false;
        }
    }
    return valid;
}

async function submitForm(form) {
    const message = form.querySelector('[data-message]');
    const button = form.querySelector('button[type="submit"]');

    message.textContent = '';
    if (!validateForm(form)) {
        return;
    }

    setBusy(button, true);

    try {
        const formData = new FormData(form);
        const data = {};
        formData.forEach(function (value, key) {
            data[key] = value;
        });

        const result = await Api.post(form.dataset.action, data);

        if (result.redirect) {
            location.href = result.redirect;
            return;
        }

        if (form.dataset.action === 'auth.reset') {
            form.reset();
            // Remove ?token=... from the URL bar after the password is reset
            const cleanUrl = new URL(location.href);
            cleanUrl.searchParams.delete('token');
            history.replaceState(null, '', cleanUrl.toString());
            showView('login');
            const loginMessage = document.querySelector('[data-view="login"] [data-message]');
            showMessage(loginMessage, result.message, 'text-success');
            return;
        }

        showMessage(message, result.message, 'text-success');
    } catch (error) {
        showMessage(message, error.message, 'text-danger');
    } finally {
        setBusy(button, false);
    }
}

const switchers = document.querySelectorAll('[data-show]');
for (let i = 0; i < switchers.length; i++) {
    switchers[i].addEventListener('click', function () {
        showView(switchers[i].dataset.show);
    });
}

const forms = document.querySelectorAll('form[data-action]');
for (let i = 0; i < forms.length; i++) {
    const form = forms[i];
    const fields = form.querySelectorAll('input:not([type="hidden"])');
    for (let j = 0; j < fields.length; j++) {
        const field = fields[j];
        field.addEventListener('input', function () {
            validateField(form, field);
            if (field.name === 'password' && form.elements.namedItem('confirm_password') && form.elements.namedItem('confirm_password').value !== '') {
                validateField(form, form.elements.namedItem('confirm_password'));
            }
        });
        field.addEventListener('blur', function () {
            validateField(form, field);
        });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        submitForm(form);
    });
}

const resetToken = new URLSearchParams(location.search).get('token');
if (resetToken && resetTokenInput) {
    resetTokenInput.value = resetToken;
    showView('reset');
    }

document.addEventListener('click', function (event) {
    const toggleBtn = event.target.closest('[data-toggle-password]');
    if (!toggleBtn) return;

    const group = toggleBtn.closest('.input-group');
    const input = group ? group.querySelector('input') : toggleBtn.previousElementSibling;
    if (!input) return;

    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    toggleBtn.textContent = show ? 'Hide' : 'Show';
    toggleBtn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
});
