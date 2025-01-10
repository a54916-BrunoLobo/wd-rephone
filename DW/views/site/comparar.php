<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Comparar';
$this->registerCssFile('@web/css/comparar.css');

?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div class="container my-5">
    <h2 class="text-center mb-5" style="font-weight:bold">Compare diferentes Telemóveis ou diferentes Modelos</h2>

    <div class="row justify-content-center">
    <?php for ($i = 0; $i < 2; $i++): ?>
    <div class="col-md-5 col-sm-6">
        <div class="text-center">
            <select class="form-select phone-dropdown mb-4"
                    data-target="#phone-details-<?= $i ?>">
                
                <option value="" <?= !$selectedPhoneId && $i == 0 ? 'selected' : '' ?>>
                    Selecione um telefone
                </option>
                
                <?php foreach ($phones as $phone): ?>
                    <option value="<?= $phone->phone_id ?>"
                        <?php
                        if ($i === 0 && $selectedPhoneId && $phone->phone_id == $selectedPhoneId) {
                            echo 'selected';
                        }
                        ?>
                    >
                        <?= $phone->phone_brand . ' ' . $phone->phone_model ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div id="phone-details-<?= $i ?>" class="phone-details">
                <p>Selecione um telefone para ver os detalhes.</p>
            </div>
        </div>
    </div>
<?php endfor; ?>

    </div>
</div>

<script>
$('.phone-dropdown').change(function () {
    var phoneId = $(this).val();
    var targetDiv = $($(this).data('target'));

    if (phoneId) {
        $.ajax({
            url: '<?= Url::to(['site/get-phone-details']) ?>',
            method: 'GET',
            data: { id: phoneId },
            success: function (response) {
                if (response.success) {
                    var data = response.data;
                    targetDiv.html(`
                        <ul class="list-unstyled">
                            <li><strong>Ecrã:</strong> ${data.phone_size}</li>
                            <li><strong>Ram:</strong> ${data.ram ? data.ram.ram_name : 'N/A'}</li>
                            <li><strong>Armazenamento:</strong> ${data.storage ? data.storage.storage_name : 'N/A'}</li>
                            <li><strong>Peso:</strong> ${data.phone_weight}</li>
                            <li><strong>Câmara Frontal:</strong> ${data.phone_scamera}</li>
                            <li><strong>Câmara Traseira:</strong> ${data.phone_pcamera}</li>
                            <li><strong>Bateria:</strong> ${data.phone_battery}</li>
                            <li><strong>Chip:</strong> ${data.phone_chip}</li>
                            <li><strong>Rede móvel e wireless:</strong> ${data.phone_conection}</li>
                        </ul>
                    `);
                } else {
                    targetDiv.html('<p>Erro ao carregar os detalhes do telefone.</p>');
                }
            },
            error: function () {
                targetDiv.html('<p>Erro ao carregar os detalhes do telefone.</p>');
            }
        });
    } else {
        targetDiv.html('<p>Selecione um telefone para ver os detalhes.</p>');
    }
});
</script>

<script>
$(document).ready(function () {

    $('.phone-dropdown').each(function () {
        if ($(this).val()) {
            $(this).trigger('change');
        }
    });
});
</script>