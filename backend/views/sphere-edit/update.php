<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\SphereAll */

$this->title = 'Изменить сферу: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Spheres', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->sphere_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sphere-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
