<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Ram $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="ram-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'ram_id')->textInput() ?>

    <?= $form->field($model, 'ram_name')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
