<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Comparar';

$this->registerCssFile('@web/css/comparar.css');

?>  

    <div class="container my-5">
        <h2 class="text-center mb-5" style="font-weight:bold">Compare diferentes Telemóveis ou diferentes Modelos</h2>
        <div class="row justify-content-center">
            <div class="col-md-5 col-sm-6">
                <div class="text-center">
                    <select class="form-select mb-4">
                        <option selected>iPhone 16 Pro Max</option>
                        <option>Samsung Galaxy S23 Ultra</option>
                        <option>Google Pixel 8 Pro</option>
                    </select>
                    <div class="phone-image-placeholder mb-5"></div>
                    <div class="colors d-flex justify-content-center align-items-center mb-3">
                        <span class="color-circle" style="background-color: red;"></span>
                        <span class="color-circle" style="background-color: blue;"></span>
                        <span class="color-circle" style="background-color: green;"></span>
                        <span class="color-circle" style="background-color: white; border: 1px solid #ccc;"></span>
                        <span class="color-circle" style="background-color: black;"></span>
                        <span class="color-circle" style="background-color: grey;"></span>
                        <span class="color-circle" style="background-color: purple;"></span>
                        <span class="color-circle" style="background-color: yellow;"></span>
                        <span class="color-circle" style="background-color: pink;"></span>
                    </div>
                    <hr>
                    <p class="price-text">Desde 1986€</p>
                    <button class="btn btn-outline-secondary buy-button">Mais Detalhes</button>
                </div>
            </div>
            <div class="col-md-5 col-sm-6">
                <div class="text-center">
                    <select class="form-select mb-4">
                        <option selected>Huawei Redmi Note 13 Pro</option>
                        <option>Xiaomi Mi 13</option>
                        <option>OnePlus 11</option>
                    </select>
                    <div class="phone-image-placeholder mb-5"></div>
                    <div class="colors d-flex justify-content-center align-items-center mb-3">
                        <span class="color-circle" style="background-color: red;"></span>
                        <span class="color-circle" style="background-color: blue;"></span>
                        <span class="color-circle" style="background-color: green;"></span>
                        <span class="color-circle" style="background-color: white; border: 1px solid #ccc;"></span>
                        <span class="color-circle" style="background-color: black;"></span>
                        <span class="color-circle" style="background-color: grey;"></span>
                        <span class="color-circle" style="background-color: purple;"></span>
                        <span class="color-circle" style="background-color: yellow;"></span>
                        <span class="color-circle" style="background-color: pink;"></span>
                    </div>
                    <hr>
                    <p class="price-text">Desde 249€</p>
                    <button class="btn btn-outline-secondary buy-button">Mais Detalhes</button>
                </div>
            </div>
        </div>
    </div>

    <h4 class="text-center mt-5 mb-5" style="font-weight:bold">Resumo:</h4>
    <div class="row justify-content-center">
        <div class="col-md-5 col-sm-6 text-center">
            <ul class="list-unstyled">
                <li><strong>Ecrã</strong>
                    <div>Ecrã Super Retina XDR com ProMotion de 6.7 polegadas</div>
                </li>
                <li><strong>Ram</strong>
                    <div>8GB</div>
                </li>
                <li><strong>Armazenamento</strong>
                    <div>256GB</div>
                </li>
                <li><strong>Peso</strong>
                    <div>179g</div>
                </li>
                <li><strong>Câmara Frontal</strong>
                    <div>24 MP</div>
                </li>
                <li><strong>Câmara Traseira</strong>
                    <div>48 MP</div>
                </li>
                <li><strong>Bateria</strong>
                    <div>3561 mAh</div>
                </li>
                <li><strong>Chip</strong>
                    <div>Apple A18 (3 nm)</div>
                </li>
                <li><strong>Rede móvel e wireless</strong>
                    <div>5G, Bluetooth 5.3</div>
                </li>
            </ul>
        </div>
        <div class="col-md-5 col-sm-6 text-center">
            <ul class="list-unstyled">
                <li><strong>Ecrã</strong>
                    <div>Ecrã Super Retina XDR com ProMotion de 6.7 polegadas</div>
                </li>
                <li><strong>Ram</strong>
                    <div>12GB</div>
                </li>
                <li><strong>Armazenamento</strong>
                    <div>256GB</div>
                </li>
                <li><strong>Peso</strong>
                    <div>179g</div>
                </li>
                <li><strong>Câmara Frontal</strong>
                    <div>24 MP</div>
                </li>
                <li><strong>Câmara Traseira</strong>
                    <div>48 MP</div>
                </li>
                <li><strong>Bateria</strong>
                    <div>3561 mAh</div>
                </li>
                <li><strong>Chip</strong>
                    <div>Apple A18 (3 nm)</div>
                </li>
                <li><strong>Rede móvel e wireless</strong>
                    <div>5G, Bluetooth 5.3</div>
                </li>
            </ul>
        </div>
    </div>
    </div>



   