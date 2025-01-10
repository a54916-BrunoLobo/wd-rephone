<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Catalogo';

$this->registerCssFile('@web/css/catalogo.css');
?>

<div class="container-fluid py-4">
    <div class="row">

        <aside class="col-lg-3 col-md-4 mb-4 overflow-auto">
            <div class="filters bg-light p-3 rounded shadow-sm">
                <h5>Filtros</h5>
                <?= Html::beginForm(['site/catalogo'], 'get', ['class' => 'filter-form']) ?>
                <div class="accordion" id="filtersAccordion">
                    <!-- Filtro de Preço -->
                    <div class="accordion-item">
                        <h6 class="accordion-header" id="headingPrice">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePrice">
                                Preços
                            </button>
                        </h6>
                        <div id="collapsePrice" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <input type="range" class="form-range" min="100" max="1000" step="10" name="price" id="priceRange" value="<?= Html::encode(Yii::$app->request->get('price', 500)) ?>">
                                <div class="text-center mt-2">
                                    <span id="priceOutput"><?= Html::encode(Yii::$app->request->get('price', 500)) ?>€</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtro de Armazenamento -->
                    <div class="accordion-item">
                        <h6 class="accordion-header" id="headingStorage">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseStorage">
                                Armazenamento
                            </button>
                        </h6>
                        <div id="collapseStorage" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <?php
                                $storages = ['64GB', '128GB', '256GB', '512GB', '1TB'];
                                foreach ($storages as $storage): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input custom-checkbox" type="checkbox" id="storage<?= $storage ?>" name="storage[]" value="<?= $storage ?>" <?= in_array($storage, Yii::$app->request->get('storage', [])) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="storage<?= $storage ?>"><?= $storage ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Filtro de RAM -->
                    <div class="accordion-item">
                        <h6 class="accordion-header" id="headingRam">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRam">
                                Ram
                            </button>
                        </h6>
                        <div id="collapseRam" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <?php
                                $rams = ['4GB', '8GB', '12GB', '16GB', '32GB'];
                                foreach ($rams as $ram): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input custom-checkbox" type="checkbox" id="ram<?= $ram ?>" name="ram[]" value="<?= $ram ?>" <?= in_array($ram, Yii::$app->request->get('ram', [])) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="ram<?= $ram ?>"><?= $ram ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h6 class="accordion-header" id="headingBattery">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBattery">
                                Bateria
                            </button>
                        </h6>
                        <div id="collapseBattery" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <?php
                                $batteryStates = ['Excelente', 'Bom', 'Satisfatório'];
                                foreach ($batteryStates as $state): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input custom-checkbox" type="checkbox" id="battery<?= $state ?>" name="battery[]" value="<?= $state ?>" <?= in_array($state, (array) Yii::$app->request->get('battery', [])) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="battery<?= $state ?>"><?= $state ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h6 class="accordion-header" id="headingColor">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseColor">
                                Cor
                            </button>
                        </h6>
                        <div id="collapseColor" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <?php
                                $availableColors = ['Preto', 'Branco', 'Vermelho', 'Azul', 'Verde'];
                                foreach ($availableColors as $color): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input custom-checkbox" type="checkbox" id="color<?= $color ?>" name="color[]" value="<?= $color ?>" <?= in_array($color, (array) Yii::$app->request->get('color', [])) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="color<?= $color ?>"><?= $color ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h6 class="accordion-header" id="headingCamera">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCamera">
                                Câmara (MP)
                            </button>
                        </h6>
                        <div id="collapseCamera" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <?php
                                $cameraOptions = ['12MP', '24MP', '48MP', '64MP', '108MP'];
                                foreach ($cameraOptions as $option): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input custom-checkbox" type="checkbox" id="camera<?= $option ?>" name="camera[]" value="<?= $option ?>" <?= in_array($option, (array) Yii::$app->request->get('camera', [])) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="camera<?= $option ?>"><?= $option ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h6 class="accordion-header" id="headingCondition">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCondition">
                                Estado
                            </button>
                        </h6>
                        <div id="collapseCondition" class="accordion-collapse collapse">
                            <div class="accordion-body">
                                <?php
                                $conditions = ['Excelente', 'Bom', 'Satisfatório'];
                                foreach ($conditions as $condition): ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input custom-checkbox" type="checkbox" id="condition<?= $condition ?>" name="condition[]" value="<?= $condition ?>" <?= in_array($condition, (array) Yii::$app->request->get('condition', [])) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="condition<?= $condition ?>"><?= $condition ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                </div>
                <button type="submit" class="btn btn-primary mt-3 w-100">Aplicar Filtros</button>
                <?= Html::endForm() ?>
            </div>
        </aside>



        <section class="col-lg-9 col-md-8">
            <div class="row mb-4">
                <div class="col-12">
                    <?= Html::beginForm(['site/catalogo'], 'get') ?>
                    <input type="search" name="search" class="form-control" placeholder="Pesquisar por telemóveis..." value="<?= Html::encode(Yii::$app->request->get('search', '')) ?>">
                    <?= Html::endForm() ?>
                </div>
            </div>
            <div class="row g-3">
                <?php if (!empty($phones)): ?>
                    <?php foreach ($phones as $phone): ?>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card h-100 shadow-sm">
                                <div class="position-relative"
                                    style="cursor: pointer;"
                                    onclick="window.location.href='<?= Url::to(['site/det_tele', 'id' => $phone->phone_id]) ?>'">
                                    <img src="<?= Url::to('@web/' . $phone->phone_image) ?>" class="card-img-top p-3" alt="Imagem do Produto" style="width: 200px; height: 200px;">
                                    <!-- Badge de Desconto -->
                                    <?php if (!empty($phone->discount)): ?>
                                        <span class="badge bg-danger text-white position-absolute top-0 start-0 m-2">-<?= $phone->discount ?>% off</span>
                                    <?php endif; ?>
                                </div>

                                <div class="card-body text-center">
                                    <p class="card-title small fw-semibold mb-2">
                                        <?= Html::encode($phone->phone_brand . ' ' . $phone->phone_model) ?>
                                    </p>
                                    <h5 class="text-danger fw-bold">
                                        <?= Html::encode($phone->phone_price) ?>€
                                    </h5>
                                    <p class="text-muted small mb-2">
                                        Vendido por RePhone<br>
                                        <span class="text-success">Entrega em 1 dia útil Grátis</span>
                                    </p>
                                </div>

                                <div class="card-footer text-center bg-white">
                                    <!-- Botão Adicionar -->
                                    <?= Html::beginForm(['site/add-to-cart'], 'post') ?>
                                    <?= Html::hiddenInput('phone_id', $phone->phone_id) ?>
                                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                                    <button type="submit" class="btn btn-outline-secondary btn-sm me-3">
                                        <i class="bi bi-cart"></i> Adicionar
                                    </button>
                                    <?= Html::endForm() ?>
                                    <!-- Botão Comparar -->
                                    <?= Html::beginForm(['site/comparar'], 'post') ?>
                                    <?= Html::hiddenInput('phone_id', $phone->phone_id) ?>
                                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-arrow-left-right"></i> Comparar
                                    </button>
                                    <?= Html::endForm() ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">Nenhum produto encontrado.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const priceRange = document.getElementById('priceRange');
        const priceOutput = document.getElementById('priceOutput');

        priceRange.addEventListener('input', function() {
            priceOutput.textContent = `${priceRange.value}€`;
        });
    });
</script>