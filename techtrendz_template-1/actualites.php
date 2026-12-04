<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/session.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/lib/category.php";
require_once __DIR__ . "/templates/header.php";

// @todo On doit appeler getArticles pour récupérer les articles et faire une boucle pour les afficher
$categoryId = (isset($_GET['category']) && $_GET['category'] !== '') ? (int)$_GET['category'] : null;

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$categories = getCategories($pdo);
$articles = getArticles($pdo, _FRONT_ITEM_PER_PAGE_, $page, $categoryId);
$totalArticles = getTotalArticles($pdo, $categoryId);
$totalPages = (int)ceil($totalArticles / _FRONT_ITEM_PER_PAGE_);

?>

<h1>TechTrendz Actualités</h1>

<form method="GET" class="row g-2 align-items-center my-3">
    <div class="col-auto">
        <label for="category" class="col-form-label">Catégorie</label>
    </div>
    <div class="col-auto">
        <select name="category" id="category" class="form-select" onchange="this.form.submit()">
            <option value="">Toutes</option>
            <?php foreach ($categories as $category) { ?>
                <option value="<?= $category['id']; ?>" <?php if ($categoryId === (int)$category['id']) { ?>selected<?php } ?>><?= htmlspecialchars($category['name']); ?></option>
            <?php } ?>
        </select>
    </div>
    <noscript><div class="col-auto"><input type="submit" class="btn btn-primary" value="Filtrer"></div></noscript>
</form>

<div class="row text-center">
    <?php if (!$articles) { ?>
        <p>Aucun article pour le moment.</p>
    <?php } ?>
    <?php foreach ($articles as $article) {
        require __DIR__ . "/templates/article_part.php";
    } ?>
</div>

<?php if ($totalPages > 1) { ?>
    <nav aria-label="Pagination des articles">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                <li class="page-item <?php if ($i === $page) { ?>active<?php } ?>">
                    <a class="page-link" href="?page=<?= $i; ?><?= $categoryId !== null ? '&category=' . $categoryId : ''; ?>"><?= $i; ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>
