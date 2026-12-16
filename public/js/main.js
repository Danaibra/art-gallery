import { Api } from './api.js';
import { avatar, circleSkeleton, escapeHtml, mountAsync, renderList } from './ui.js';

// Loads only the JavaScript file for the page that is currently open
const fillingOfPages = {
    artists: function () { return import('./fillingOfPages/artists.js'); },
    artist: function () { return import('./fillingOfPages/artist.js'); },
    artworks: function () { return import('./fillingOfPages/artworks.js'); },
    artwork: function () { return import('./fillingOfPages/artwork.js'); },
    games: function () { return import('./fillingOfPages/games.js'); },
    game: function () { return import('./fillingOfPages/game.js'); },
    credits: function () { return import('./fillingOfPages/credits.js'); },
    profile: function () { return import('./fillingOfPages/profile.js'); },
    admin: function () { return import('./fillingOfPages/admin.js'); },
    login: function () { return import('./fillingOfPages/login.js'); },
    help: function () { return import('./fillingOfPages/help.js'); },
};

function popularArtist(artist) {
    return `
        <a class="popular-artist" href="index.php?page=artist&id=${artist.id}">
            ${avatar(artist.name, artist.photo_url, 'lg')}
            <span>${escapeHtml(artist.name)}</span>
        </a>`;
}

function initHeader() {
    const searchButton = document.querySelector('[data-search-toggle]');
    const searchForm = document.getElementById('search-form');

    searchButton.addEventListener('click', function () {
        searchForm.hidden = !searchForm.hidden;
        searchButton.setAttribute('aria-expanded', String(!searchForm.hidden));

        if (!searchForm.hidden) {
            searchForm.elements.q.focus();
        }
    });

    const logoutButton = document.querySelector('[data-logout]');
    if (logoutButton) {
        logoutButton.addEventListener('click', async function () {
            const result = await Api.post('auth.logout');
            location.href = result.redirect;
        });
    }
}

function initFooter() {
    mountAsync(document.getElementById('popular-artists'), {
        load: function () { return Api.get('artists.popular'); },
        render: function (artists) { return renderList(artists, popularArtist); },
        skeleton: circleSkeleton(4),
        emptyText: 'No popular artists yet',
    });
}

initHeader();
initFooter();

const loadPage = fillingOfPages[document.body.dataset.page];
if (loadPage) {
    loadPage();
}
