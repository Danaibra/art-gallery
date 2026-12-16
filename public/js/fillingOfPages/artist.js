import { Api } from '../api.js';
import { artworkCard, avatar, cardSkeleton, escapeHtml, mountAsync, renderList } from '../ui.js';
import { bindFavorites } from '../interactive/favorites.js';

const params = new URLSearchParams(location.search);
const id = params.get('id');

function loadArtist() {
    return Api.get('artists.get', { id: id });
}

function renderCredit(artist) {
    const parts = [];

    if (artist.image_source_url) {
        parts.push('<a href="' + escapeHtml(artist.image_source_url) + '" target="_blank" rel="noopener noreferrer">Photo source</a>');
    }
    if (artist.text_source_url) {
        parts.push('<a href="' + escapeHtml(artist.text_source_url) + '" target="_blank" rel="noopener noreferrer">Biography source</a>');
    }
    if (artist.licence) {
        parts.push('Licence: ' + escapeHtml(artist.licence));
    }

    if (parts.length === 0) {
        return '';
    }
    return '<p class="text-muted small mt-2 mb-0">' + parts.join(' · ') + '</p>';
}

function renderInfo(artist) {
    let biography = 'No biography available';
    if (artist.biography) {
        biography = artist.biography;
    }

    return `
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
            ${avatar(artist.name, artist.photo_url, 'xl')}
            <div>
                <h1 class="h2">${escapeHtml(artist.name)}</h1>
                <p class="mb-0 detail-text">${escapeHtml(biography)}</p>
                ${renderCredit(artist)}
            </div>
        </div>`;
}

function renderVideo(artist) {
    return `
        <div class="ratio ratio-16x9">
            <iframe src="https://www.youtube-nocookie.com/embed/${escapeHtml(artist.youtube_id)}"
                    title="Video about ${escapeHtml(artist.name)}"
                    allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>
        </div>`;
}

mountAsync(document.getElementById('artist-info'), {
    load: loadArtist,
    render: renderInfo,
    skeleton: '<div class="skeleton skeleton-row"></div>',
    emptyText: 'No biography available',
});

mountAsync(document.getElementById('artist-video'), {
    load: loadArtist,
    render: renderVideo,
    isEmpty: function (artist) { return !artist.youtube_id; },
    skeleton: '<div class="skeleton skeleton-viewer"></div>',
    emptyText: 'No video available',
});

const works = document.getElementById('artist-works');
bindFavorites(works);

mountAsync(works, {
    load: function () { return Api.get('artworks.list', { artist_id: id }); },
    render: function (artworks) { return renderList(artworks, artworkCard); },
    skeleton: cardSkeleton(3),
    emptyText: 'No works yet',
});
