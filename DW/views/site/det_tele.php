<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - DetalhesEntrega';

$this->registerCssFile('@web/css/det_tele.css');
?>

    <div class="container my-5">
        <div class="row" style="justify-content: space-between">
            <div class="col-md-5">
                <div id="productCarousel" class="carousel slide product-carousel" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; background-color: black;">
                                <h4 class="text-white">Imagem 1</h4>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; background-color: gray;">
                                <h4 class="text-white">Imagem 2</h4>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center align-items-center" style="height: 100%; background-color: lightgray;">
                                <h4 class="text-dark">Imagem 3</h4>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Próximo</span>
                    </button>
                </div>
            </div>


            <div class="col-md-6 mt-4">
                <h3 style="font-weight:bold">Iphone 11</h3>
                <p class="text-muted">Cinzento | 256Gb | Excelente</p>
                <h4 class="fw-bold">169 €</h4>

                <div class="mb-3">
                    <p class="mb-1 fw-semibold">Capacidade:</p>
                    <div class="btn-group" role="group" id="capacityButtons">
                        <button type="button" class="btn btn-outline-secondary">64 Gb</button>
                        <button type="button" class="btn btn-outline-secondary">128 Gb</button>
                        <button type="button" class="btn btn-outline-secondary active">256 Gb</button>
                    </div>
                </div>

                <div class="mb-3">
                    <p class="mb-1 fw-semibold">Estado:</p>
                    <div class="btn-group" role="group" id="stateButtons">
                        <button type="button" class="btn btn-outline-secondary">Aceitável</button>
                        <button type="button" class="btn btn-outline-secondary">Bom</button>
                        <button type="button" class="btn btn-outline-secondary active">Excelente</button>
                    </div>
                </div>

                <div class="mb-3">
                    <p class="mb-1 fw-semibold">Cor:</p>
                    <div id="colorButtons">
                        <span class="color-circle bg-white"></span>
                        <span class="color-circle bg-secondary selected"></span>
                        <span class="color-circle bg-danger"></span>
                        <span class="color-circle bg-primary"></span>
                    </div>
                </div>

                <div class="mb-3">
                    <p class="mb-1 fw-semibold">Quantidade:</p>
                    <div class="d-flex align-items-center quantity-control">
                        <button class="btn btn-outline-secondary">-</button>
                        <input type="text" class="form-control mx-2" value="1" readonly>
                        <button class="btn btn-outline-secondary">+</button>
                    </div>
                </div>

                <div>
                    <button class="btn btn-dark btn-cart">Adicionar ao Carrinho</button>
                </div>
        </div>
    </div>

    <script>

        document.querySelectorAll("#capacityButtons button").forEach(button => {
            button.addEventListener("click", () => {
                document.querySelectorAll("#capacityButtons button").forEach(btn => btn.classList.remove("active"));
                button.classList.add("active");
            });
        });

        document.querySelectorAll("#stateButtons button").forEach(button => {
            button.addEventListener("click", () => {
                document.querySelectorAll("#stateButtons button").forEach(btn => btn.classList.remove("active"));
                button.classList.add("active");
            });
        });

        document.querySelectorAll("#colorButtons .color-circle").forEach(circle => {
            circle.addEventListener("click", () => {
                document.querySelectorAll("#colorButtons .color-circle").forEach(cir => cir.classList.remove("selected"));
                circle.classList.add("selected");
            });
        });
    </script>