<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Rephone - About';

$this->registerCssFile('@web/css/about_us.css');
?>

<main class="container mt-5 pt-5">

    <div class="row align-items-center mb-5">

        <div class="col-lg-6">
            <div>
                <img src="<?=\yii\helpers\Url::to('@web/assets/historia.jpg') ?>" 
                     class="img-fluid mx-auto mt-4 rounded shadow" 
                     alt="História da Empresa"
                     style="max-width: 100%; height: auto; border-radius: 8px; border: 1px solid black;">
            </div>
        </div>

        <div class="col-lg-6">
            <h2 class="fw-bold mb-1 ms-3 mt-5">A Nossa História</h2>
            <div class="accordion" id="accordionExample">
                <div id="collapseOne" class="accordion-collapse collapse show" 
                     aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        Somos uma empresa Portuguesa fundada em 2006. Inicialmente dedicada à venda de telefones a veteranos de guerra, a RePhone 
                        proporciona agora a venda e fornecimento de telemóveis novos e recondicionados a preços acessíveis ao público.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center bg-success text-white py-5 my-5" style="width: 100%;">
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
                    <div id="collapseOne" class="accordion-collapse collapse show" 
                         aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            A RePhone está empenhada em oferecer produtos sustentáveis e acessíveis. Utilizamos práticas responsáveis e apoiamos a economia circular através da venda de dispositivos recondicionados, garantindo qualidade e segurança aos nossos clientes.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5 text-center">
                <img src="<?=\yii\helpers\Url::to('@web/assets/compromisso.jpg') ?>" 
                     class="img-fluid mt-4 rounded shadow" 
                     alt="Compromisso da Empresa"
                     style="width: 100%; height: auto; border-radius: 8px; border: 1px solid black;">
            </div>
        </div>
    </div>

</main>
