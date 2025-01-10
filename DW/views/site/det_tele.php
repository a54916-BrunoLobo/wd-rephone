<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - ' . Html::encode($phone->phone_brand . ' ' . $phone->phone_model);

$this->registerCssFile('@web/css/det_tele.css');
?>

<div class="container my-5">
    <div class="row align-items-center">
        <!-- Carousel de Imagens -->
        <div class="col-md-6 text-center">
            <div id="productCarousel" class="carousel slide product-carousel" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <img src="<?= Url::to('@web/' . $phone->phone_image) ?>" class="img-fluid" alt="Imagem do Produto" style="width: 400px; height: 300px;">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>

        <!-- Informações do Produto -->
        <div class="col-md-6">
            <h3><?= Html::encode($phone->phone_brand . ' ' . $phone->phone_model) ?></h3>
            <p class="text-muted"><?= Html::encode($phone->color->color_name) ?> | <?= Html::encode($phone->storage->storage_name) ?> | <?= Html::encode($phone->condition->condition_name) ?></p>
            <h4 class="text-danger"><?= Html::encode($phone->phone_price) ?> €</h4>

            <?= Html::beginForm(['site/add-to-cart'], 'post') ?>
            <?= Html::hiddenInput('phone_id', $phone->phone_id) ?>

<!-- Capacidade -->
<div class="mb-3">
    <p class="mb-1">Capacidade:</p>
    <div class="btn-group" role="group">
        <?php if (!empty($phone->storage)): ?>
            <input type="radio" class="btn-check" name="capacity" id="capacity<?= $phone->storage->storage_id ?>" value="<?= $phone->storage->storage_name ?>" autocomplete="off">
            <label class="btn btn-outline-secondary" for="capacity<?= $phone->storage->storage_id ?>"><?= $phone->storage->storage_name ?></label>
        <?php endif; ?>
    </div>
</div>

<!-- Estado -->
<div class="mb-3">
    <p class="mb-1">Estado:</p>
    <div class="btn-group" role="group">
        <?php if (!empty($phone->condition)): ?>
            <input type="radio" class="btn-check" name="state" id="state<?= $phone->condition->condition_id ?>" value="<?= $phone->condition->condition_name ?>" autocomplete="off">
            <label class="btn btn-outline-secondary" for="state<?= $phone->condition->condition_id ?>"><?= $phone->condition->condition_name ?></label>
        <?php endif; ?>
    </div>
</div>

<!-- Cor -->
<div class="mb-3">
    <p class="mb-1">Cor:</p>
    <div class="btn-group" role="group">
        <?php if (!empty($phone->color)): ?>
            <input type="radio" class="btn-check" name="color" id="color<?= $phone->color->color_id ?>" value="<?= $phone->color->color_name ?>" autocomplete="off">
            <label for="color<?= $phone->color->color_id ?>" class="color-circle" style="background-color: <?= htmlspecialchars($phone->getCssColor()) ?>;"></label>
        <?php endif; ?>
    </div>
</div>





            <!-- Quantidade -->
            <div class="mb-3">
                <p class="mb-1">Quantidade:</p>
                <div class="quantity-control">
                    <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()">-</button>
                    <input type="number" name="quantity" value="1" min="1" class="form-control text-center">
                    <button class="btn btn-outline-secondary" type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()">+</button>
                </div>
            </div>

            <!-- Botão Adicionar -->
            <button type="submit" class="btn btn-dark btn-cart">Adicionar ao Carrinho</button>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
