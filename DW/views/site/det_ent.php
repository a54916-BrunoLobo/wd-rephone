<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - DetalhesEntrega';
$this->registerCssFile('@web/css/det_ent.css');
$this->registerCssFile('@web/css/global.css');
?>

<div class="container mt-5">
        <!-- Container da Esquerda - Formulário de Detalhes de Entrega -->
        <div class="form-container">
                <h3 class="mb-4">Detalhes de Entrega</h3>
                <form>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="primeiroNome" class="form-label">Primeiro Nome <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="primeiroNome" placeholder="Primeiro Nome" required>
                        </div>
                        <div class="col-md-6">
                            <label for="ultimoNome" class="form-label">Último Nome <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="ultimoNome" placeholder="Último Nome" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" placeholder="seuemail@exemplo.com" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nif" class="form-label">NIF (Opcional)</label>
                            <input type="text" class="form-control" id="nif" placeholder="123456789">
                        </div>
                        <div class="col-md-6">
                            <label for="telefone" class="form-label">Telefone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="telefone" placeholder="+351 912345678" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="morada" class="form-label">Morada <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="morada" placeholder="Rua, número, cidade" required>
                    </div>
                    <small class="text-danger">*Campos Obrigatórios</small>
                </form>
            </div>
        </div>

        <!-- Container da Direita - Resumo do Pedido -->
        <div class="summary-container">
                <h5>Motorola razr 2024</h5>
                <p>Custos de Entrega</p>
                <hr>
                <h4>Total: 509.99€</h4>
                <div class="mt-3">
                    <button class="btn btn-outline-secondary w-100 mb-2">Multibanco</button>
                    <button class="btn btn-outline-secondary w-100">Mbway</button>
                </div>
                <button class="btn btn-dark w-100 mt-4" onclick="finalizarCompra()">Finalizar Compra</button>

<script>
function finalizarCompra() {
    window.location.href = "<?= Url::to(['site/finalizar-compra']) ?>";
}
</script>

            </div>
        </div>
    </div>
</div>
