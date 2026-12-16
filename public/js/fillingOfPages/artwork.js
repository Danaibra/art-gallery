import { Api } from '../api.js';
import { escapeHtml, heartButton, mountAsync } from '../ui.js';
import { bindFavorites } from '../interactive/favorites.js';
import { createViewer } from '../interactive/zoomViewer.js';

const container = document.getElementById('artwork-detail');
const params = new URLSearchParams(location.search);
const id = params.get('id');

function renderCredit(artwork) {
    const parts = [];

    if (artwork.image_source_url) {
        parts.push('<a href="' + escapeHtml(artwork.image_source_url) + '" target="_blank" rel="noopener noreferrer">Image source</a>');
    }
    if (artwork.text_source_url) {
        parts.push('<a href="' + escapeHtml(artwork.text_source_url) + '" target="_blank" rel="noopener noreferrer">Text source</a>');
    }
    if (artwork.licence) {
        parts.push('Licence: ' + escapeHtml(artwork.licence));
    }

    if (parts.length === 0) {
        return '';
    }
    return '<p class="text-muted small mt-3 mb-0">' + parts.join(' · ') + '</p>';
}

function renderArtwork(artwork) {
    let year = '';
    if (artwork.year) {
        year = ' · ' + artwork.year;
    }

    let description = '';
    if (artwork.description) {
        description = artwork.description;
    }

    return `
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="viewer" id="artwork-viewer" aria-label="Zoomable image of ${escapeHtml(artwork.title)}"></div>
            </div>
            <div class="col-lg-4">
                <h1 class="h2">${escapeHtml(artwork.title)}</h1>
                <p>
                    <a href="index.php?page=artist&id=${artwork.artist_id}">${escapeHtml(artwork.artist_name)}</a>${year}
                </p>
                <p class="detail-text">${escapeHtml(description)}</p>
                ${heartButton(artwork, 'heart-inline')}
                ${renderCredit(artwork)}
            </div>
        </div>`;
}

bindFavorites(container);

mountAsync(container, {
    load: function () { return Api.get('artworks.get', { id: id }); },
    render: renderArtwork,
    skeleton: '<div class="skeleton skeleton-viewer"></div>',
    emptyText: 'Artwork not found',
    onRender: function (root, artwork) {
        createViewer(root.querySelector('#artwork-viewer'), artwork.image_url);
    },
});
