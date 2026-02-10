<?php
use common\components\multilingual\widgets\ActiveForm;
use kartik\file\FileInput;
use vova07\imperavi\Widget as Redactor;
use common\models\ProductFiles;
use yii\helpers\{
	Html,
	URL
};
/* @var $this yii\web\View */
/* @var $model \backend\models\ProductAllForm */
/* @var $form yii\widgets\ActiveForm */
/* @var $category common\models\Category */
/* @var $user common\models\User */

$tree = \common\models\CategoryAll::getWidgetTree();
$sphere_tree = \common\models\Sphere::getWidgetTree();
 
$textInputConfig = ['maxlength' => true];  ?>
<div class="page-form">
		<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]);  
		echo $form->field($model, 'order')->textInput($textInputConfig);
		//echo $form->field($model, 'original_id')->textInput($textInputConfig);
		//echo $form->field($model, 'manufacturer')->textInput($textInputConfig);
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
		echo $form->field($model, 'formula')->textInput($textInputConfig);
		echo $form->field($model, 'cas_number')->textInput($textInputConfig);
		echo $form->field($model, 'user_id')->dropDownList($model->getUserManagers()); ?>
        <div id="errorMessage" style="color: red; display: none;">Этот файл не является изображением. Пожалуйста, выберите изображение.</div>
		<div class="row">
			<div class="col-xs-2 col-md-2">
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
				'showRemove' => true,

				'showCaption' => false,
				'showPreview' => false,
				'browseClass' => 'btn btn-success btn-block' ,
				'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ' ,
				'browseLabel' => 'Выберите изображение'
			],
			'pluginEvents' => [
				'fileclear' => "function() { 
					$.ajax({
						url: '" . Url::to(['product-all/delete-image', 'id' => $model->product_id]) . "',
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
		]); 
		
		?>
			</div>
			</div>
		
		<?php if(!empty($model->image)): 
			?>
	    <img id="kvfileremove" src="<?=  Yii::$app->params['frontend-protocol'].'://'.Yii::$app->params['frontend-host'] . DIRECTORY_SEPARATOR .$model->containsETSImages($model->image); ?>" width="150px" alt="">	
			<br>
		<div id="kvfileremove1" class="kvfileremove btn">Удалить картинку</div>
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
					'items'         => $tree,
					'valueCallback' => function ($item) use ($model) {
						//var_dump($item['label']);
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
		<br>
		<hr>
		<br>
		<h3>Сферы применения</h3>
		<div class="row">
			<div class="col-xs-12 col-md-6" id="sphere-list">
				<?php
				echo \common\widgets\Tree::widget([
					'items'         => $sphere_tree,
					'valueCallback' => function ($item) use ($model) {
						$html = $item['label'];
						$html .= Html::activeInput('checkbox', $model, 'sphere_id[]', [
							'class'   => 'pull-right',
							'value'   => $item['id'],
							'checked' => in_array($item['id'], $model->sphere_id),
						]);
						return $html;
					}
				]);
				?>
			</div>
		</div>
		<br>
		<hr>
		<br>
		<div class="row">
		<div id="errorMessage2" style="color: red; display: none;">Этот файл не является pdf. Пожалуйста, выберите pdf.</div>	
			<div class="col-xs-12 col-md-2" id="uploads-list">
				<?php // $form->field($model, 'uploadFiles[]')->fileInput(['multiple' => true]) ?>
				<?= 
				$form->field($model, 'uploadFiles[]')->widget(FileInput::class, [
					'options' => [
						'id' => 'myFileInput2',  
						'accept' => 'pdf/*',
						'multiple' => true
					],
					'showMessage' => true,
					'pluginOptions' => [
						'initialPreviewAsData' => false,
						'initialPreviewConfig' => [
						//	['caption' => 'Image']
						],
						'overwriteInitial' => false,
						'showUpload' => false,
						'showRemove' => true,
						'showCaption' => false,
						'showPreview' => false,
						'browseClass' => 'btn btn-success btn-block' ,
						'browseIcon' => '<i class="glyphicon glyphicon-camera"></i> ' ,
						'browseLabel' => 'Выберите документ'
					],
				]); 
				?>
 
			</div>
		</div>
		<div class="row">
			<div class="col-xs-3 col-md-3">
		<h4 style="font-weight: bold;font-size: 14px;">Загруженные документы</h4>
		
		<?php  
			$files2 = ProductFiles::find()
			->where(['product_id' => $model->product_id, 'access_level' => 0])
			->all();
			foreach ($files2 as $file) {
			?>
			<div style="cursor:pointer;display: block;" id="kvfileremove11" class="kvfr"><span style="display: none;" id="remove_id_file"><?= $file->product_file_id; ?></span> Удалить (<?= $file->name; ?>)</div>
			<?php 
			}
		    ?>
			</div>
		</div>
		<br>
		<hr>
		<br>
		<div class="row">
			<div class="col-md-3">	<?php echo $form->field($model, 'deleted_at')->dropDownList(
           ['1' => 'да', NULL => 'нет'],
           ['prompt'=>'Выберите значение'],
           ); ?>
            </div>
	</div>
	<br>
	<hr>
	<br>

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

		var input = $('#productallform-meta_description');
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
					url: '/product-all/delete-image?id=$model->product_id',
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

		$('.kvfr').on('click', function() {		
			var myBlck = $('#remove_id_file').text();
			console.log(myBlck);
		//	if (confirm('Вы уверены, что хотите удалить документ?')) {
				$.ajax({
					url: '/product-all/delete-doc?id='+myBlck,
					type: 'GET',
					success: function(data) {
					//	var myBlock = document.getElementById('kvfr2');
					//	var myBlock2 = document.getElementById('kvfr3');
					//	myBlock.style.display = 'none';
					//	myBlock2.style.display = 'none';
					console.log('Документ успешно удален');
					
					},
					error: function(xhr, status, error) {
						console.log('Возникла ошибка при удалении документа');
					}

				});
			//	return location.reload();
		//	}
		//	else {
		//		return false;
		//	} 
			//location.reload(); 
        });

		var fileInput2 = document.getElementById('myFileInput2');
		var errorMessage2 = document.getElementById('errorMessage2');

		fileInput2.addEventListener('change', function() {
		var file = this.files[0];
		var reader = new FileReader();

		reader.onload = function(e) {
			var arrayBuffer = e.target.result;
			var byteArray = new Uint8Array(arrayBuffer);

			// Проверяем, начинается ли файл с '%PDF-' . Это обычная сигнатура для PDF-файлов
			if (byteArray[0] === 0x25 && byteArray[1] === 0x50 && byteArray[2] === 0x44 && byteArray[3] === 0x46 && byteArray[4] === 0x2D) {
			errorMessage2.style.display = 'none'; // скрыть сообщение об ошибке
			console.log('Это PDF файл');
			} else {
			errorMessage2.style.display = 'block'; // отобразить сообщение об ошибке
			console.log('Это не PDF файл');
			// Удаление файла из формы
			fileInput2.value = null;
			}
		};

		reader.readAsArrayBuffer(file);
		}); 

 

    });
JS;
//маркер конца строки, обязательно сразу, без пробелов и табуляции
$this->registerJs($script, yii\web\View::POS_END);
?>