<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Comparar';

$this->registerCssFile('@web/css/comparar.css');

?>


<nav class="navbar navbar-expand-lg py-2" style="background-color:#FFFFFF;">
    <div class="container-fluid ms-5 ms-lg-5">
        <button class="navbar-toggler text-black" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border:none;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <a class="navbar-brand text-black fs-3 ms-2" style="font-weight: bolder" href="../index/index.php">RePhone</a>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="../Catalgo/Catalgo.php">Loja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="#">Recondicionados</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="../Comparar/Comparar.php">Comparar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500" href="../about_us/about_us.php">Sobre nós</a>
                    </li>
                </ul>
            </div>

            <div class="d-flex align-items-center">
    <a href="../Carrinho/carrinho.php" class="btn d-flex flex-column align-items-center text-black me-4" style="border: none; background: none;">
        <i class="bi bi-cart-fill fs-3"></i>
        <span>Carrinho</span>
    </a>
    <a href="../Perfil/Perfil.php" class="btn d-flex flex-column align-items-center text-black me-5" style="border: none; background: none;">
        <i class="bi bi-person-fill fs-3"></i>
        <span>Perfil</span>
    </a>
</div>
        </div>
    </nav>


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



    <footer class="bg-white text-black py-4" style="margin-top:80px;">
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