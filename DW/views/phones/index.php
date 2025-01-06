<?php

use app\models\Phones;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PhonesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Phones';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="phones-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Phones', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'phone_id',
            'phone_size',
            'phone_price',
            'phone_battery',
            'phone_pcamera',
            //'phone_scamera',
            //'phone_chip',
            //'phone_model',
            //'phone_weight',
            //'phone_brand',
            //'phone_conection',
            //'color_id',
            //'condition_id',
            //'ram_id',
            //'storage_id',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Phones $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'phone_id' => $model->phone_id]);
                 }
            ],
        ],
    ]); ?>


</div>
