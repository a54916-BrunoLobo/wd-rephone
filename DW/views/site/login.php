<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'RePhone - Login';

$this->registerCssFile('@web/css/login.css');

?>

<div class="login-container text-center">
    <h1 class="mb-3" style="font-weight:600;">Login</h1>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'action' => ['site/login'],
        'method' => 'post',
    ]); ?>

    <div class="mb-4">
        <?= $form->field($model, 'user_mail')->input('email', [
            'placeholder' => 'Email',
            'class' => 'form-control',
        ])->label(false) ?>
    </div>

    <div class="mb-4">
        <?= $form->field($model, 'user_pwd')->passwordInput([
            'placeholder' => 'Senha',
            'class' => 'form-control',
        ])->label(false) ?>
    </div>

    <button type="submit" class="btn btn-primary w-50">Entrar</button>

    <?php ActiveForm::end(); ?>

    <div class="mt-3">
        <small>Não tem uma conta? <a href="<?= \yii\helpers\Url::to(['site/register']) ?>">Registre-se agora.</a></small>
    </div>
</div>