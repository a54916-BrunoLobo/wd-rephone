<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - DetalhesEntrega';
$this->registerCssFile('@web/css/det_ent.css');
$this->registerCssFile('@web/css/global.css');

$cartItems = Yii::$app->request->post('cart_items', []); // Receber os itens do carrinho
$total = 0; // Calcular o total
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<div class="container-fluid bg-white shadow-sm fixed-top">
    <div class="d-flex justify-content-between align-items-center p-3">
        <h1 class="fs-5 fw-bold m-0">
            <a href="<?= Yii::$app->urlManager->createUrl(['site/carrinho']) ?>" class="text-dark text-decoration-none">&lt; Voltar</a>
        </h1>
        <a href="<?= Yii::$app->homeUrl ?>" class="navbar-brand text-black fs-4 fw-bold m-0 text-decoration-none" style="font-weight: bolder;">RePhone</a>
    </div>
</div>

<div class="container d-flex justify-content-between align-items-start vh-100">
    <!-- Formulário de Detalhes de Entrega -->
    <div class="form-container col-lg-8 mb-4">
        <h3 class="mb-4">Detalhes de Entrega</h3>
        <form id="deliveryForm">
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
                    <input type="text" class="form-control" id="nif" placeholder="123456789" maxlength="9" pattern="\d{9}">
                </div>
                <div class="col-md-6">
                    <label for="telefone" class="form-label">Telefone <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="telefone" placeholder="912345678" maxlength="9" pattern="9\d{8}" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="morada" class="form-label">Morada <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="morada" placeholder="Rua, número, cidade" required>
            </div>
            <small class="text-danger">*Campos Obrigatórios</small>
        </form>
    </div>

    <!-- Resumo do Pedido -->
    <div class="summary-container col-lg-4 align-self-start">
        <div class="card-body">
            <h5>Resumo do Pedido</h5>
            <ul class="list-group mb-3">
                <?php foreach ($cartItems as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= Html::encode($item['name']) ?> (x<?= Html::encode($item['quantity']) ?>)</span>
                        <span><?= Html::encode($item['price'] * $item['quantity']) ?>€</span>
                    </li>
                <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>Custos de Entrega</span>
                    <span>10.00€</span>
                </li>
            </ul>
            <div class="d-flex justify-content-between fw-bold fs-5">
                <span>Total</span>
                <span><?= Html::encode($total + 10) ?>€</span>
            </div>
            <div class="mt-3">
                <button class="btn btn-outline-secondary w-100 mb-2 payment-method" id="multibanco" onclick="selectPayment('Multibanco')">Multibanco</button>
                <button class="btn btn-outline-secondary w-100 payment-method" id="mbway" onclick="selectPayment('Mbway')">Mbway</button>
            </div>
            <button class="btn btn-dark w-100 mt-4" id="finalizarCompraBtn">Finalizar Compra</button>
        </div>
    </div>
</div>

<script>
let selectedPaymentMethod = null;

function selectPayment(method) {
    selectedPaymentMethod = method;
    const buttons = document.querySelectorAll(".payment-method");

    buttons.forEach(button => {
        button.classList.remove("btn-dark");
        button.classList.add("btn-outline-secondary");
    });

    if (method === "Multibanco") {
        document.getElementById("multibanco").classList.remove("btn-outline-secondary");
        document.getElementById("multibanco").classList.add("btn-dark");
    } else if (method === "Mbway") {
        document.getElementById("mbway").classList.remove("btn-outline-secondary");
        document.getElementById("mbway").classList.add("btn-dark");
    }
}

document.getElementById("finalizarCompraBtn").addEventListener("click", function (event) {
    const form = document.getElementById("deliveryForm");

    // Validação Manual
    const primeiroNome = document.getElementById("primeiroNome").value.trim();
    const ultimoNome = document.getElementById("ultimoNome").value.trim();
    const email = document.getElementById("email").value.trim();
    const telefone = document.getElementById("telefone").value.trim();
    const nif = document.getElementById("nif").value.trim();
    const morada = document.getElementById("morada").value.trim();

    let errors = [];

    // Validar Campos Obrigatórios
    if (!primeiroNome) errors.push("O campo 'Primeiro Nome' é obrigatório.");
    if (!ultimoNome) errors.push("O campo 'Último Nome' é obrigatório.");
    if (!email || !/\S+@\S+\.\S+/.test(email)) errors.push("Por favor, insira um e-mail válido.");
    if (!telefone || !/^9\d{8}$/.test(telefone)) errors.push("O campo 'Telefone' deve começar com 9 e conter exatamente 9 dígitos.");
    if (nif && !/^\d{9}$/.test(nif)) errors.push("O campo 'NIF' deve conter exatamente 9 dígitos (se preenchido).");
    if (!morada) errors.push("O campo 'Morada' é obrigatório.");
    if (!selectedPaymentMethod) errors.push("Selecione o modo de pagamento.");

    if (errors.length > 0) {
        event.preventDefault();
        alert(errors.join("\n"));
    } else {
        // Redirecionar para finalizar compra
        window.location.href = "<?= Url::to(['site/finalizar-compra']) ?>";
    }
});
</script>