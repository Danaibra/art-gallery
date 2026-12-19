<h1 class="h2 mb-4">ARTWORKS</h1>

<section class="border rounded p-4 mb-5" aria-labelledby="ai-title">
    <h2 class="h5" id="ai-title">AI Recommendation</h2>

    <form id="ai-form" class="row g-2" novalidate>
        <div class="col-md">
            <label class="visually-hidden" for="ai-prompt">Describe what you like</label>
            <input class="form-control" id="ai-prompt" type="text" maxlength="300"
                   placeholder="e.g. calm landscapes in blue" aria-describedby="ai-status">
        </div>
        <div class="col-md-auto">
            <button class="btn btn-dark" id="ai-submit" type="submit">Get recommendation</button>
        </div>
    </form>

    <p class="text-muted small mt-2 mb-0">
        Powered by Google Gemini. Please only enter artwork preferences and do not include personal data.
    </p>

    <div class="mt-2" id="ai-status" role="alert"></div>

    <p class="text-muted mt-3 mb-0 d-none" id="ai-reason"></p>

    <button class="btn btn-link p-0 d-none" id="ai-reset" type="button">Show all artworks</button>
</section>

<div id="artwork-grid" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4"></div>
