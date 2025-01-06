<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PhonesSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="phones-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'phone_id') ?>

    <?= $form->field($model, 'phone_size') ?>

    <?= $form->field($model, 'phone_price') ?>

    <?= $form->field($model, 'phone_battery') ?>

    <?= $form->field($model, 'phone_pcamera') ?>

    <?php // echo $form->field($model, 'phone_scamera') ?>

    <?php // echo $form->field($model, 'phone_chip') ?>

    <?php // echo $form->field($model, 'phone_model') ?>

    <?php // echo $form->field($model, 'phone_weight') ?>

    <?php // echo $form->field($model, 'phone_brand') ?>

    <?php // echo $form->field($model, 'phone_conection') ?>

    <?php // echo $form->field($model, 'color_id') ?>

    <?php // echo $form->field($model, 'condition_id') ?>

    <?php // echo $form->field($model, 'ram_id') ?>

    <?php // echo $form->field($model, 'storage_id') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
