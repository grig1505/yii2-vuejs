<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\SphereAll */

$this->title = 'Create Sphere';
$this->params['breadcrumbs'][] = ['label' => 'Spheres', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sphere-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
