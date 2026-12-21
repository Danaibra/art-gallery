import { Api } from '../api.js';
import { artworkCard, cardSkeleton, errorHtml, escapeHtml, mountAsync, renderList, setBusy } from '../ui.js';
import { bindFavorites } from '../interactive/favorites.js';

const grid = document.getElementById('artwork-grid');
const form = document.getElementById('ai-form');
const promptInput = document.getElementById('ai-prompt');
const submitButton = document.getElementById('ai-submit');
const status = document.getElementById('ai-status');
const reasonText = document.getElementById('ai-reason');
const resetButton = document.getElementById('ai-reset');

const params = new URLSearchParams(location.search);
let searchText = params.get('q');
if (searchText === null) {
    searchText = '';
}

function showGrid(load) {
    return mountAsync(grid, {
        load: load,
        render: function (artworks) { return renderList(artworks, artworkCard); },
        skeleton: cardSkeleton(6),
        emptyText: 'No artworks found',
    });
}

function showAll() {
    showGrid(function () {
        return Api.get('artworks.list', { q: searchText });
    });
}

async function recommend() {
    const wish = promptInput.value.trim();
    status.textContent = '';
    reasonText.textContent = '';
    reasonText.classList.add('d-none');

    if (wish === '') {
        status.innerHTML = '<p class="text-danger mb-0">(!) Please describe what you like first.</p>';
        return;
    }

    setBusy(submitButton, true);

    try {
        const result = await Api.post('recommend', { prompt: wish });
        const artworks = result.artworks || [];

        if (result.reason) {
            reasonText.textContent = result.reason;
            reasonText.classList.remove('d-none');
        }

        if (artworks.length === 0) {
            grid.innerHTML = '';
        } else {
            await showGrid(function () { return Promise.resolve(artworks); });
        }
        resetButton.classList.remove('d-none');
    } catch (error) {
        if (error.status === 429 || error.status === 422) {
            status.innerHTML = '<p class="text-danger mb-0">' + escapeHtml(error.message) + '</p>';
        } else {
            status.innerHTML = errorHtml(error.message);
            status.querySelector('[data-retry]').addEventListener('click', recommend);
        }
    } finally {
        setBusy(submitButton, false);
    }
}

promptInput.addEventListener('input', function () {
    const wish = promptInput.value.trim();
    if (wish.length > 300) {
        status.innerHTML = '<p class="text-danger mb-0">Please keep your description under 300 characters.</p>';
    } else if (wish !== '') {
        status.textContent = '';
    }
});

form.addEventListener('submit', function (event) {
    event.preventDefault();
    recommend();
});

resetButton.addEventListener('click', function () {
    resetButton.classList.add('d-none');
    status.textContent = '';
    reasonText.textContent = '';
    reasonText.classList.add('d-none');
    promptInput.value = '';
    showAll();
});

bindFavorites(grid);
showAll();
