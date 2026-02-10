<?php

use kartik\export\ExportMenu;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\RequestSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('backend', 'Requests Products');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="request-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
           // ['class' => 'yii\grid\SerialColumn'],
            'request_id',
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
                'value'=>function($data){
                    return date("d.m.Y H:i:s", $data->created_at + (3600 * 3));
                },
                'format' => 'html',
            ],
            [
                'label'=>Yii::t('backend', 'Subject'),
                'attribute' => 'subject',
                'value'=>function($data){
                    return $data->subject;
                },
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
                'attribute' => 'name',
                'content'=>function($data){
                    return !empty($data->name) ? $data->name : '---';
                },
            ],
            // 'city',
            // 'country',
            // 'company',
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
            'filename' => 'request-product',

            'columns'      => [
                'name',
                [
                    'label'=>Yii::t('backend', 'Subject'),
                    'attribute' => 'subject',
                    'value'=>function($data){
                        return $data->subject;
                    },
                    'format' => 'html',
                ],
                'phone',
                'email',
                'company',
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
                'city',
                'office',
                [
                    'attribute' => 'created_at',
                    'value'=>function($data){
                        return date("d.m.Y H:i:s", $data->created_at + (3600 * 3));
                    },
                    'format' => 'html',
                ],
            ],
        ]
    );
    ?>
</div>
</div>
