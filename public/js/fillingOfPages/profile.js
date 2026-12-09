import { Api } from '../api.js';
import { artworkCard, avatar, cardSkeleton, escapeHtml, messageHtml, mountAsync, renderList } from '../ui.js';
import { bindFavorites } from '../interactive/favorites.js';

const EMPTY_TEXT = 'You have no saved artworks yet';
const grid = document.getElementById('saved-grid');

function renderAccount(user) {
    return `
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
            ${avatar(user.name, null, 'xl')}
            <div>
                <h1 class="h2">${escapeHtml(user.name)}</h1>
                <dl class="row mb-0">
                    <dt class="col-sm-5">Username</dt><dd class="col-sm-7">${escapeHtml(user.username)}</dd>
                    <dt class="col-sm-5">Email</dt><dd class="col-sm-7">${escapeHtml(user.email)}</dd>
                    <dt class="col-sm-5">Saved artworks</dt><dd class="col-sm-7" id="saved-count">${user.saved_count}</dd>
                </dl>
            </div>
        </div>`;
}

mountAsync(document.getElementById('account'), {
    load: function () { return Api.get('auth.me'); },
    render: renderAccount,
    skeleton: '<div class="skeleton skeleton-row"></div>',
});

// Remove the card from the page and update the saved count right away without reloading
bindFavorites(grid, function (button, result) {
    if (result.favorite) {
        return;
    }

    button.closest('.col').remove();

    const counter = document.getElementById('saved-count');
    if (counter) {
        counter.textContent = result.count;
    }

    if (!grid.querySelector('.col')) {
        grid.innerHTML = messageHtml(EMPTY_TEXT);
    }
});

mountAsync(grid, {
    load: function () { return Api.get('favorites.list'); },
    render: function (artworks) { return renderList(artworks, artworkCard); },
    skeleton: cardSkeleton(3),
    emptyText: EMPTY_TEXT,
});
