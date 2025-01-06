<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Phones $model */

$this->title = 'Update Phones: ' . $model->phone_id;
$this->params['breadcrumbs'][] = ['label' => 'Phones', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->phone_id, 'url' => ['view', 'phone_id' => $model->phone_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="phones-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
