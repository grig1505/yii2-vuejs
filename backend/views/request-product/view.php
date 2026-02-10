<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Request */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Requests Products'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Requests Products');
\yii\web\YiiAsset::register($this);
?>
<div class="request-view">

    <h1><?=Yii::t('backend', 'Requests Products')?></h1>

    <p>
    <?php

if ($model->status == $model::STATUS_CREATED) {

}

?>
    </p>

    <?php
    echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => Yii::t('backend', 'User'),
                'value' => $model->user_id ? 'Зарегистрирован' : 'Не зарегистрирован',
            ],
            [
                'label' => Yii::t('backend', 'Name'),
                'value' => $model->name,
            ],
            [
                'label' => Yii::t('backend', 'Subject'),
                'value' => $model->subject,
            ],
            'phone',
            'email',
            'company',
            'description:ntext',
            [
                'label' => Yii::t('backend', 'Status'),
                'value' => $model->getStatusName(),
            ],
            [
                'label' => Yii::t('backend', 'Department'),
                'value' => isset($model->category) ? $model->category->name : Yii::t('backend', 'No department'),
            ],
            [
                'label' => Yii::t('backend', 'City'),
                'value' => (isset($model->city) AND $model->city) ? $model->city : '---',
                'format' => 'html',
            ],
            'office',
            [
                'label' => Yii::t('backend', 'Created At'),
//                'value' => Yii::$app->formatter->asDatetime($model->created_at),
                'value' => date("d.m.Y H:i:s", $model->created_at + (3600 * 3)),
                'format' => 'html',
            ],
        ],
    ]);

?>

</div>
