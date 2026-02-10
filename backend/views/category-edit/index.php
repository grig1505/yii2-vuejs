<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel backend\models\CategoryEditSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Категории';
$this->params['breadcrumbs'][] = $this->title;
 
?>
<div class="category-index">
	<h1><?= Html::encode($this->title) ?></h1>
	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>
	<p>
		<?= Html::a('Создать категорию', ['create'], ['class' => 'btn btn-success']); ?>
	</p>
	<br>
	<!--?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel'  => $searchModel,
		'columns'      => [
			//['class' => 'yii\grid\SerialColumn'],
			[
				'attribute' => 'category_id',
				'label' => 'id',
				'value' => function ($item) {
					return $item->category_id ;
				},
				'format' => 'raw',
				//'filter' => false
		    ],
			//'name',
   			[
				'label' => 'Категории',
				'attribute' => 'name'
			],  
			[
				'label' => 'Родительская категория',
				'value' => function (\common\models\CategoryAll $item) {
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
	]); ?-->

	<div class="row">
		<div class="col-xs-12 col-md-6" id="category-list">
			<?php $mod->renderCategoriesTree($mod->recursiveForeach());	?>
		</div>
	</div>
<style>
	.has-children{
	position: relative;
	}
	.accordion{
	display: inline-block;
	}
	.accordion .children {
	display: none;
	padding-left: 15px;
	 
	}
	.category-name{
	font-size: 12pt;
	position: relative;
	}
	.accordion li{
	list-style: none;
	text-transform: uppercase;
	}
	.accordion .has-children > .category-name {
	cursor: pointer;
	}

	.accordion .has-children > .category-name .toggle {
	font-weight: bold;
	}
	.toggle{
	position: absolute;
	left: -22px;
	font-size: 25px;
	top: -7px;
	}
	.glyphicon{
	padding-left: 7px;
	}
</style>
<script>
	document.addEventListener('DOMContentLoaded', function() {
	const categories = document.querySelectorAll('.accordion .has-children > .category-name');

	categories.forEach(function(category) {
		category.addEventListener('click', function() {
		const childrenContainer = this.nextElementSibling;
		if (childrenContainer.style.display === "none") {
			childrenContainer.style.display = "block";
			this.querySelector('.toggle').textContent = ' - ';
		} else {
			childrenContainer.style.display = "none";
			this.querySelector('.toggle').textContent = ' + ';
		}
		});
	});
	});
</script>

</div>
