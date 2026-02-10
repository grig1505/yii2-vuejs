<?php

use kartik\export\ExportMenu;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\RequestSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Requests');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="request-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
         //   ['class' => 'yii\grid\SerialColumn'],
            
            [
                'label'=>Yii::t('backend', '№'),
                'attribute' => 'request_id',
                 
            ],
            [
                'label'=>Yii::t('backend', 'Department'),
                'attribute' => 'category_id',
                'content'=>function($data){
                    return isset($data->category) ? $data->category->name : Yii::t('backend', 'No department');
                },
                'filter' => [0 => Yii::t('backend', 'No department')] + \common\models\Category::getFilterMappingTop(),
            ],
            [
                'attribute' => 'created_at',
                'value'=>function($data){return Yii::$app->formatter->asDatetime($data->created_at);},
                'format' => 'html',
            ],
            [
                'attribute' => 'status',
                'content'=>function($data){
                    return $data->getStatusName();
                },
                'filter' => \common\models\Request::getStatusMapping(),
            ],
            [
                'attribute' => 'type',
                'content'=>function($data){
                    return $data->getTypeName();
                },
                'filter' => \common\models\Request::getTypeMapping(),
            ],
            [
                'attribute' => 'name',
                'content'=>function($data){
                    return !empty($data->name) ? $data->name : '---';
                },
            ],
            [
                'attribute' => 'city',
                'content' => function($data) {
                    return !empty($data->city) ? $data->city : 'Не указан';
                }
            ],
            // 'city',
            // 'country',
            // 'company',
            // 'position',
            // 'type',
            // 'description:ntext',
            // 'status',
            // 'email_confirmed:email',
            // 'category_id',
            // 'created_at',

            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
            ],
        ],
    ]); ?>

    <div style="margin-bottom: 50px">
        <?php

        echo ExportMenu::widget(
            [
                'dataProvider' => $dataProvider,
                'exportConfig' => [
                    ExportMenu::FORMAT_HTML => false,
                    ExportMenu::FORMAT_TEXT => false,
                ],
                'batchSize' => 2000,
                'filename' => 'requests',

                'columns'      => [
                    'name',
                    'phone',
                    'email',
                    'city',
                    'company',
                    'position',
                    [
                        'attribute' => 'type',
                        'content'=>function($data){
                            return $data->getTypeName();
                        },
                    ],
                    'description',
                    [
                        'attribute' => 'status',
                        'content'=>function($data){
                            return $data->getStatusName();
                        },
                    ],
                    [
                        'label'=>Yii::t('backend', 'Department'),
                        'attribute' => 'category_id',
                        'content'=>function($data){
                            return isset($data->category) ? $data->category->name : Yii::t('backend', 'No department');
                        },
                    ],
                    [
                        'attribute' => 'created_at',
                        'value'=>function($data){return Yii::$app->formatter->asDatetime($data->created_at);},
                        'format' => 'html',
                    ],
                ],
            ]
        );
        ?>
    </div>
</div>
