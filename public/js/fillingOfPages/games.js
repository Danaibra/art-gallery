import { Api } from '../api.js';
import { cardSkeleton, escapeHtml, mountAsync, renderList } from '../ui.js';

function gameCard(game) {
    let preview = '<div class="artwork-image"></div>';
    if (game.preview_url) {
        preview = '<img class="card-img-top artwork-image" src="' + escapeHtml(game.preview_url) + '" alt="">';
    }

    let difficulty = '';
    if (game.difficulty) {
        difficulty = '<p><span class="badge text-bg-light border">' + escapeHtml(game.difficulty) + '</span></p>';
    }

    return `
        <div class="col">
            <article class="card h-100">
                ${preview}
                <div class="card-body d-flex flex-column">
                    <h2 class="h5">${escapeHtml(game.title)}</h2>
                    <p class="text-muted">${escapeHtml(game.description)}</p>
                    ${difficulty}
                    <a class="btn btn-dark mt-auto align-self-start" href="index.php?page=game&game=${escapeHtml(game.id)}">Play</a>
                </div>
            </article>
        </div>`;
}

mountAsync(document.getElementById('game-list'), {
    load: function () { return Api.get('games.list'); },
    render: function (games) { return renderList(games, gameCard); },
    skeleton: cardSkeleton(2),
    emptyText: 'No games available',
});
