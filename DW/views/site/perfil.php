<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Perfil';

$this->registerCssFile('@web/css/perfil.css');
?>

    <div class="container my-5" style="font-family:inter">
        <div class="card">

            <div class="gradient-bar"></div>


            <div class="p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="d-flex align-items-center">
                        <img src="https://via.placeholder.com/100" alt="Profile Picture" class="rounded-circle me-3" style="width: 100px; height: 100px;">
                        <div>
                            <h5 class="mb-0">Alexa Rawles</h5>
                            <p class="text-muted mb-0">alexarawles@gmail.com</p>
                        </div>
                    </div>

                    <div>
                        <button class="btn btn-dark">Editar</button>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="name" value="Alexa Rawles">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="alexarawles@gmail.com">
                    </div>
                </div>

                <div>
                    <h4 class="mb-4 mt-4">Histórico de Compras:</h4>
                    <div class="row purchase-history">
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card h-100 shadow-sm">
                                <div class="position-relative">
                                    <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">
                                </div>
                                <div class="card-body text-center">
                                    <p class="card-title small fw-semibold mb-2">
                                        Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                    </p>
                                    <h5 class="fw-bold" style="color: black">139,99€</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6">
                            <div class="card h-100 shadow-sm">
                                <div class="position-relative">
                                    <img src="https://via.placeholder.com/200" class="card-img-top p-3" alt="Product Image">
                                </div>
                                <div class="card-body text-center">
                                    <p class="card-title small fw-semibold mb-2">
                                        Smartphone XIAOMI Redmi 13C (6.74'' - 8GB - 256GB - Preto)
                                    </p>
                                    <h5 class="fw-bold" style="color: black">139,99€</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>