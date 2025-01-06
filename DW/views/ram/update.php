<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Ram $model */

$this->title = 'Update Ram: ' . $model->ram_id;
$this->params['breadcrumbs'][] = ['label' => 'Rams', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->ram_id, 'url' => ['view', 'ram_id' => $model->ram_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="ram-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
