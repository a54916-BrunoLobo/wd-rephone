<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Phones $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="phones-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'phone_id')->textInput() ?>

    <?= $form->field($model, 'phone_size')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_price')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_battery')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_pcamera')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_scamera')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_chip')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_model')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_weight')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_brand')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_conection')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'color_id')->textInput() ?>

    <?= $form->field($model, 'condition_id')->textInput() ?>

    <?= $form->field($model, 'ram_id')->textInput() ?>

    <?= $form->field($model, 'storage_id')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
