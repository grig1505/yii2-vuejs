<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\PublicationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Publications');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="publication-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Publication'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
          //  ['class' => 'yii\grid\SerialColumn'],

            'publication_id',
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
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{delete}',
            ],
        ],
    ]); ?>
</div>
