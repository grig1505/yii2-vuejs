<?php

use common\components\multilingual\widgets\ActiveForm;
use kartik\file\FileInput;
use vova07\imperavi\Widget as Redactor;
use yii\helpers\{
	Html,
	URL
};
/* @var $this yii\web\View */
/* @var $model \backend\models\ProductForm */
/* @var $form yii\widgets\ActiveForm */
/* @var $category common\models\Category */
/* @var $user common\models\User */

$categories_tree = \common\models\Category::getWidgetTree();
$textInputConfig = ['maxlength' => true];
?>
<div class="page-form">
		<?php $form = ActiveForm::begin([
			'options' => ['enctype' => 'multipart/form-data']
		]);  
		echo $form->field($model, 'order')->textInput($textInputConfig);
		echo $form->field($model, 'original_id')->textInput($textInputConfig);
		echo $form->field($model, 'formula')->textInput($textInputConfig);
		echo $form->field($model, 'manufacturer')->textInput($textInputConfig);
		echo $form->field($model, 'name')->textInput($textInputConfig);
		echo $form->field($model, 'description')->widget(Redactor::class, [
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
		]); 
		echo $form->field($model, 'user_id')->dropDownList($model->getUserManagers()); ?>
        <div id="errorMessage" style="color: red; display: none;">Этот файл не является изображением. Пожалуйста, выберите изображение.</div>
		<?= $form->field($model, 'image')->widget(FileInput::class, [
			'options' => [
				'id' => 'myFileInput',  
				'accept' => 'image/*'
			],
			'pluginOptions' => [
				'initialPreviewAsData' => false,
				'initialPreviewConfig' => [
					['caption' => 'Image']
				],
				'overwriteInitial' => false,
				'showUpload' => false,
				'showRemove' => true
			],
			'pluginEvents' => [
				'fileclear' => "function() { 
					$.ajax({
						url: '" . Url::to(['product/delete-image', 'id' => $model->product_id]) . "',
						type: 'GET',
						success: function(data) {
							// Обновим виджет или выполним дополнительные действия после удаления
						},
						error: function(xhr, status, error) {
							// Обработка ошибок при выполнении запроса
						}
					});
				}",
			]
		]); ?>

		<img id="kvfileremove" src="<?= Yii::getAlias('/'.$model->image); ?>" width="200px" alt="">

		<?php if(!empty($model->image)): ?>
		<div id="kvfileremove1" class="kvfileremove">Удалить картинку</div>
		<?php endif; 

		echo $form->field($model, 'meta_description', [
			'parts' => [
				'{label}' => Html::activeLabel($model, 'meta_description')
						. ' '
						. Html::tag('span', '<span id="charsTyped"></span>/<span id="charsLeft"></span>', ['class' => 'badge'])
			],
		])->textInput($textInputConfig); 
		?>

		<h3>Категории</h3>
		<div class="row">
			<div class="col-xs-12 col-md-6" id="category-list">
				<?php
				echo \common\widgets\Tree::widget([
					'items'         => $categories_tree,
					'valueCallback' => function ($item) use ($model) {
						$html = $item['label'];
						$html .= Html::activeInput('checkbox', $model, 'category_id[]', [
							'class'   => 'pull-right',
							'value'   => $item['id'],
							'checked' => in_array($item['id'], $model->category_id),
						]);
						return $html;
					}
				]);
				?>
			</div>
		</div>
		<?php echo $form->field($model, 'deleted_at')->textInput($textInputConfig); ?>
	</div>

	<div class="form-group">
		<?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
	</div>
    <?php ActiveForm::end(); ?>

</div>

<?php //$this->registerJsFile('/css/script.js', ['depends' => [\yii\web\JqueryAsset::class]]); ?>
<?php
$script = <<< JS
 
    $(document).ready(function() {
		var input = $('#productform-meta_description');
		var current = $('#charsTyped'), left = $('#charsLeft');
		function updateFieldLength() {
			var len = input.val().length;
			current.text(len);
			left.text(500 - len);
		}		
		updateFieldLength();
		input.on('input', updateFieldLength);

		var fileInput = document.getElementById('myFileInput');
		var errorMessage = document.getElementById('errorMessage');
		fileInput.addEventListener('change', function() {
			var file = this.files[0];
			var reader = new FileReader();
			reader.onload = function(e) {
				var arrayBuffer = e.target.result;
				var byteArray = new Uint8Array(arrayBuffer);
				// Проверка, является ли файл изображением по сигнатуре MIME-типа
				if (byteArray[0] === 0xFF && byteArray[1] === 0xD8 && byteArray[2] === 0xFF) {
					errorMessage.style.display = 'none'; // скрыть сообщение об ошибке
					console.log('Это изображение');
				} else {
					errorMessage.style.display = 'block'; // отобразить сообщение об ошибке
					console.log('Это не изображение');
					// Удаление файла из формы
					fileInput.value = null;
				}
			}
			reader.readAsArrayBuffer(file);
		});

		$('.kvfileremove').on('click', function() {
			if (confirm('Вы уверены, что хотите удалить изображение?')) {
				$.ajax({
					url: '/product/delete-image?id=$model->product_id',
					type: 'GET',
					success: function(data) {
						var myBlock = document.getElementById('kvfileremove');
						var myBlock2 = document.getElementById('kvfileremove1');
						myBlock.style.display = 'none';
						myBlock2.style.display = 'none';
						console.log('Изображение успешно удалено');
						//location.reload(); // перезагрузка страницы
					},
					error: function(xhr, status, error) {
						console.log('Возникла ошибка при удалении изображения');
					}
				});
			}
			else {
				return false;
			}
        });
    });
JS;
//маркер конца строки, обязательно сразу, без пробелов и табуляции
$this->registerJs($script, yii\web\View::POS_END);
?>