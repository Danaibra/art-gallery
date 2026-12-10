import { Api } from '../api.js';
import { setBusy } from '../ui.js';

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

async function submitForm(form) {
    const message = form.querySelector('[data-message]');
    const button = form.querySelector('button[type="submit"]');

    message.textContent = '';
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
    forms[i].addEventListener('submit', function (event) {
        event.preventDefault();
        submitForm(forms[i]);
    });
}

const passwordToggles = document.querySelectorAll('[data-toggle-password]');
for (let i = 0; i < passwordToggles.length; i++) {
    passwordToggles[i].addEventListener('click', function () {
        const input = passwordToggles[i].previousElementSibling;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        passwordToggles[i].textContent = show ? 'Hide' : 'Show';
        passwordToggles[i].setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
}

const resetToken = new URLSearchParams(location.search).get('token');
if (resetToken) {
    const tokenField = document.getElementById('reset-token');
    if (tokenField) {
            tokenField.value = resetToken;
        }
    showView('reset');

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
}
