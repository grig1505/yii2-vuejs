<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\PageSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Pages');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'title',
            'slug',
        [
            'attribute' => 'active',
            'content' => function ($data) {
                return ([
                    0 => Yii::t('backend', 'No'),
                    1 => Yii::t('backend', 'Yes'),
                ])[$data->active];},
            'filter' => [
                0 => Yii::t('backend', 'No'),
                1 => Yii::t('backend', 'Yes'),
            ],
        ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update}',
            ]
        ],
    ]); ?>
</div>
