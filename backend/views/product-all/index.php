<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use common\models\ProductAll;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\ProductAllSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Все товары';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="product-index">

	<h1><?= Html::encode($this->title) ?></h1>
	<?php // echo $this->render('_search', ['model' => $searchModel]); ?>

 
	<p>
		<?= Html::a('Добавить товар', ['create'], ['class' => 'btn btn-success']) ?>
	</p>

	<?= GridView::widget([
		'dataProvider' => $dataProvider,
		'filterModel'  => $searchModel,
		'columns'      => [
/* 			[
				'class' => 'yii\grid\SerialColumn',
				'contentOptions' => ['style' => 'width:10px;'], // Здесь
			], */
			//['class' => 'yii\grid\SerialColumn'],

			//'name',
			[
				'attribute' => 'product_id',
				'label' => 'id',
				'value' => function ($item) {
					return '<div style="width:30px;white-space: wrap;">' .$item->product_id. '</div>' ;
				},
				'format' => 'raw',
				'headerOptions' => ['width' => '30px'],
				//'filter' => false
		    ],
			[
				'attribute' => 'name',
				'label' => 'Название товара',
				'value' => function ($item) {
					return '<a href="/product-all/update?id='.$item->product_id.'"><div style="white-space: wrap;">' .$item->name . '</div></a>';//max-width:400px;
				},
				'format' => 'raw',
			],
            /*[
				'label' => 'Категория',
				'value' => function (\common\models\ProductAll $item) {
					return implode(',<br> ', \yii\helpers\ArrayHelper::getColumn($item->categories, 'name'));
				},
				'format' => 'raw',
			]*/
  			[
				
				'label' => 'Категория',
				'value' => function (ProductAll $item) {
				  $categories = implode(',<br> ', ArrayHelper::getColumn($item->categories, 'name'));
				  return '<div style="max-width:400px;white-space: wrap;">' . $categories . '</div>';
				},
			   'format' => 'raw',
			 //    'filter' => Html::activeTextInput($searchModel, 'categoryFilter', [
			//	'class' => 'form-control',
			   // ]),  
				'filter' => false
			],  
/*  			[
				'attribute' => 'deleted_at',
				'label' => 'Статус',
				//'label' => Yii::t('backend', 'Publication date'),
				'value' => function ($data) {
					if($data->deleted_at == 1){
						return 'выкл';
					}else{
						return 'вкл';
					}			 
					},
				'format' => 'html',
			],  */
/* 			[
				'header' => 'Вкл/Выкл',
                'class' => 'yii\grid\CheckboxColumn',
                'checkboxOptions' => function ($model, $key, $index, $column) {
				  //	$options['onclick'] = 'updatefield('.$model->product_id.')';
				 //	$options['onclick'] = 'updatefield('.$model->product_id.')';
					//$options['checked'] = ( $model->deleted_at != 1 ) ? ['checked' => "checked"] : [];
				// return $options;
				return ['checked' => $model->deleted_at != 1 ? true : false];
                }
            ], */
			[
			'attribute' => 'deleted_at',
			'label' => 'Вкл./Выкл.',
			'value' => function ($data) {
				if ($data['deleted_at'] == '1') {
					return Html::checkbox('deleted_at',0,['onclick' => 'clk('.$data->product_id.')']);
				} else {
					return Html::checkbox('deleted_at',1,['onclick' => 'clk('.$data->product_id.')']);

				}

			}, 
			'format' => 'raw',
			'filter' => false
            ],
			[
				'header' => 'Удалить',
				'class'    => 'yii\grid\ActionColumn',
				'template' => '{delete}'//{update}
			],
		],
	]); 
	
 

	?>
	<?php
$script = <<< JS
 
		function clk(id){
			$.ajax({
				url: '/product-all/update-field',
				type: 'GET',
				data: {
					id: id
					//id: $(this).val()
				},
				success: function(res){
					console.log(res);
				}
			});
		};
    
JS;
//маркер конца строки, обязательно сразу, без пробелов и табуляции
$this->registerJs($script, yii\web\View::POS_END);
?>
</div>
