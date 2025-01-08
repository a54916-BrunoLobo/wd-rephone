<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\db\ActiveRecord;

$this->title = 'RePhone - Register';
$this->registerCssFile('@web/css/register.css');
?>

<div class="register-container text-center">
    <h1 class="mb-3" style="font-weight:600;">Registo</h1>
    <div class="mb-4">
        <img src="<?= Yii::getAlias('@web/assets/user.png') ?>" alt="User Icon" class="user_icon">
    </div>

    <?php $form = ActiveForm::begin([
        'id' => 'register-form',
        'action' => ['site/register'],
        'method' => 'post',
    ]); ?>

    <div class="mb-4">
        <?= $form->field($model, 'username')->textInput([
            'placeholder' => 'Nome',
            'class' => 'form-control',
        ])->label(false) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'userapelido')->textInput([
            'placeholder' => 'Apelido',
            'class' => 'form-control',
        ])->label(false) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'user_mail')->input('email', [
            'placeholder' => 'Email',
            'class' => 'form-control',
        ])->label(false) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'user_pwd')->passwordInput([
            'placeholder' => 'Palavra-Passe',
            'class' => 'form-control',
        ])->label(false) ?>
    </div>

    <button type="submit" class="btn btn-primary w-50">Registar</button>

    <?php ActiveForm::end(); ?>

    <div class="mt-3" style="font-size: 21px">
        <small>Já tem uma Conta? <a href="<?= \yii\helpers\Url::to(['site/login']) ?>">Entrar Agora.</a></small>
    </div>
</div>