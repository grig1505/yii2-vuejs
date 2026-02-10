<?php

use yii\helpers\Html;
use common\components\multilingual\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Contact */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="contact-form">
    <a href="https://www.mapsdirections.info/ru/GPS-%D0%BA%D0%BE%D0%BE%D1%80%D0%B4%D0%B8%D0%BD%D0%B0%D1%82%D1%8B-Google-%D0%9A%D0%B0%D1%80%D1%82%D0%B0%D1%85.html" style="font-size:18px;" target="_blank"><?php echo Yii::t('backend', 'Address to coordinates application'); ?></a><br/><br/>
    <?php 
    $form = ActiveForm::begin(); ?>

    <?= $form->languageSwitcher($model); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'city')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'latitude')->textInput() ?>

    <?= $form->field($model, 'longitude')->textInput() ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'additional_number')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'fax')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
    <div id="errorMessage" style="color: red; display: none;">Этот файл не является pdf файлом. Пожалуйста, выберите другой файл pdf.</div>
    <div class="frame_uploads">
    <div  class="imgfile"><?= $form->field($model, 'direction_file')->fileInput(['id' => 'myFileInput']);?>Выберите файл и нажмите изменить!</div>
    <?php if(!empty($model->direction)){ ?>
    <div class="btn btn-outline-secondary btn-md imgs"><span>Удалить схему</span></div>
    <div class="imgclear">Расположение файла: /images/pdf/<?php echo $model->direction;?></div>	
    <?php }  ?> 
    </div>
    
    <!--?= $form->field($model, 'direction')->fileInput() ?>
    <php if ( ! empty($model->direction)) : ?>
        <= Html::img($model->getImageUrl(), ['width' => '256px']) ?>
        <= $form->field($model, 'delete_direction')->checkbox() ?>
    <php else : ?>
        <= $form->field($model, 'delete_direction')->hiddenInput()->label(false) ?>
    <php endif ?-->
    <?= $form->field($model, 'active')->dropDownList([
            0 => Yii::t('backend', 'No'),
            1 => Yii::t('backend', 'Yes')
        ]); ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

<?php ActiveForm::end(); ?>
<?php
$script = <<< JS
    
    $(document).ready(function() {
        var fileInput = document.getElementById('myFileInput');
        var errorMessage = document.getElementById('errorMessage');
        fileInput.addEventListener('change', function() {
        var file = this.files[0];
        var reader = new FileReader();
        reader.onload = function(e) {
            var arrayBuffer = e.target.result;
            var byteArray = new Uint8Array(arrayBuffer);
            // Проверка, является ли файл pdf по сигнатуре MIME-типа
            if (byteArray[0] === 0x25 && byteArray[1] === 0x50 && byteArray[2] === 0x44 && byteArray[3] === 0x46) {
            errorMessage.style.display = 'none'; // скрыть сообщение об ошибке
            console.log('Это PDF файл');
            } else {
            errorMessage.style.display = 'block'; // отобразить сообщение об ошибке
            console.log('Это не PDF файл');
            // Удаление файла из формы
            fileInput.value = null;
            }
        }
        reader.readAsArrayBuffer(file);
        });
        var file_db = "$model->direction";
        if(window.location.pathname == '/contact/update' && (file_db != '') ){
            $(".imgfile").hide();
        }else{
            $(".imgfile").show();

        }
    });

    $(".imgs span").click(function () {
        $(".imgfile").show();
        $.ajax({
            type: "GET",
            url: "/contact/imgs-del",
            data: "id=$model->contact_id",
            success: function(data){
                //location.reload();
            $(".imgclear").hide();
            $(".imgs").hide(); 
            },
            error: function () {
                console.log("ERROR");
            }
        });
});
JS;
$this->registerJs($script);
?>
</div>
