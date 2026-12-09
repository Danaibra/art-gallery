import { createViewer } from './zoomViewer.js';

const ZOOM = 5;
const TOLERANCE = 0.1;
const EDGE = 0.1;

export const title = 'Zoom: find the centre';
export const hint = 'The painting is zoomed in. Drag to look around, then tap the centre of the painting.';

function randomBetween(min, max) {
    return min + Math.random() * (max - min);
}

export function start(container, artwork, report) {
    container.classList.add('viewer');

    const viewer = createViewer(container, artwork.image_url, {
        showNavigationControl: false,
        gestureSettingsMouse: { scrollToZoom: false, clickToZoom: false, dblClickToZoom: false },
        gestureSettingsTouch: { pinchToZoom: false, dblClickToZoom: false },
    });

    let solved = false;
    let downPos = null;

    viewer.addHandler('open', function () {
        // In OpenSeadragon, image width is always 1, so height is (height / width)
        const size = viewer.world.getItemAt(0).getContentSize();
        const aspect = size.y / size.x;

        const centre = new OpenSeadragon.Point(0.5, aspect / 2);
        const startPoint = new OpenSeadragon.Point(
            randomBetween(EDGE, 1 - EDGE),
            randomBetween(EDGE, 1 - EDGE) * aspect
        );

        viewer.viewport.zoomTo(ZOOM, null, true);
        viewer.viewport.panTo(startPoint, true);
        viewer.viewport.applyConstraints(true);

        viewer.addHandler('canvas-press', function (event) {
            downPos = event.position;
        });

        viewer.addHandler('canvas-click', function (event) {
            let moved = 0;
            if (downPos && event.position) {
                moved = Math.hypot(event.position.x - downPos.x, event.position.y - downPos.y);
            }
            downPos = null;

            // Ignore drags so moving around the painting does not count as clicking the centre
            if (!event.quick || moved > 8 || solved) {
                return;
            }

            const clicked = viewer.viewport.pointFromPixel(event.position);
            const distance = clicked.distanceTo(centre);

            if (distance <= TOLERANCE) {
                solved = true;
                viewer.viewport.goHome();
                report('Found it! Well done!', 'success');
            } else {
                report('Not quite. Keep looking.', 'warning');
            }
        });
    });

    return {
        destroy: function () {
            viewer.destroy();
        },
    };
}
