<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Request */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Requests'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Request');
\yii\web\YiiAsset::register($this);
?>
<div class="request-view">

    <h1><?=Yii::t('backend', 'Request')?></h1>

    <p>
    <?php

if ($model->status == $model::STATUS_CREATED) {
    if ($model->type != $model::TYPE_SITE_SUPPORT) {
        echo Html::a(Yii::t('backend', 'Approve'), ['update', 'id' => $model->request_id], ['class' => 'btn btn-success'])
        ;
    } else {
        echo Html::a(Yii::t('backend', 'Approve'), ['approve', 'id' => $model->request_id], ['class' => 'btn btn-success'])
        ;
    }

    echo ' ' . Html::a(Yii::t('backend', 'Decline'), ['decline', 'id' => $model->request_id], [
        'class' => 'btn btn-danger',
        'data' => [
            'confirm' => Yii::t('backend', 'Are you sure you want to decline?'),
            'method' => 'post',
        ],
    ]);
}

?>
    </p>

    <?php

if (!empty($model->category)) {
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
            'email:email',
            'phone',
            'city',
            [
                'label' => Yii::t('backend', 'Country'),
                'value' => \common\models\User::getCountry($model->country),
            ],
            'company',
            'position',
            [
                'label' => Yii::t('backend', 'Type'),
                'value' => $model->getTypeName(),
            ],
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
                'label' => Yii::t('backend', 'Created At'),
                'value' => Yii::$app->formatter->asDatetime($model->created_at),
                'format' => 'html',
            ],
        ],
    ]);
} else {
    echo DetailView::widget([
        'model' => $model,
        'attributes' => [
            'email:email',
            [
                'label' => Yii::t('backend', 'Type'),
                'value' => $model->getTypeName(),
            ],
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
                'label' => Yii::t('backend', 'Created At'),
                'value' => Yii::$app->formatter->asDatetime($model->created_at),
                'format' => 'html',
            ],
        ],
    ]);
}

?>

</div>
