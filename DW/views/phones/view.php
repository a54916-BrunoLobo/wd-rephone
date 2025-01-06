<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Phones $model */

$this->title = $model->phone_id;
$this->params['breadcrumbs'][] = ['label' => 'Phones', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="phones-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'phone_id' => $model->phone_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'phone_id' => $model->phone_id], [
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
            'phone_id',
            'phone_size',
            'phone_price',
            'phone_battery',
            'phone_pcamera',
            'phone_scamera',
            'phone_chip',
            'phone_model',
            'phone_weight',
            'phone_brand',
            'phone_conection',
            'color_id',
            'condition_id',
            'ram_id',
            'storage_id',
        ],
    ]) ?>

</div>
