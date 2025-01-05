<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Carrinho';

$this->registerCssFile('@web/css/carrinho.css');
?>

<div class="container-fluid py-3 bg-white shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="fs-5 fw-bold m-0"><a href="#" class="text-dark text-decoration-none">&lt; Voltar</a></h1>
                <h1 class="fs-4 fw-bold m-0">RePhone</h1>
            </div>
        </div>

    <div class="container my-5">
        <h2 class="fw-bold mb-4">O meu carrinho</h2>
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm p-4 mb-4" id="product-list">
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card h-100 shadow-sm d-flex flex-column">
                                <div class="position-relative">
                                    <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">
                                </div>
                                <div class="card-body text-center d-flex flex-column">
                                    <p class="card-title small fw-semibold mb-2">
                                        Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                    </p>
                                    <h5 class="fw-bold text-dark mb-4">139,99€</h5>
                                    <div class="d-flex justify-content-end mt-auto">
                                        <a href="#" class="text-danger small fw-bold remover-link">Remover</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card h-100 shadow-sm d-flex flex-column">
                                <div class="position-relative">
                                    <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">
                                </div>
                                <div class="card-body text-center d-flex flex-column">
                                    <p class="card-title small fw-semibold mb-2">
                                        Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                    </p>
                                    <h5 class="fw-bold text-dark mb-4">139,99€</h5>
                                    <div class="d-flex justify-content-end mt-auto">
                                        <a href="#" class="text-danger small fw-bold remover-link">Remover</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card h-100 shadow-sm d-flex flex-column">
                                <div class="position-relative">
                                    <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">
                                </div>
                                <div class="card-body text-center d-flex flex-column">
                                    <p class="card-title small fw-semibold mb-2">
                                        Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                    </p>
                                    <h5 class="fw-bold text-dark mb-4">139,99€</h5>
                                    <div class="d-flex justify-content-end mt-auto">
                                        <a href="#" class="text-danger small fw-bold remover-link">Remover</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="fs-5 fw-bold mb-4">Resumo do Pedido</h2>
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
                        <button class="btn btn-dark w-100 mt-4">Ir para Compra</button>
                    </div>
                </div>
            </div>
        </div>
    </div>