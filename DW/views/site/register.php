<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'RePhone - Register';

$this->registerCssFile('@web/css/register.css');
?>

<div class="register-container text-center">
        <h1 class="mb-3" style="font-weight:600;">Registo</h1>
        <div class="mb-4">
            <img src="../assets/user.png" alt="User Icon" class="user_icon">
        </div>
        <form>
            <div class="mb-4">
                <input type="nome" class="form-control" id="nome" placeholder="Nome" required>
            </div>
            <div class="mb-4">
                <input type="apelido" class="form-control" id="apelido" placeholder="Apelido" required>
            </div>
            <div class="mb-4">
                <input type="email" class="form-control" id="email" placeholder="Email" required>
            </div>
            <div class="mb-4">
                <input type="password" class="form-control" id="password" placeholder="Palavra-Passe" required>
            </div>
            <button type="submit" class="btn btn-primary w-50">Registar</button>
        </form>
        <div class="mt-3" style="font-size: 21px">
            <small>Já tem uma Conta? <a href="../login/login.php">Entrar Agora.</a></small>
        </div>
    </div>