import { Api } from '../api.js';
import { escapeHtml, mountAsync, renderList, rowSkeleton } from '../ui.js';

function creditLinks(item, imageLabel, textLabel) {
    const parts = [];

    if (item.image_source_url) {
        parts.push('<a href="' + escapeHtml(item.image_source_url) + '" target="_blank" rel="noopener noreferrer">' + imageLabel + '</a>');
    }
    if (item.text_source_url) {
        parts.push('<a href="' + escapeHtml(item.text_source_url) + '" target="_blank" rel="noopener noreferrer">' + textLabel + '</a>');
    }
    if (item.licence) {
        parts.push('Licence: ' + escapeHtml(item.licence));
    }

    if (parts.length === 0) {
        return '<span class="text-muted small">No external source listed</span>';
    }
    return '<div class="small text-muted">' + parts.join(' · ') + '</div>';
}

function artworkCreditRow(artwork) {
    return `
        <div class="list-group-item">
            <div class="fw-semibold">
                <a class="text-decoration-none text-reset" href="index.php?page=artwork&id=${artwork.id}">${escapeHtml(artwork.title)}</a>
                <span class="text-muted fw-normal">by ${escapeHtml(artwork.artist_name)}</span>
            </div>
            ${creditLinks(artwork, 'Image source', 'Description source')}
        </div>`;
}

function artistCreditRow(artist) {
    return `
        <div class="list-group-item">
            <div class="fw-semibold">
                <a class="text-decoration-none text-reset" href="index.php?page=artist&id=${artist.id}">${escapeHtml(artist.name)}</a>
            </div>
            ${creditLinks(artist, 'Photo source', 'Biography source')}
        </div>`;
}

mountAsync(document.getElementById('credits-artworks'), {
    load: function () { return Api.get('artworks.list'); },
    render: function (artworks) { return renderList(artworks, artworkCreditRow); },
    skeleton: rowSkeleton(4),
    emptyText: 'No artworks yet',
});

mountAsync(document.getElementById('credits-artists'), {
    load: function () { return Api.get('artists.list'); },
    render: function (artists) { return renderList(artists, artistCreditRow); },
    skeleton: rowSkeleton(4),
    emptyText: 'No artists yet',
});
