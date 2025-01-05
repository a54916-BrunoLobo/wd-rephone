<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - DetalhesEntrega';

$this->registerCssFile('@web/css/det_tele.css');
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


            <div class="d-flex align-items-center" style="font-family: inter">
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

    <main class="container mt-5">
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
</main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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