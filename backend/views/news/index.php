<?php

use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\NewsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'News');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="news-index">

    <h1><?=Html::encode($this->title)?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?=Html::a(Yii::t('backend', 'Create News'), ['create'], ['class' => 'btn btn-success'])?>
    </p>
    <?=GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'news_id',
        'title',
        [
            'attribute' => 'created_at',
            'label' => Yii::t('backend', 'Publication date'),
            'value' => function ($data) {return Yii::$app->formatter->asDate($data->created_at);},
            'format' => 'html',
        ],
        [
            'attribute' => 'active',
            'content' => function ($data) {
                if($data->active == 0){
                    return 'No';
                }else if($data->active == 1){
                    return 'Yes';
                }else{
                    return '-';
                }
                /*return ([
                    0 => Yii::t('backend', 'No'),
                    1 => Yii::t('backend', 'Yes'),
                ])[$data->active]; */
            },
            'filter' => [
                0 => Yii::t('backend', 'No'),
                1 => Yii::t('backend', 'Yes'),
            ],
        ],
        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{update}',
        ],
        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{delete}',
        ],
    ],
]);?>
</div>
