<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\SphereEditSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Сферы применения';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sphere-index">

	<h1><?= Html::encode($this->title) ?></h1>
	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

	<p>
		<?= Html::a('Создать сферу', ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel'  => $searchModel,
		'columns'      => [
			//['class' => 'yii\grid\SerialColumn'],
			[
				'attribute' => 'sphere_id',
				'label' => 'id',
				'value' => function ($item) {
					return $item->sphere_id ;
				},
				'format' => 'raw',
				//'filter' => false
		    ],
			//'name',
   			[
				'label' => 'Сферы',
				'attribute' => 'name'
			],  
			[
				'label' => 'Родительская сфера',
				'value' => function (\common\models\SphereAll $item) {
					return $item->parent !== null
						? $item->parent->name
						: null;
				}
			],
			[
				'class'    => 'yii\grid\ActionColumn',
				'template' => '{update}{delete}'
			],
			[
				'attribute' => 'deleted_at',
				'label' => 'Статус',
				//'label' => Yii::t('backend', 'Publication date'),
				'value' => function ($data) {
					if($data->deleted_at != '' || $data->deleted_at == 1){
						return 'выкл'; //Yii::$app->formatter->asDate($data->deleted_at, 'php:d-m-Y');	
					}else{
						return 'вкл';
					}			 
					},
				'format' => 'html',
			], 
		],
	]); ?>
 
</div>
