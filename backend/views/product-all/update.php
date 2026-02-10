<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ProductAll */

$this->title = Yii::t('backend', 'Update: ', [
		'modelClass' => 'Product',
	]) . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Pages'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="page-update">

	<h1><?= Html::encode($this->title) ?></h1>

	<?= $this->render('_form', [
		'model' => $model,
		//'model2' => $model2,
	]) ?>

</div>
