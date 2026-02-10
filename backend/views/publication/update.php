<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Publication */

$this->title = Yii::t('backend', 'Update: ', [
    'modelClass' => 'Publication',
]) . $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Publications'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="publication-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
