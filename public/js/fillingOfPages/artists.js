import { Api } from '../api.js';
import { artistButton, mountAsync, renderList, rowSkeleton } from '../ui.js';

mountAsync(document.getElementById('artist-list'), {
    load: function () { return Api.get('artists.list'); },
    render: function (artists) { return renderList(artists, artistButton); },
    skeleton: rowSkeleton(5),
    emptyText: 'No artists found',
});
