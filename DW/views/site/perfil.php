<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'RePhone - Perfil';

$this->registerCssFile('@web/css/perfil.css');
?>

<div class="container" style="font-family: inter">
    <div class="card">

        <div class="gradient-bar"></div>

        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <img src="https://via.placeholder.com/100" alt="Profile Picture" class="rounded-circle me-3" style="width: 100px; height: 100px;">
                    <div>
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 me-2"><?= Html::encode($user->username) ?></h5>
                            <h5 class="mb-0"><?= Html::encode($user->userapelido) ?></h5>
                        </div>
                        <p class="text-muted mb-0"><?= Html::encode($user->user_mail) ?></p>
                    </div>
                </div>
            </div>

            <?php $form = ActiveForm::begin(); ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($user, 'username')->textInput(['class' => 'form-control'])->label('Nome') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($user, 'userapelido')->textInput(['type' => 'form-control'])->label('Apelido') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($user, 'user_mail')->textInput(['class' => 'form-control'])->label('Email') ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($user, 'user_pwd')
                        ->passwordInput(['class' => 'form-control', 'placeholder' => 'Deixe em branco para não alterar a senha'])
                        ->label('Nova Palavra-Passe') ?>
                </div>




            </div>

            <div class="text-end">
                <?= Html::submitButton('Salvar Alterações', ['class' => 'btn btn-dark']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>