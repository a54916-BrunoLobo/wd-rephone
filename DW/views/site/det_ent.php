<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - DetalhesEntrega';

$this->registerCssFile('@web/css/det_ent.css');
?>


<div class="top-bar"> </div>
    <h1 class="Voltar"> < Voltar </h1>
    <h1 class="RePhone"> RePhone </h1>
    <div class="container-fluid">
        <div class="form-container1">
            <h2 class="DE"> Detalhes de Entrega </h2>
            <form>
                <div class="input1">
                    <h4 class="Text-PM"> Primeiro Nome <span class="asterisco">*</span></h4>
                    <input type="text" class="PM" id=PM placeholder="" required>
                    <h4 class="Text-UM"> Último Nome <span class="asterisco">*</span></h4>
                    <input type="text" class="UM" placeholder="" required>
                </div>

                <div class="input2">
                    <h4 class="Text-Email"> Email <span class="asterisco">*</span></h4>
                    <input type="email" class="Email" placeholder="" required>
                </div>

                <div class="input3">
                    <h4 class="Text-NIF"> NIF (Opcional) </h4>
                    <input type="text" class="NIF" placeholder="" required>
                    <h4 class="Text-TELE"> Telefone <span class="asterisco">*</span></h4>
                    <input type="text" class="TELE" placeholder="" required>
                </div>

                <div class="input4">
                    <h4 class="Text-MOR"> Morada <span class="asterisco">*</span></h4>
                    <input type="text" class="MOR" placeholder="" required>
                </div>
                <h4 class="CO"> *Campos Obrigatórios </h4>
            </form>
            <div class="form-container2"> 
                <div class="payment-option">
                    <h4 class="multi-text">Multibanco</h4>
                    <img class="multi-icon" src="../assets/Multibanco.png" alt="Multibanco Icon">
                </div>
                <div class="payment-option">
                    <h4 class="mbway-text">Mbway</h4> 
                    <img class="mbway-icon" src="../assets/mbway.png" alt="Mbway Icon">
                </div>
                <form>
                    <div>
                        <button type="submit"> Finalizar Compra </button>
                    </div>
                </form>
                <div class="order-summary">
                    <div class="item">
                        <span class="item-name">Motorola razr 2024</span>
                        <span class="item-price">499.99€</span>
                    </div>
                    <div class="item">
                        <span class="item-name">Custos de Entrega</span>
                        <span class="item-price">10.00€</span>
                    </div>
                    <hr class="divider">
                    <div class="total">
                        <span class="total-text">Total</span>
                        <span class="total-price">509.99€</span>
                    </div>
                </div>
            </div>
        </div>
    </div>