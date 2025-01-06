<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Ram $model */

$this->title = $model->ram_id;
$this->params['breadcrumbs'][] = ['label' => 'Rams', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="ram-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'ram_id' => $model->ram_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'ram_id' => $model->ram_id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'ram_id',
            'ram_name',
        ],
    ]) ?>

</div>
