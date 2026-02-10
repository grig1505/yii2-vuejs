<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\ContactSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Contacts');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contact-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a(Yii::t('backend', 'Create Contact'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
         //   ['class' => 'yii\grid\SerialColumn'],

            'contact_id',
            'title',
            'city',
            'address',
            //'latitude',
            // 'longitude',
            // 'phone',
            // 'fax',
            'email:email',
            // 'active',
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
