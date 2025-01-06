<?php

use app\models\Ram;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RamSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Rams';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ram-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Ram', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'ram_id',
            'ram_name',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Ram $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'ram_id' => $model->ram_id]);
                 }
            ],
        ],
    ]); ?>


</div>
