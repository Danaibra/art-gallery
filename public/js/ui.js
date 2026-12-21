const ESCAPES = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
};

export function escapeHtml(value) {
    if (value === null || value === undefined) {
        value = '';
    }
    return String(value).replace(/[&<>"']/g, function (character) {
        return ESCAPES[character];
    });
}

export function renderList(items, template) {
    let html = '';
    for (let i = 0; i < items.length; i++) {
        html += template(items[i]);
    }
    return html;
}

export function messageHtml(text) {
    return '<p class="state-message text-muted">' + escapeHtml(text) + '</p>';
}

export function errorHtml(message) {
    return `
        <div class="state-message">
            <p class="text-danger mb-2">${escapeHtml(message)}</p>
            <button class="btn btn-outline-dark btn-sm" type="button" data-retry>Retry</button>
        </div>`;
}

// Handles loading skeleton, empty message, normal content, and Retry button for any page section
export async function mountAsync(container, settings) {
    async function run() {
        container.innerHTML = settings.skeleton;

        try {
            const data = await settings.load();

            let empty;
            if (settings.isEmpty) {
                empty = settings.isEmpty(data);
            } else if (Array.isArray(data)) {
                empty = data.length === 0;
            } else {
                empty = !data;
            }

            if (empty) {
                container.innerHTML = messageHtml(settings.emptyText);
                return data;
            }

            container.innerHTML = settings.render(data);
            if (settings.onRender) {
                await settings.onRender(container, data);
            }
            return data;
        } catch (error) {
            if (error.status === 404) {
                container.innerHTML = messageHtml(error.message);
                return null;
            }
            container.innerHTML = errorHtml(error.message);
            container.querySelector('[data-retry]').addEventListener('click', run);
            return null;
        }
    }

    return run();
}

export function cardSkeleton(count) {
    let html = '';
    for (let i = 0; i < count; i++) {
        html += '<div class="col"><div class="skeleton skeleton-card"></div></div>';
    }
    return html;
}

export function rowSkeleton(count) {
    let html = '';
    for (let i = 0; i < count; i++) {
        html += '<div class="skeleton skeleton-row"></div>';
    }
    return html;
}

export function circleSkeleton(count) {
    let html = '';
    for (let i = 0; i < count; i++) {
        html += '<div class="skeleton skeleton-circle"></div>';
    }
    return html;
}

export function avatar(name, url, size) {
    if (!size) {
        size = 'md';
    }

    if (url) {
        return '<img class="avatar avatar-' + size + '" src="' + escapeHtml(url) + '" alt="">';
    }

    const letter = escapeHtml(name.charAt(0).toUpperCase());
    return '<span class="avatar avatar-' + size + '" aria-hidden="true">' + letter + '</span>';
}

export function heartButton(artwork, extraClass) {
    if (!extraClass) {
        extraClass = '';
    }

    let symbol = '♡';
    if (artwork.is_favorite) {
        symbol = '♥';
    }

    return `<button class="heart ${extraClass}" type="button" data-favorite="${artwork.id}"
        aria-pressed="${artwork.is_favorite}" aria-label="Favourite ${escapeHtml(artwork.title)}">${symbol}</button>`;
}

export function artworkCard(artwork) {
    const title = escapeHtml(artwork.title);
    const artist = escapeHtml(artwork.artist_name);

    return `
        <div class="col">
            <article class="card artwork-card h-100">
                <a class="text-decoration-none text-reset" href="index.php?page=artwork&id=${artwork.id}">
                    <img class="card-img-top artwork-image" src="${escapeHtml(artwork.image_url)}" alt="${title} by ${artist}" loading="lazy">
                    <div class="card-body">
                        <h3 class="h6 mb-1">${title}</h3>
                        <p class="text-muted small mb-0">${artist}</p>
                    </div>
                </a>
                ${heartButton(artwork)}
            </article>
        </div>`;
}

export function artistButton(artist) {
    let workWord = 'works';
    if (artist.works === 1) {
        workWord = 'work';
    }

    let details = artist.works + ' ' + workWord;
    if (artist.years) {
        details = artist.years + ' · ' + details;
    }

    return `
        <a class="artist-button" href="index.php?page=artist&id=${artist.id}">
            ${avatar(artist.name, artist.photo_url)}
            <span class="flex-grow-1">
                <strong class="d-block">${escapeHtml(artist.name)}</strong>
                <span class="text-muted">${escapeHtml(details)}</span>
            </span>
            <span aria-hidden="true">→</span>
        </a>`;
}

export function setBusy(button, busy) {
    if (!button) {
        return;
    }

    button.disabled = busy;

    const oldSpinner = button.querySelector('.spinner-border');
    if (oldSpinner) {
        oldSpinner.remove();
    }

    if (busy) {
        button.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>');
    }
}

export function setFieldError(field, message) {
    const anchor = field.closest('.input-group') || field;
    const next = anchor.nextElementSibling;
    const existing = next && next.classList.contains('invalid-feedback') ? next : null;

    if (message) {
        field.classList.add('is-invalid');
        if (existing) {
            existing.textContent = message;
        } else {
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback d-block';
            feedback.textContent = message;
            anchor.insertAdjacentElement('afterend', feedback);
        }
        return false;
    }

    field.classList.remove('is-invalid');
    if (existing) {
        existing.remove();
    }
    return true;
}
