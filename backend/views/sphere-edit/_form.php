<?php

use common\components\multilingual\widgets\ActiveForm;
use vova07\imperavi\Widget as Redactor;
use yii\helpers\Html;
use yii\helpers\Url;


/* @var $this yii\web\View */
/* @var $model common\models\SphereAll */
/* @var $form yii\widgets\ActiveForm */

$tree = \common\models\SphereAll::getWidgetTree();
//var_dump($model);die;
?>

<div class="sphere-form">

	<?php $form = ActiveForm::begin(); ?>

	<?= $form->languageSwitcher($model); ?>

	<?php // $form->field($model, 'order')->textInput(['maxlength' => true]) ?>

	<!--?= $form->field($model, 'original_id')->textInput(['maxlength' => true]) ?-->

	<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

	<?php // $form->field($model, 'meta_description')->textInput(['maxlength' => true]) ?>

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
		],
	]) ?>

	<h3>Родительская категория</h3>
	<p class="error"><?= Html::error($model, 'parent_id'); ?></p>
	<div class="row">
		<div class="col-xs-12 col-md-6" id="sphere-list">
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

	<?= $form->field($model, 'deleted_at')->textInput(['maxlength' => true]) ?>
	<div class="form-group">
		<?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
