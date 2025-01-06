<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Condition $model */

$this->title = 'Create Condition';
$this->params['breadcrumbs'][] = ['label' => 'Conditions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="condition-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
