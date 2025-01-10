<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Carrinho';

$this->registerCssFile('@web/css/carrinho.css');
?>

<div class="container-fluid bg-white shadow-sm fixed-top">
    <div class="d-flex justify-content-between align-items-center p-3">
        <h1 class="fs-5 fw-bold m-0">
            <a href="<?= Yii::$app->urlManager->createUrl(['site/index']) ?>" class="text-dark text-decoration-none">&lt; Voltar</a>
        </h1>
        <a href="<?= Yii::$app->homeUrl ?>" class="navbar-brand text-black fs-4 fw-bold m-0 text-decoration-none" style="font-weight: bolder;">RePhone</a>
    </div>
</div>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="row w-100 justify-content-center">
        <!-- Cart Items with Horizontal Scroll -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm p-4" id="product-list">
                <h2 class="fw-bold mb-4">O meu carrinho</h2>
                <div class="row mb-4 overflow-auto flex-nowrap" style="white-space: nowrap; overflow-x: auto;">
                    <?php if (!empty($cartItems)): ?>
                        <?php foreach ($cartItems as $item): ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 d-inline-block" style="width: 250px;">
                                <div class="card h-100 shadow-sm d-flex flex-column">
                                    <div class="position-relative">
                                        <img src="<?= Url::to('@web/' . $item->phone->phone_image) ?>" 
                                            class="card-img-top p-3" 
                                            alt="<?= Html::encode($item->phone->phone_model) ?>">
                                    </div>
                                    <div class="card-body text-center d-flex flex-column">
                                        <p class="card-title small fw-semibold mb-2">
                                            <?= Html::encode($item->phone->phone_brand . ' ' . $item->phone->phone_model) ?>
                                        </p>
                                        <h5 class="fw-bold text-dark mb-4"><?= Html::encode($item->phone->phone_price) ?>€</h5>
                                        <p>Quantidade: <?= $item->quantidade ?></p>
                                        <div class="d-flex justify-content-end mt-auto">
                                            <?= Html::beginForm(['site/remove-from-cart'], 'post') ?>
                                            <?= Html::hiddenInput('cart_id', $item->carrinho_id) ?>
                                            <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                                            <button type="submit" class="text-danger small fw-bold btn btn-link remover-link">Remover</button>
                                            <?= Html::endForm() ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">Seu carrinho está vazio.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4 align-self-center">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="fs-5 fw-bold mb-4">Resumo do Pedido</h2>
                    <?php if (!empty($cartItems)): ?>
                        <ul class="list-group mb-3">
                            <?php
                            $total = 0;
                            foreach ($cartItems as $item):
                                $total += $item->phone->phone_price * $item->quantidade;
                            ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><?= Html::encode($item->phone->phone_brand . ' ' . $item->phone->phone_model) ?> (x<?= $item->quantidade ?>)</span>
                                    <span><?= Html::encode($item->phone->phone_price * $item->quantidade) ?>€</span>
                                </li>
                            <?php endforeach; ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Custos de Entrega</span>
                                <span>10.00€</span>
                            </li>
                        </ul>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total</span>
                            <span><?= Html::encode($total + 10) ?>€</span>
                        </div>
                        <?= Html::beginForm(['site/det_ent'], 'post') ?>
                        <?php foreach ($cartItems as $item): ?>
                            <?= Html::hiddenInput('cart_items[' . $item->phones_id . '][name]', $item->phone->phone_brand . ' ' . $item->phone->phone_model) ?>
                            <?= Html::hiddenInput('cart_items[' . $item->phones_id . '][price]', $item->phone->phone_price) ?>
                            <?= Html::hiddenInput('cart_items[' . $item->phones_id . '][quantity]', $item->quantidade) ?>
                        <?php endforeach; ?>
                        <button type="submit" class="btn btn-dark w-100 mt-4">Ir para Compra</button>
                        <?= Html::endForm() ?>
                    <?php else: ?>
                        <p class="text-muted text-center">Adicione produtos ao carrinho para continuar.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    document.getElementById("proceedToCheckoutBtn")?.addEventListener("click", function() {
        const cartIsEmpty = <?= empty($cartItems) ? 'true' : 'false' ?>;
        if (cartIsEmpty) {
            alert("Seu carrinho está vazio. Adicione produtos para continuar.");
        } else {
            document.getElementById("proceedToCheckoutForm").submit();
        }
    });
</script>