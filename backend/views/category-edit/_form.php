<?php

use common\components\multilingual\widgets\ActiveForm;
use vova07\imperavi\Widget as Redactor;
use yii\helpers\Html;
use yii\helpers\FileHelper;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2; 
use yii\web\View; 

/* @var $this yii\web\View */
/* @var $model common\models\CategoryAll */
/* @var $form yii\widgets\ActiveForm */

$tree = \common\models\CategoryAll::getWidgetTree();
?>

<div class="category-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->languageSwitcher($model); ?>

	<?= $form->field($model, 'order')->textInput(['maxlength' => true]); ?>

	<!--?= $form->field($model, 'original_id')->textInput(['maxlength' => true]); ?-->

	<?= $form->field($model, 'name')->textInput(['maxlength' => true]); ?>

	<?= $form->field($model, 'meta_description')->textInput(['maxlength' => true]); ?>

	<?= $form->field($model, 'description')->widget(Redactor::class, [
		'settings' => [
			'lang'           => 'ru',
			'minHeight'      => 200,
			'pastePlainText' => true,
			'imageUpload'    => Url::to(['image-upload']),
			'fileUpload'     => Url::to(['file-upload']),
			'plugins'        => [
				'imagemanager',
				'table',
				'filemanager',
			],
			'formatting' => ['p', 'blockquote', 'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6','div'],
			'deniedTags'     => [], // Добавьте эту строку
		],
	]) ?>

	<h3>Родительская категория</h3>
	<p class="error"><?= Html::error($model, 'parent_id'); ?></p>
	<div class="row">
		<div class="col-xs-12 col-md-6" id="category-list">
			<?php
			echo \common\widgets\Tree::widget([
				'items'         => array_merge(
					[[
						'id'       => null,
						'label'    => 'Корневая категория',
						'parent'   => null,
						'selected' => false,
						'disabled' => false
					]],
					$tree
				),
				'valueCallback' => function ($item) use ($model) {
					$html = $item['label'];
					$html .= Html::activeInput('radio', $model, 'parent_id', [
						'class'   => 'pull-right',
						'value'   => (string)$item['id'],
						'checked' => $item['id'] == $model->parent_id,
					]);
					return $html;
				}
			]);
			?>
		</div>
	</div>
	<h3>Вывод категории в блок на главную</h3>
	<div class="row">
    <div class="col-lg-1">
	<?= $form->field($model, 'on_main')->dropDownList([''=>'Выберите...','1'=>'Да','0'=>'Нет'], []); ?>
   </div>
   <div class="col-lg-2">
    <?php  
	$iconsDir = Yii::getAlias('@frontend/web/src/static/departament-bg/');
	$iconsUrl = Yii::$app->request->baseUrl . '/src/static/departament-bg/';

	$iconsFiles = FileHelper::findFiles($iconsDir, [
	'only' => ['*.svg'],
	]);

	$iconsList = [];
	foreach ($iconsFiles as $v => $filePath) {
	$fileName = basename($filePath);
/* 	if (strpos($fileName, 'cat-link-') !== 0) {
		continue;
	} */
	$iconsList[$fileName] = Html::img($iconsUrl . $fileName, ['alt' => $fileName]) . ' ' . $fileName;
	}

	ksort($iconsList);
	echo $form->field($model, 'on_main_icon')->dropDownList($iconsList, [
	'prompt' => 'Выберите иконку',
	'encode' => false
	]);
	//echo '<img style="width:30px;"  src="'.$iconsDir.$model->on_main_icon.'"/>';
	?>
	
	</div>
	<div class="col-lg-2">
	<?= $form->field($model, 'on_main_url')->textInput(['maxlength' => true]);  ?>
	</div>
    </div>
	<div class="col-lg-12">
	<div class="col-lg-2">
	<?= $form->field($model, 'deleted_at')->dropDownList(
           ['1' => 'скрыто',
		   null => 'не скрыто'],
		   ['prompt'=>'Выберите значение'],
		   ['value' => $model['deleted_at']],
           ); 
		// echo '-'.(gettype($model['deleted_at']) == NULL)?'y':'n'.'-';  
		   ?>
	</div>
	</div>
	<div class="form-group">
		<?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>

