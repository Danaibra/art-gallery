import { Api } from '../api.js';
import { avatar, cardSkeleton, escapeHtml, mountAsync, renderList, rowSkeleton, setBusy, setFieldError } from '../ui.js';

const YOUTUBE_RE = /^(?:https?:\/\/)?(?:www\.|m\.)?(?:youtube\.com\/(?:watch\?(?:[^#]*&)?v=|embed\/|shorts\/)|youtu\.be\/)[A-Za-z0-9_-]{11}/;
const MAX_IMAGE_BYTES = 5 * 1024 * 1024;

function isValidHttpUrl(value) {
    try {
        const url = new URL(value);
        return url.protocol === 'http:' || url.protocol === 'https:';
    } catch (error) {
        return false;
    }
}

function artworkItem(artwork) {
    return `
        <div class="col">
            <article class="card h-100">
                <img class="card-img-top artwork-image" src="${escapeHtml(artwork.image_url)}" alt="${escapeHtml(artwork.title)}" loading="lazy">
                <div class="card-body">
                    <h3 class="h6 mb-1">${escapeHtml(artwork.title)}</h3>
                    <p class="text-muted small mb-2">${escapeHtml(artwork.artist_name)}</p>
                    <button class="btn btn-link btn-sm p-0 text-success" type="button" data-edit="${artwork.id}">edit</button>
                </div>
            </article>
        </div>`;
}

function artistItem(artist) {
    let years = '';
    if (artist.years) {
        years = artist.years;
    }

    let videoMark = '';
    if (artist.youtube_id) {
        videoMark = ' · ▶ video';
    }

    return `
        <div class="list-group-item d-flex align-items-center gap-3">
            ${avatar(artist.name, artist.photo_url)}
            <div class="flex-grow-1">
                <strong>${escapeHtml(artist.name)}</strong>
                <div class="text-muted small">${escapeHtml(years)}${videoMark}</div>
            </div>
            <button class="btn btn-sm btn-success" type="button" data-edit="${artist.id}">edit</button>
            <button class="btn btn-sm btn-danger" type="button" data-delete-id="${artist.id}">delete</button>
        </div>`;
}

// Opens the Bootstrap delete popup and waits for the user to click Delete or Cancel
function confirmDelete() {
    const element = document.getElementById('confirm-modal');
    const modal = bootstrap.Modal.getOrCreateInstance(element);

    return new Promise(function (resolve) {
        let confirmed = false;

        element.querySelector('[data-confirm]').onclick = function () {
            confirmed = true;
            modal.hide();
        };

        element.addEventListener('hidden.bs.modal', function () {
            resolve(confirmed);
        }, { once: true });

        modal.show();
    });
}

// One class handles both the Artworks tab and the Artists tab
class ResourceManager {
    constructor(settings) {
        this.section = settings.section;
        this.listAction = settings.listAction;
        this.saveAction = settings.saveAction;
        this.deleteAction = settings.deleteAction;
        this.template = settings.template;
        this.skeleton = settings.skeleton;
        this.emptyText = settings.emptyText;
        this.onChange = settings.onChange;

        this.form = this.section.querySelector('form');
        this.list = this.section.querySelector('[data-list]');
        this.errorBox = this.section.querySelector('[data-error]');
        this.progressBox = this.section.querySelector('[data-progress]');
        this.preview = this.section.querySelector('[data-preview]');
        this.fileInput = this.form.querySelector('input[type="file"]');
        this.idField = this.form.elements.namedItem('id');
        this.items = {};

        this.bindEditEvents();
        this.bindValidationEvents();
        this.bindSaveEvents();
        this.bindDeleteEvents();

        this.loadList();
    }

    bindValidationEvents() {
        const fields = this.form.querySelectorAll('input:not([type="hidden"]), select, textarea');
        for (let i = 0; i < fields.length; i++) {
            const field = fields[i];
            const eventName = (field.tagName === 'SELECT' || field.type === 'file') ? 'change' : 'input';
            field.addEventListener(eventName, () => this.validateField(field));
            field.addEventListener('blur', () => this.validateField(field));
        }
    }

    validateField(field) {
        const value = field.value.trim();

        if (field.name === 'title' || field.name === 'name') {
            return setFieldError(field, value === '' ? 'This field is required.' : '');
        }
        if (field.name === 'artist_id') {
            return setFieldError(field, value === '' ? 'Please select a painter.' : '');
        }
        if (field.name === 'year') {
            return setFieldError(field, value !== '' && !/^\d{4}$/.test(value) ? 'Please enter the year as YYYY.' : '');
        }
        if (field.name === 'youtube_url') {
            return setFieldError(field, value !== '' && !YOUTUBE_RE.test(value) ? 'Please enter a valid YouTube link.' : '');
        }
        if (field.name === 'image_source_url' || field.name === 'text_source_url') {
            return setFieldError(field, value !== '' && !isValidHttpUrl(value) ? 'Please enter a valid http(s) URL.' : '');
        }
        if (field.type === 'file') {
            const file = field.files[0];
            if (!file) {
                const required = field.name === 'image' && this.section.dataset.mode === 'create';
                return setFieldError(field, required ? 'Please choose an image file.' : '');
            }
            if (file.type !== 'image/jpeg' && file.type !== 'image/png') {
                return setFieldError(field, 'Only JPG or PNG files are allowed.');
            }
            if (file.size > MAX_IMAGE_BYTES) {
                return setFieldError(field, 'Maximum size is 5 MB.');
            }
            return setFieldError(field, '');
        }

        return true;
    }

    validateForm() {
        let valid = true;
        const fields = this.form.querySelectorAll('input:not([type="hidden"]), select, textarea');
        for (let i = 0; i < fields.length; i++) {
            if (!this.validateField(fields[i])) {
                valid = false;
            }
        }
        return valid;
    }

    loadList() {
        return mountAsync(this.list, {
            load: async () => {
                const items = await Api.get(this.listAction);

                this.items = {};
                for (let i = 0; i < items.length; i++) {
                    this.items[items[i].id] = items[i];
                }
                return items;
            },
            render: (items) => renderList(items, this.template),
            skeleton: this.skeleton,
            emptyText: this.emptyText,
        });
    }

    bindEditEvents() {
        this.list.addEventListener('click', (event) => {
            const editButton = event.target.closest('[data-edit]');

            if (editButton) {
                this.startEdit(editButton.dataset.edit);
            }
        });

        this.section.querySelector('[data-cancel]').addEventListener('click', () => {
            this.reset();
        });

        this.fileInput.addEventListener('change', () => {
            this.showSelectedFile();
        });
    }

    startEdit(id) {
        const item = this.items[id];
        this.reset();

        for (let i = 0; i < this.form.elements.length; i++) {
            const field = this.form.elements[i];

            // Browsers don't let JavaScript fill <input type="file"> for security, so skip file fields
            if (field.name && field.type !== 'file' && item[field.name] !== undefined) {
                if (item[field.name] === null) {
                    field.value = '';
                } else {
                    field.value = item[field.name];
                }
            }
        }

        if (item.image_url) {
            this.setPreview(item.image_url);
        } else {
            this.setPreview(item.photo_url);
        }

        this.section.dataset.mode = 'edit';
        this.form.scrollIntoView({ behavior: 'smooth' });
    }

    reset() {
        this.form.reset();
        const fields = this.form.querySelectorAll('input, select, textarea');
        for (let i = 0; i < fields.length; i++) {
            setFieldError(fields[i], '');
        }
        this.errorBox.textContent = '';
        this.progressBox.classList.add('d-none');
        this.setPreview(null);
        this.section.dataset.mode = 'create';
    }

    bindSaveEvents() {
        this.form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.save(event.submitter);
        });
    }

    async save(submitButton) {
        this.errorBox.textContent = '';
        if (!this.validateForm()) {
            return;
        }
        setBusy(submitButton, true);

        try {
            await Api.upload(this.saveAction, new FormData(this.form), (percent) => {
                this.showProgress(percent);
            });

            this.reset();
            await this.loadList();

            if (this.onChange) {
                this.onChange();
            }
        } catch (error) {
            this.showError(error);
        } finally {
            setBusy(submitButton, false);
            this.progressBox.classList.add('d-none');
        }
    }

    showProgress(percent) {
        if (this.fileInput.files.length === 0) {
            return;
        }

        const bar = this.progressBox.firstElementChild;
        this.progressBox.classList.remove('d-none');
        bar.style.width = percent + '%';
        bar.textContent = 'Uploading... ' + percent + '%';
    }

    bindDeleteEvents() {
        this.list.addEventListener('click', (event) => {
            const deleteButton = event.target.closest('[data-delete-id]');

            if (deleteButton) {
                this.remove(deleteButton.dataset.deleteId);
            }
        });

        this.section.querySelector('[data-delete]').addEventListener('click', () => {
            this.remove(this.idField.value);
        });
    }

    async remove(id) {
        const confirmed = await confirmDelete();
        if (!confirmed) {
            return;
        }

        try {
            await Api.post(this.deleteAction, { id: id });

            if (this.idField.value === String(id)) {
                this.reset();
            }

            await this.loadList();

            if (this.onChange) {
                this.onChange();
            }
        } catch (error) {
            this.showError(error);
        }
    }

    setPreview(url) {
        if (url) {
            this.preview.src = url;
            this.preview.classList.remove('d-none');
        } else {
            this.preview.removeAttribute('src');
            this.preview.classList.add('d-none');
        }
    }

    showSelectedFile() {
        const file = this.fileInput.files[0];
        if (file) {
            this.setPreview(URL.createObjectURL(file));
        }
    }

    showError(error) {
        this.errorBox.textContent = error.message;

        if (error.status === 0) {
            this.errorBox.insertAdjacentHTML('beforeend', ' <button class="btn btn-link btn-sm" type="button" data-retry>Retry</button>');
            this.errorBox.querySelector('[data-retry]').addEventListener('click', () => {
                this.form.requestSubmit();
            });
        }
    }
}

const painterSelect = document.getElementById('artwork-painter');

async function fillPainters() {
    // Save the currently selected painter so refreshing the list doesn't clear the dropdown
    const selected = painterSelect.value;

    try {
        const artists = await Api.get('artists.list');

        let options = '<option value="">Select painter</option>';
        for (let i = 0; i < artists.length; i++) {
            options += '<option value="' + artists[i].id + '">' + escapeHtml(artists[i].name) + '</option>';
        }

        painterSelect.innerHTML = options;
        painterSelect.value = selected;
    } catch (error) {
        painterSelect.innerHTML = '<option value="">' + escapeHtml(error.message) + '</option>';
    }
}

const artworkManager = new ResourceManager({
    section: document.querySelector('[data-resource="artwork"]'),
    listAction: 'artworks.list',
    saveAction: 'admin.artwork.save',
    deleteAction: 'admin.artwork.delete',
    template: artworkItem,
    skeleton: cardSkeleton(4),
    emptyText: 'No artworks yet',
});

new ResourceManager({
    section: document.querySelector('[data-resource="artist"]'),
    listAction: 'artists.list',
    saveAction: 'admin.artist.save',
    deleteAction: 'admin.artist.delete',
    template: artistItem,
    skeleton: rowSkeleton(3),
    emptyText: 'No artists yet',
    onChange: function () {
        fillPainters();
        artworkManager.loadList();
    },
});

fillPainters();
