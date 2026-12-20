<?php
$menu = [
    ['home', 'Home'],
    ['artists', 'Artists'],
    ['artworks', 'Artworks'],
    ['games', 'Games'],
    ['credits', 'Credits'],
    ['help', 'Help'],
    ['search', 'Search'],
];

if ($user === null) {
    $menu[] = ['login', 'Login'];
} elseif ($user['role'] === 'admin') {
    $menu[] = ['admin', 'Admin'];
} else {
    $menu[] = ['profile', 'Profile'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrfToken()) ?>">
    <title><?= e($page['title']) ?> · Art Gallery</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=<?= filemtime(__DIR__ . '/../public/css/style.css') ?>" rel="stylesheet">
</head>
<body data-page="<?= e($slug) ?>"<?= $user ? ' data-logged-in="1"' : '' ?>>

<a class="visually-hidden-focusable" href="#content">Skip to content</a>

<header>
    <nav class="navbar navbar-expand-lg border-bottom" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php">Art Gallery</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav"
                    aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="main-nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                    <?php foreach ($menu as $item): ?>
                        <?php
                        $key = $item[0];
                        $label = $item[1];
                        ?>

                        <?php if ($key === 'search'): ?>
                            <li class="nav-item position-relative">
                                <button class="nav-link nav-button" type="button" data-search-toggle
                                        aria-expanded="false" aria-controls="search-form">Search</button>
                                <form id="search-form" action="index.php" method="get" role="search" hidden>
                                    <input type="hidden" name="page" value="artworks">
                                    <input class="form-control form-control-sm" type="search" name="q" placeholder="Search artworks..." aria-label="Search artworks">
                                </form>
                            </li>
                        <?php else: ?>
                            <?php $isActive = ($page['nav'] === $key); ?>
                            <li class="nav-item">
                                <a class="nav-link<?= $isActive ? ' active' : '' ?>"
                                   href="index.php?page=<?= e($key) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <?php if ($user): ?>
                        <li class="nav-item">
                            <button class="nav-link nav-button" type="button" data-logout>Logout</button>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container py-5" id="content">
    <?php require __DIR__ . '/structureOfPages/' . $slug . '.php'; ?>
</main>

<footer class="border-top py-4">
    <div class="container">
        <h2 class="h6 text-uppercase text-muted mb-3">Popular painters</h2>
        <div id="popular-artists" class="d-flex flex-wrap gap-4"></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php foreach ($page['scripts'] as $script): ?>
    <script src="<?= e($script) ?>"></script>
<?php endforeach; ?>
<script type="module" src="js/main.js?v=<?= filemtime(__DIR__ . '/../public/js/main.js') ?>"></script>
</body>
</html>
