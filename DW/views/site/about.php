<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile('@web/css/about_us.css');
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


    <main class="container mt-5 pt-5">

        <div class="row align-items-center mb-5">

            <div class="col-lg-6">
                <div class="bg-black" style="width: 100%; height: 400px;">
                    <div class="bg-white mx-auto" style="width: 200px; height: 350px;"></div>
                </div>
            </div>


            <div class="col-lg-6">
                <h2 class="fw-bold mb-1 ms-3 mt-5">A Nossa História</h2>
                <div class="accordion" id="accordionExample">
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            Somos uma empresa Portuguesa fundada em 1969. Inicialmente dedicada à venda de telefones a veteranos de guerra, a RePhone 
                            proporciona agora a venda e fornecimento de telemóveis novos e recondicionados a preços acessíveis ao público.
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="text-center bg-success text-white py-5 my-5">
            <h3 class="mb-4">RePhone Verde</h3>
            <div class="row">

                <div class="col-md-6">
                    <h1 class="fw-bold">30000</h1>
                    <p>Toneladas de Co2</p>
                </div>

                <div class="col-md-6">
                    <h1 class="fw-bold">100%</h1>
                    <p>Energias Renováveis</p>
                </div>
            </div>
        </div>

        <div class="container-fluid py-5" style="background-color: #F3F3F3;">
            <div class="row align-items-center">

                <div class="col-md-6">
                    <h2 class="fw-bold mb-4">O Nosso Compromisso</h2>
                    <div class="accordion" id="accordionExample">
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                A RePhone está empenhada em oferecer produtos sustentáveis e acessíveis. Utilizamos práticas responsáveis e apoiamos a economia circular através da venda de dispositivos recondicionados, garantindo qualidade e segurança aos nossos clientes.
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 text-center">
                    <div style="width: 80%; height: 300px; background-color: black; margin: auto;">

                    </div>
                </div>
            </div>
        </div>

    </main>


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
