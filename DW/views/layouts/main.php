<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>

<body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <?php if (!in_array(Yii::$app->controller->action->id, ['login', 'register', 'carrinho', 'det_ent'])): ?>
        <nav class="navbar navbar-expand-lg py-2" style="background-color:#FFFFFF; margin-bottom:-40px">
            <div class="container-fluid ms-4 ms-lg-5">
                <button class="navbar-toggler text-black" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border:none;">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <a class="navbar-brand text-black fs-3 ms-2" style="font-weight: bolder;" href="<?= Yii::$app->homeUrl ?>">RePhone</a>
                <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="<?= Yii::$app->urlManager->createUrl(['site/catalogo']) ?>">Loja</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="#">Recondicionados</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="<?= Yii::$app->urlManager->createUrl(['site/comparar']) ?>">Comparar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="<?= Yii::$app->urlManager->createUrl(['site/about']) ?>">Sobre nós</a>
                        </li>
                    </ul>
                </div>

                <div class="d-flex align-items-center session-button" style="font-family: inter">
                    <?php if (Yii::$app->user->isGuest): ?>
                        <a href="<?= Yii::$app->urlManager->createUrl(['site/login']) ?>" class="btn d-flex flex-column align-items-center text-black me-5" style="border: none; background: none;">
                            <i class="bi bi-person-plus fs-3"></i>
                            <span>Iniciar Sessão</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= Yii::$app->urlManager->createUrl(['site/perfil']) ?>" class="btn d-flex flex-column align-items-center text-black me-5" style="border: none; background: none;">
                            <i class="bi bi-person fs-3"></i>
                            <span>Perfil</span>
                        </a>
                        <a href="<?= Yii::$app->urlManager->createUrl(['site/carrinho']) ?>" class="btn d-flex flex-column align-items-center text-black me-5" style="border: none; background: none;">
                            <i class="bi bi-cart fs-3"></i>
                            <span>Carrinho</span>
                        </a>
                        <form method="post" action="<?= Yii::$app->urlManager->createUrl(['site/logout']) ?>" class="d-flex flex-column align-items-center">
                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                            <button type="submit" class="btn d-flex flex-column align-items-center text-black me-5" style="border: none; background: none;">
                                <i class="bi bi-box-arrow-right fs-3"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

            </div>
        </nav>
    <?php endif; ?>

    <main>
        <?php if (Yii::$app->controller->action->id === 'carrinho'): ?>
            <div style="background-color: #f2f2f2;">
                <?= $content ?>
            </div>
        <?php else: ?>
            <div class="container">
                <?php if (!empty($this->params['breadcrumbs'])): ?>
                    <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
                <?php endif ?>
                <?= Alert::widget() ?>
                <?= $content ?>
            </div>
        <?php endif ?>
    </main>

    <?php if (!in_array(Yii::$app->controller->action->id, ['login', 'register', 'carrinho'])): ?>
        <footer id="footer" class="mt-auto py-3 bg-light">
            <div class="container" style="padding-top:10px;">
                <div class="row">
                    <div class="col-md-3 text-center text-md-start">
                        <h5 class="fw-bold">REPHONE</h5>
                        <p style="font-weight:300">© 2024 – 2029</p>
                        <p style="font-weight:300">All Rights Reserved</p>
                    </div>
                    <div class="col-md-3 text-center">
                        <h6 class="fw-bold">Links Úteis</h6>
                        <ul class="list-unstyled">
                            <li><a href="../about_us/about_us.php" class="text-black text-decoration-none" style="font-weight:300">Sobre nós</a></li>
                            <li><a href="#" class="text-black text-decoration-none" style="font-weight:300">Comparar</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 text-center">
                        <h6 class="fw-bold">Info</h6>
                        <ul class="list-unstyled">
                            <li><a href="https://en.wikipedia.org/wiki/HTTP_cookie" class="text-black text-decoration-none" style="font-weight:300">O que são cookies?</a></li>
                            <li><a href="https://www.youtube.com/watch?v=G6TJ7EQU8n4" class="text-black text-decoration-none" style="font-weight:300">Política de Privacidade</a></li>
                            <li><a href="https://www.youtube.com/watch?v=6X_cC0WbLmI" class="text-black text-decoration-none" style="font-weight:300">Suporte</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 text-center">
                        <h6 class="fw-bold">Parceiros</h6>
                        <ul class="list-unstyled">
                            <li class="text-black text-decoration-none" style="font-weight:300">Lidl</li>
                            <li class="text-black text-decoration-none" style="font-weight:300">Fly Padel</li>
                            <li class="text-black text-decoration-none" style="font-weight:300">Kamert</li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    <?php endif; ?>

    <?php $this->endBody() ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
<?php $this->endPage() ?>