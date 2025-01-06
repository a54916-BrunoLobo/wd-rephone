<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Condition $model */

$this->title = 'Update Condition: ' . $model->condition_id;
$this->params['breadcrumbs'][] = ['label' => 'Conditions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->condition_id, 'url' => ['view', 'condition_id' => $model->condition_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="condition-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
