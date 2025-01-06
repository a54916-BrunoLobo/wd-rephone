<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BuyHistory $model */

$this->title = 'Update Buy History: ' . $model->user_id;
$this->params['breadcrumbs'][] = ['label' => 'Buy Histories', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->user_id, 'url' => ['view', 'user_id' => $model->user_id, 'phone_id' => $model->phone_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="buy-history-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
