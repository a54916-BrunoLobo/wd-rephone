<?php

/** @var yii\web\View $this */

$this->title = 'Rephone - Home';
$this->registerCssFile('@web/css/index.css');

// Verifica se o usuário está logado
$isLoggedIn = !Yii::$app->user->isGuest;
?>

<main class="container mt-5 pt-5">
    <!-- Seção principal -->
    <div class="section">
        <div class="container py-5">
            <div class="row align-items-center text-center">
                <?php if (!$isLoggedIn): ?>
                    <!-- Conteúdo para usuários deslogados -->
                    <div class="col-md-6 text-center">
                    <img src="<?=\yii\helpers\Url::to('@web/assets/phones.jpg') ?>" class="img-fluid mx-auto mt-4" style="width: 500px; height: 300px; border-radius: 8px; border: 1px solid black;">
                    </div>
                    <div class="col-md-6 text-center">
                        <h3 class="mb-3 mt-3">Preparado para começar?</h3>
                        <p class="mb-4">
                            Dá Login e controla todas as tuas compras na aba de Perfil. <br>
                            Caso ainda não tenhas conta, regista-te agora.
                        </p>
                        <div class="button-group d-flex justify-content-center gap-3">
                            <a href="../register/register.php" class="btn btn-dark btn-lg w-50">Registar Conta</a>
                            <a href="../login/login.php" class="btn btn-outline-dark btn-lg w-50">Login</a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Conteúdo para usuários logados -->
                    <div class="col-md-12 text-center">
                        <h3 class="mb-3 mt-3">Bem-vindo(a) de volta!</h3>
                        <p class="mb-4">
                            Aqui você pode acompanhar suas compras e explorar os melhores produtos.
                        </p>
                        <!-- Mockup Box (Imagem maior) -->
                        <img src="<?=\yii\helpers\Url::to('@web/assets/phones.jpg') ?>" class="img-fluid mx-auto mt-4" style="width: 1000px; height: 500px; border-radius: 8px; border: 1px solid black;">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Seções adicionais -->
    <div class="section">
        <div class="text-center mb-5">
            <h3 class="mb-2" style="font-weight:600px;">Ofertas Populares</h3>
            <p>Telemóveis mais requisitados pelos nossos clientes.</p>
        </div>
        <div class="row text-center mb-5">
            <!-- Cards (exemplo com loop para evitar redundância) -->
            <?php for ($i = 0; $i < 6; $i++): ?>
                <div class="col-6 col-md-3 col-lg-2 mb-4">
                    <div class="card shadow-sm">
                        <div class="mockup-card mx-auto mt-4"></div>
                        <div class="card-body">
                            <h6 class="card-title">NAME</h6>
                            <a href="#" class="stretched-link">Mais Detalhes &raquo;</a>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="container text-center section">
        <div class="text-center mb-5">
            <h3 class="mb-2" style="font-weight:600px;">Escolhe o que desejas.</h3>
        </div>
        <div class="row text-center">
            <!-- Cards grandes -->
            <div class="col-6 mb-4">
    <div class="card shadow-sm">
        <a href="#" class="stretched-link">
            <img src="<?=\yii\helpers\Url::to('@web/assets/lowprice.png') ?>" class="img-fluid mx-auto mt-4" style="width: 70px; height: 70px;">
            <div class="card-body">
                <h6 class="card-title">Económicos</h6>
            </div>
        </a>
    </div>
</div>


<div class="col-6 mb-4">
    <div class="card shadow-sm">
        <a href="#" class="stretched-link">
        <img src="<?=\yii\helpers\Url::to('@web/assets/recent.png') ?>" class="img-fluid mx-auto mt-4" style="width: 70px; height: 70px;">
            <div class="card-body">
                <h6 class="card-title">Últimos Lançamentos</h6>
            </div>
        </a>
    </div>
</div>

<div class="col-6 mb-4">
    <div class="card shadow-sm">
        <a href="#" class="stretched-link">
        <img src="<?=\yii\helpers\Url::to('@web/assets/best.png') ?>" class="img-fluid mx-auto mt-4" style="width: 90px; height: 90px;">
            <div class="card-body">
                <h6 class="card-title">Topo de Gama</h6>
            </div>
        </a>
    </div>
</div>

<div class="col-6 mb-4">
    <div class="card shadow-sm">
        <a href="#" class="stretched-link">
        <img src="<?=\yii\helpers\Url::to('@web/assets/bseller.png') ?>" class="img-fluid mx-auto mt-4" style="width: 90px; height: 90px;">
            <div class="card-body">
                <h6 class="card-title">Mais Vendidos</h6>
            </div>
        </a>
    </div>
</div>
        </div>
    </div>
</main>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success text-center">
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php endif; ?>
