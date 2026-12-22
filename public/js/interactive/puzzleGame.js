function loadImage(url) {
    return new Promise(function (resolve, reject) {
        const image = new Image();

        image.onload = function () {
            resolve(image);
        };
        image.onerror = function () {
            reject(new Error('The painting could not be loaded.'));
        };

        image.src = url;
    });
}

const COLUMNS = 4;
const TILE_PIXELS = 150;

export const title = 'Puzzle';
export const hint = 'Click the centre of a piece to rotate it, click its edge to flip it over. Make every piece show the painting the right way up.';

function randomNumber(max) {
    return Math.floor(Math.random() * max);
}

function cutPiece(image, column, row) {
    // Cut a centered square from the painting so the pieces stay aligned when rotated
    const side = Math.min(image.naturalWidth, image.naturalHeight);
    const startX = (image.naturalWidth - side) / 2;
    const startY = (image.naturalHeight - side) / 2;
    const pieceSide = side / COLUMNS;

    const canvas = document.createElement('canvas');
    canvas.width = TILE_PIXELS;
    canvas.height = TILE_PIXELS;

    const context = canvas.getContext('2d');
    context.drawImage(
        image,
        startX + column * pieceSide, startY + row * pieceSide, pieceSide, pieceSide,
        0, 0, TILE_PIXELS, TILE_PIXELS
    );

    return canvas;
}

function createTile(image, number) {
    const column = number % COLUMNS;
    const row = Math.floor(number / COLUMNS);

    const element = document.createElement('div');
    element.className = 'tile';

    // Put the click buttons outside .tile-inner so the click zones don't spin when the tile flips
    element.innerHTML = `
        <div class="tile-inner">
            <div class="tile-front"></div>
            <div class="tile-back"></div>
        </div>
        <button class="tile-flip" type="button" data-action="flip" data-number="${number}" aria-label="Flip piece ${number + 1}"></button>
        <button class="tile-turn" type="button" data-action="turn" data-number="${number}" aria-label="Rotate piece ${number + 1}"></button>`;

    element.querySelector('.tile-front').appendChild(cutPiece(image, column, row));

    const tile = {
        element: element,
        inner: element.querySelector('.tile-inner'),
        flipAngle: randomNumber(2) * 180,
        turnAngle: randomNumber(4) * 90,
    };

    showTile(tile);
    return tile;
}

function showTile(tile) {
    tile.inner.style.transform = 'rotateY(' + tile.flipAngle + 'deg) rotateZ(' + tile.turnAngle + 'deg)';
}

function isBackUp(tile) {
    return (tile.flipAngle / 180) % 2 === 1;
}

function flipTile(tile) {
    tile.flipAngle = tile.flipAngle + 180;
    showTile(tile);
}
//created with ai assistance
function turnTile(tile) {
    // When a tile is flipped over, rotating right looks like rotating left, so reverse the angle
    if (isBackUp(tile)) {
        tile.turnAngle = tile.turnAngle - 90;
    } else {
        tile.turnAngle = tile.turnAngle + 90;
    }
    showTile(tile);
}
//created with ai assistance
// Solved when every tile is back to 0 degrees (or 360, 720, etc.)
function isSolved(tiles) {
    for (let i = 0; i < tiles.length; i++) {
        if (tiles[i].flipAngle % 360 !== 0 || tiles[i].turnAngle % 360 !== 0) {
            return false;
        }
    }
    return true;
}

export async function start(container, artwork, report) {
    const image = await loadImage(artwork.image_url);

    const board = document.createElement('div');
    board.className = 'puzzle-board';
    board.style.gridTemplateColumns = 'repeat(' + COLUMNS + ', 1fr)';
    container.appendChild(board);

    const tiles = [];
    for (let number = 0; number < COLUMNS * COLUMNS; number++) {
        const tile = createTile(image, number);
        tiles.push(tile);
        board.appendChild(tile.element);
    }

    let moves = 0;

    // One click listener on the whole board instead of separate listeners on every tile
    board.addEventListener('click', function (event) {
        const button = event.target.closest('button');
        if (!button) {
            return;
        }

        const tile = tiles[button.dataset.number];

        if (button.dataset.action === 'flip') {
            flipTile(tile);
        } else {
            turnTile(tile);
        }
        moves = moves + 1;

        if (isSolved(tiles)) {
            board.classList.add('solved');
            report('Well done! Solved in ' + moves + ' moves.', 'success');
        }
    });

    return {
        destroy: function () {
            board.remove();
        },
    };
}
