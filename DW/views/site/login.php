<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Login';

$this->registerCssFile('@web/css/login.css');

?>

<div class="login-container text-center">
    <a class="brand" href="<?= Url::to(['site/index']) ?>">RePhone</a>
    <h1 class="mb-1" style="font-weight:600;">Login</h1>
    <div class="mb-2">
        <img src="<?= Yii::getAlias('@web') ?>/assets/user.png" alt="User Icon" class="user_icon">
    </div>
    <form>
        <div class="mb-4">
            <input type="email" class="form-control" id="email" placeholder="Email" required>
        </div>
        <div class="mb-4">
            <input type="password" class="form-control" id="password" placeholder="Palavra-Passe" required>
        </div>
        <button type="submit" class="btn btn-primary w-50">Entrar</button>
    </form>
    <div class="mt-3" style="font-size: 21px">
        <small>Não tem uma Conta? 
            <a href="<?= Url::to(['site/register']) ?>">Criar Conta.</a>
        </small>
    </div>
</div>