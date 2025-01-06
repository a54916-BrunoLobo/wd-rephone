<?php

use app\models\BuyHistory;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\BuyHistorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Buy Histories';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="buy-history-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Buy History', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'user_id',
            'phone_id',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, BuyHistory $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'user_id' => $model->user_id, 'phone_id' => $model->phone_id]);
                 }
            ],
        ],
    ]); ?>


</div>
