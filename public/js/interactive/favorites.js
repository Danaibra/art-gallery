import { Api } from '../api.js';

const LOGIN_URL = 'index.php?page=login';

export function setHeart(button, active) {
    button.setAttribute('aria-pressed', String(active));

    if (active) {
        button.textContent = '♥';
    } else {
        button.textContent = '♡';
    }
}
//created with ai assistance
// Listen on the parent container so heart buttons work even on cards loaded later
export function bindFavorites(container, onChange) {
    container.addEventListener('click', async function (event) {
        const button = event.target.closest('[data-favorite]');
        if (!button) {
            return;
        }

        if (!document.body.dataset.loggedIn) {
            location.href = LOGIN_URL;
            return;
        }

        button.disabled = true;

        try {
            const result = await Api.post('favorites.toggle', { artwork_id: button.dataset.favorite });
            setHeart(button, result.favorite);

            if (onChange) {
                onChange(button, result);
            }
        } catch (error) {
            window.alert(error.message);
        } finally {
            button.disabled = false;
        }
    });
}
