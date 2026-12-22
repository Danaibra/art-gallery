const IMAGE_PREFIX = 'https://cdn.jsdelivr.net/npm/openseadragon@4.1.0/build/openseadragon/images/';
//created with ai assistance
export function createViewer(element, imageUrl, extraOptions) {
    const options = {
        element: element,
        prefixUrl: IMAGE_PREFIX,
        tileSources: { type: 'image', url: imageUrl },
        maxZoomPixelRatio: 6,
        visibilityRatio: 1,
    };

    if (extraOptions) {
        for (const key in extraOptions) {
            options[key] = extraOptions[key];
        }
    }

    return OpenSeadragon(options);
}
