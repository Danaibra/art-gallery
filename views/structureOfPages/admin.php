<?php
function formActions($submitLabel)
{
    ?>
    <div class="text-danger mb-2" data-error role="alert"></div>

    <div class="progress mb-3 d-none" data-progress>
        <div class="progress-bar bg-dark" role="progressbar" style="width: 0"></div>
    </div>

    <div data-when="create">
        <button class="btn btn-dark" type="submit"><?= e($submitLabel) ?></button>
    </div>

    <div data-when="edit" class="d-flex gap-2">
        <button class="btn btn-success" type="submit">edit</button>
        <button class="btn btn-secondary" type="button" data-cancel>cancel</button>
        <button class="btn btn-danger" type="button" data-delete>delete</button>
    </div>
    <?php
}
?>
<div class="d-flex align-items-center gap-3 mb-4">
    <span class="avatar avatar-lg" aria-hidden="true">⚙</span>
    <h1 class="h2 m-0">Admin</h1>
</div>

<ul class="nav nav-pills mb-4" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-artworks-button" type="button" role="tab" data-bs-toggle="pill"
                data-bs-target="#tab-artworks" aria-controls="tab-artworks" aria-selected="true">Artworks</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-artists-button" type="button" role="tab" data-bs-toggle="pill"
                data-bs-target="#tab-artists" aria-controls="tab-artists" aria-selected="false">Artists</button>
    </li>
</ul>

<div class="tab-content">
    <section class="tab-pane fade show active" id="tab-artworks" role="tabpanel"
             aria-labelledby="tab-artworks-button" data-resource="artwork" data-mode="create">

        <form class="row g-3 mb-5" novalidate>
            <input type="hidden" name="id">

            <div class="col-md-6">
                <label class="form-label" for="artwork-title">Name of art *</label>
                <input class="form-control" id="artwork-title" name="title" type="text" maxlength="190">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="artwork-painter">Painter *</label>
                <select class="form-select" id="artwork-painter" name="artist_id"></select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="artwork-year">Year (YYYY)</label>
                <input class="form-control" id="artwork-year" name="year" type="text" inputmode="numeric" maxlength="4">
            </div>
            <div class="col-12">
                <label class="form-label" for="artwork-description">Detailed description</label>
                <textarea class="form-control" id="artwork-description" name="description" rows="4"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="artwork-image">Image * (JPG or PNG, max 5 MB)</label>
                <input class="form-control" id="artwork-image" name="image" type="file" accept="image/jpeg,image/png">
                <img class="preview d-none mt-3" data-preview alt="Selected image preview">
            </div>
            <div class="col-12">
                <div class="border rounded p-3 bg-light">
                    <h2 class="h6 mb-3">Sources &amp; Licence</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="artwork-image-source">Image source URL</label>
                            <input class="form-control" id="artwork-image-source" name="image_source_url" type="url" maxlength="500" placeholder="https://...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="artwork-text-source">Description text source URL</label>
                            <input class="form-control" id="artwork-text-source" name="text_source_url" type="url" maxlength="500" placeholder="https://...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="artwork-licence">Licence</label>
                            <input class="form-control" id="artwork-licence" name="licence" type="text" maxlength="120" placeholder="e.g. Public Domain / CC0, CC BY-SA 4.0">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <?php formActions('Post'); ?>
            </div>
        </form>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4" data-list></div>
    </section>

    <section class="tab-pane fade" id="tab-artists" role="tabpanel"
             aria-labelledby="tab-artists-button" data-resource="artist" data-mode="create">

        <form class="row g-3 mb-4" novalidate>
            <input type="hidden" name="id">

            <div class="col-md-6">
                <label class="form-label" for="artist-name">Name of artist *</label>
                <input class="form-control" id="artist-name" name="name" type="text" maxlength="150">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="artist-years">Years (e.g. 1853–1890)</label>
                <input class="form-control" id="artist-years" name="years" type="text" maxlength="40">
            </div>
            <div class="col-12">
                <label class="form-label" for="artist-youtube">YouTube video link (optional)</label>
                <input class="form-control" id="artist-youtube" name="youtube_url" type="text" maxlength="255">
            </div>
            <div class="col-12">
                <label class="form-label" for="artist-biography">Short biography</label>
                <textarea class="form-control" id="artist-biography" name="biography" rows="4"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="artist-photo">Artist photo (JPG or PNG, max 5 MB)</label>
                <input class="form-control" id="artist-photo" name="photo" type="file" accept="image/jpeg,image/png">
                <img class="preview d-none mt-3" data-preview alt="Selected photo preview">
            </div>
            <div class="col-12">
                <div class="border rounded p-3 bg-light">
                    <h2 class="h6 mb-3">Sources &amp; Licence</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="artist-image-source">Photo source URL</label>
                            <input class="form-control" id="artist-image-source" name="image_source_url" type="url" maxlength="500" placeholder="https://...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="artist-text-source">Biography text source URL</label>
                            <input class="form-control" id="artist-text-source" name="text_source_url" type="url" maxlength="500" placeholder="https://...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="artist-licence">Licence</label>
                            <input class="form-control" id="artist-licence" name="licence" type="text" maxlength="120" placeholder="e.g. Public Domain / CC0, CC BY-SA 4.0">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <?php formActions('Add artist'); ?>
            </div>
        </form>

        <p class="text-muted small">Delete asks for confirmation: this cannot be undone.</p>

        <div class="list-group" data-list></div>
    </section>
</div>

<div class="modal fade" id="confirm-modal" tabindex="-1" aria-labelledby="confirm-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="confirm-title">Delete this item?</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">This action cannot be undone.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" type="button" data-confirm>Delete</button>
            </div>
        </div>
    </div>
</div>
