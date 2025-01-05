<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Perfil';

$this->registerCssFile('@web/css/pwrfil.css');
?>
<nav class="navbar navbar-expand-lg py-2" style="background-color:#FFFFFF;">

<div class="container-fluid ms-5 ms-lg-5">

            <button class="navbar-toggler text-black" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" style="border:none;">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a class="navbar-brand text-black fs-3 ms-2" style="font-weight: bolder; font-family: inter" href="../index/index.php">RePhone</a>

            <div class="collapse navbar-collapse justify-content-between" id="navbarNav" style="font-family:inter">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500;" href="../Catalgo/Catalgo.php">Loja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500;" href="#">Recondicionados</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500;" href="../Comparar/Comparar.php">Comparar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black me-4 fs-5 ms-4" style="font-weight:500;" href="../about_us/about_us.php">Sobre nós</a>
                    </li>
                </ul>
            </div>


            <div class="d-flex align-items-center" style="font-family: inter">
                <a href="../Carrinho/carrinho.php" class="btn d-flex flex-column align-items-center text-black me-4" style="border: none; background: none;">
                    <i class="bi bi-cart-fill fs-3"></i>
                    <span>Carrinho</span>
                </a>
            </div>
        </div>
    </nav>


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