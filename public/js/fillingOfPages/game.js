import { Api } from '../api.js';
import { escapeHtml, messageHtml, mountAsync } from '../ui.js';

const games = {
    puzzle: function () { return import('../interactive/puzzleGame.js'); },
    zoom: function () { return import('../interactive/zoomGame.js'); },
};

const stage = document.getElementById('game-stage');
const status = document.getElementById('game-status');
const title = document.getElementById('game-title');
const hint = document.getElementById('game-hint');
const restartButton = document.getElementById('game-restart');

const params = new URLSearchParams(location.search);
const loadGame = games[params.get('game')];

let currentGame = null;

function report(message, type) {
    status.innerHTML = '<div class="alert alert-' + type + '">' + escapeHtml(message) + '</div>';
}

async function playRound() {
    if (currentGame) {
        currentGame.destroy();
        currentGame = null;
    }
    status.innerHTML = '';

    const game = await loadGame();
    title.textContent = game.title;
    hint.textContent = game.hint;

    await mountAsync(stage, {
        load: function () { return Api.get('games.round'); },
        render: function () { return '<div id="game-canvas"></div>'; },
        skeleton: '<div class="skeleton skeleton-viewer"></div>',
        emptyText: 'No artworks are available for this game yet.',
        onRender: async function (container, artwork) {
            currentGame = await game.start(container.querySelector('#game-canvas'), artwork, report);
        },
    });
}

if (loadGame) {
    restartButton.addEventListener('click', playRound);
    playRound();
} else {
    restartButton.hidden = true;
    stage.innerHTML = messageHtml('Game not found');
}
