<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BuyHistory $model */

$this->title = 'Create Buy History';
$this->params['breadcrumbs'][] = ['label' => 'Buy Histories', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="buy-history-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
