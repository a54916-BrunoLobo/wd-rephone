<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - DetalhesEntrega';
$this->registerCssFile('@web/css/det_ent.css');
$this->registerCssFile('@web/css/global.css');
?>

<div class="container-fluid bg-white shadow-sm fixed-top">
    <div class="d-flex justify-content-between align-items-center p-3">
        <h1 class="fs-5 fw-bold m-0">
            <a href="<?= Yii::$app->urlManager->createUrl(['site/carrinho']) ?>" class="text-dark text-decoration-none">&lt; Voltar</a>
        </h1>
        <a href="<?= Yii::$app->homeUrl ?>" class="navbar-brand text-black fs-4 fw-bold m-0 text-decoration-none" style="font-weight: bolder;">RePhone</a>
    </div>
</div>

<div class="container d-flex justify-content-between align-items-start vh-100">
    <!-- Formulário de Detalhes de Entrega -->
    <div class="form-container col-lg-8 mb-4">
        <h3 class="mb-4">Detalhes de Entrega</h3>
        <form>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="primeiroNome" class="form-label">Primeiro Nome <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="primeiroNome" placeholder="Primeiro Nome" required>
                </div>
                <div class="col-md-6">
                    <label for="ultimoNome" class="form-label">Último Nome <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ultimoNome" placeholder="Último Nome" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" placeholder="seuemail@exemplo.com" required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nif" class="form-label">NIF (Opcional)</label>
                    <input type="text" class="form-control" id="nif" placeholder="123456789">
                </div>
                <div class="col-md-6">
                    <label for="telefone" class="form-label">Telefone <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="telefone" placeholder="+351 912345678" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="morada" class="form-label">Morada <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="morada" placeholder="Rua, número, cidade" required>
            </div>
            <small class="text-danger">*Campos Obrigatórios</small>
        </form>
    </div>

    <!-- Resumo do Pedido -->
    <div class="summary-container col-lg-4 align-self-start">
        <div class="card-body">
            <h5>Resumo do Pedido</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Motorola razr 2024</span>
                    <span>499.99€</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Custos de Entrega</span>
                    <span>10.00€</span>
                </li>
            </ul>
            <div class="d-flex justify-content-between fw-bold fs-5">
                <span>Total</span>
                <span>509.99€</span>
            </div>
            <div class="mt-3">
                <button class="btn btn-outline-secondary w-100 mb-2">Multibanco</button>
                <button class="btn btn-outline-secondary w-100">Mbway</button>
            </div>
            <button class="btn btn-dark w-100 mt-4" onclick="finalizarCompra()">Finalizar Compra</button>
        </div>
    </div>
</div>

<script>
function finalizarCompra() {
    window.location.href = "<?= Url::to(['site/finalizar-compra']) ?>";
}
</script>
            </div>
        </div>
    </div>
</div>
