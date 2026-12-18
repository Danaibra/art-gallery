<?php
$faqs = [
    ['How do I save an artwork?', 'Tap the heart on any artwork. Find it later in Profile, under Saved artworks.'],
    ['How does the AI recommendation work?', 'On the Artworks page, describe what you like, for example calm landscapes in blue. The AI compares your description with the gallery and shows the best matching paintings.'],
    ['How do I play the games?', 'Open Games and press Play.
                                  In Puzzle, click the centre of a piece to rotate it, or click its edge to flip it over. Adjust every piece until the painting is facing the right way.
                                  In Zoom, the painting is zoomed in. Drag to look around, then tap the centre of the painting.'],
    ['I forgot my password', 'Open the Login page, choose Forgot password?, enter your email and we will send you a link to reset it.'],
];
?>
<h1 class="h2 mb-4">Help</h1>

<label class="visually-hidden" for="help-search">Search help topics</label>
<input class="form-control mb-4" id="help-search" type="search" placeholder="Search help topics">

<div class="accordion" id="faq-list">
    <?php foreach ($faqs as $index => $faq): ?>
        <?php
        $isOpen = ($index === 0);
        ?>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button<?= $isOpen ? '' : ' collapsed' ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq-<?= $index ?>"
                        aria-expanded="<?= $isOpen ? 'true' : 'false' ?>" aria-controls="faq-<?= $index ?>">
                    <?= e($faq[0]) ?>
                </button>
            </h2>
            <div class="accordion-collapse collapse<?= $isOpen ? ' show' : '' ?>" id="faq-<?= $index ?>">
                <div class="accordion-body"><?= e($faq[1]) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<p class="text-muted mt-3" id="help-empty" hidden>No matching help topics found</p>
