<?php

use yii\helpers\Html;
use yii\grid\GridView;
use backend\models\User;
use yii\helpers\ArrayHelper;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\UserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Users');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?php // Html::a(Yii::t('backend', 'Create User'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            //['class' => 'yii\grid\SerialColumn'],
            'user_id',
            'name',
            'email:email',
            'additional_number',
            /*[
            'attribute' => 'country',
            'content'=>function($data){
                return $data->getCountryName();
            },
            'filter' => \backend\models\User::getCountriesMapping(),
            //'filter' => ArrayHelper::map(User::find()->where(['type'=>'dep'])->orderBy(['country' => SORT_ASC])->all(), 'user_id', 'country'),
            // 'filter' => ArrayHelper::map(User::find()->select('country')->where('country != ""')->asArray()->all(), 'country', 'user_id'),
            ], */
            'city',
            //'company',
            // 'phone',
            // 'group',
            // 'type',
            // 'status',
            [
                'attribute' => 'group',
                'content'=>function($data){
                    return $data->getRoleName();
                },
                'filter' => \backend\models\User::getRoleMapping(),
            ],
            [
                'attribute' => 'type',
                'content'=>function($data){
                    return ($data->group != \backend\models\User::ROLE_MANAGER) ? "---" : $data->getTypeName();
                },
                'filter' => \backend\models\User::getTypeMapping(),
            ],
            [
                'attribute' => 'status',
                'content'=>function($data){
                    return $data->getStatusName();
                },
                'filter' => \backend\models\User::getStatusMapping(),
            ],
            [
                'attribute' => 'created_at',
                'value'=>function($data){return Yii::$app->formatter->asDatetime($data->created_at,'Y');},
                'format' => 'html',
            ],
            [
                'attribute' => 'updated_at',
                'value'=>function($data){ return $data->updated_at ? Yii::$app->formatter->asDatetime($data->updated_at,'dd.MM.yyyy') : 'Никогда'; },
                'format' => 'html',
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
