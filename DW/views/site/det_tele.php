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
                        <img src="<?= $phone->phone_image ?? 'https://via.placeholder.com/400x300' ?>" class="img-fluid" alt="Imagem do Produto">
                    </div>
                    <div class="carousel-item">
                        <h4 class="text-white">Imagem 2</h4>
                    </div>
                    <div class="carousel-item">
                        <h4 class="text-dark">Imagem 3</h4>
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
                    <input type="radio" class="btn-check" name="capacity" id="capacity64" value="64" autocomplete="off">
                    <label class="btn btn-outline-secondary" for="capacity64">64 Gb</label>

                    <input type="radio" class="btn-check" name="capacity" id="capacity128" value="128" autocomplete="off">
                    <label class="btn btn-outline-secondary" for="capacity128">128 Gb</label>

                    <input type="radio" class="btn-check" name="capacity" id="capacity256" value="256" autocomplete="off" checked>
                    <label class="btn btn-outline-secondary" for="capacity256">256 Gb</label>
                </div>
            </div>

            <!-- Estado -->
            <div class="mb-3">
                <p class="mb-1">Estado:</p>
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="state" id="stateAceitavel" value="Aceitável" autocomplete="off">
                    <label class="btn btn-outline-secondary" for="stateAceitavel">Aceitável</label>

                    <input type="radio" class="btn-check" name="state" id="stateBom" value="Bom" autocomplete="off">
                    <label class="btn btn-outline-secondary" for="stateBom">Bom</label>

                    <input type="radio" class="btn-check" name="state" id="stateExcelente" value="Excelente" autocomplete="off" checked>
                    <label class="btn btn-outline-secondary" for="stateExcelente">Excelente</label>
                </div>
            </div>

           <!-- Cor -->
<div class="mb-3">
    <p class="mb-1">Cor:</p>
    <div class="btn-group" role="group">
        <input type="radio" class="btn-check" name="color" id="colorWhite" value="Branco" autocomplete="off" checked>
        <label for="colorWhite" class="color-circle" style="background-color: white;"></label>

        <input type="radio" class="btn-check" name="color" id="colorGray" value="Cinza" autocomplete="off">
        <label for="colorGray" class="color-circle" style="background-color: gray;"></label>

        <input type="radio" class="btn-check" name="color" id="colorRed" value="Vermelho" autocomplete="off">
        <label for="colorRed" class="color-circle" style="background-color: red;"></label>

        <input type="radio" class="btn-check" name="color" id="colorBlue" value="Azul" autocomplete="off">
        <label for="colorBlue" class="color-circle" style="background-color: blue;"></label>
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
