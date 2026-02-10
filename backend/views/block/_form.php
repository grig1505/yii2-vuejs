<?php

use common\components\multilingual\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\BlockLang;
/* @var $this yii\web\View */
/* @var $model common\models\Block */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="block-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->languageSwitcher($model); ?>

    <?= ($model->isNewRecord) ? $form->field($model, 'type')->dropDownList(\common\models\Block::getTypeMapping()) : $form->field($model, 'typer')->textInput(['value' => $model->getTypeName(), 'readonly' => true]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'subtitle')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sectitle')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'href')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'hrefpdf')->textInput(['maxlength' => true]) ?>
 
     

    <div  class="imgfile"><?php // $form->field($model, 'hrefpdf')->fileInput();?></div>

    <?php 
    $lgr =''; foreach( ['ru','en','cn','tr'] as $lang) { 
    $fileinbd = 'hrefpdf' . '_' . $lang; 
    ?>
    <div class="in field-block-hrefpdf_<?= $lang;?>" data-lang="<?= $lang;?>" data-toggle="multilingual-field" <?= ('ru' == $lang)?'':'style="display:none"';?>>
    <?php if(!empty($model->$fileinbd)){ ?>
    <!--div class="imgs">
    <span class="delfile" style="cursor: pointer;"  data-id="<?php // $model->block_id;?>" data-lang="<?php // $lang;?>">Удалить файл</span>
    </div-->
    <div class="imgclear">  <?php // echo $model->$fileinbd; ?></div>	
    <?php }  ?> 
    </div>

    <?php }  ?>
      
 
    <?= $form->field($model, 'sort')->textInput() ?>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
    <!--?php
$script = <<< JS
    
    $(document).ready(function() {
        $(".delfile").click(function() {
        var id = $(this).data("id");
        var lang = $(this).data("lang");
       // var location = '/block/update?id='+id;
        console.log(id, lang);
        $(".imgfile").show();
        $.ajax({
            type: "GET",
            data: {id,lang},
            url: "/block/dlfile",
            success: function(data){
          
           // location.reload();
            $(".imgclear").hide();
           // $(".imgs").hide(); 
            },
            error: function () {
                console.log("ERROR");
            }
        });
    });

    });

JS;
$this->registerJs($script);
?-->  
</div>
