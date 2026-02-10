<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\ProductSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Товары';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

	<h1><?= Html::encode($this->title) ?></h1>
	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<p>*только те, которые на сайте.</p>
	<p>
		<?= Html::a('Добавить товар', ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel'  => $searchModel,
		'columns'      => [
			['class' => 'yii\grid\SerialColumn'],

			'name',
			[
				'label' => 'Категория',
				'value' => function (\common\models\Product $item) {
					return implode(', ', \yii\helpers\ArrayHelper::getColumn($item->categories, 'name'));
				}
			],

			[
				'class'    => 'yii\grid\ActionColumn',
				'template' => '{update}{delete}'
			],
		],
	]); 
	
 

	?>
</div>
