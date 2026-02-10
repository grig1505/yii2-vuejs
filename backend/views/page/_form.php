<?php

use common\components\multilingual\widgets\ActiveForm;
use vova07\imperavi\Widget as Redactor;
use yii\helpers\{
    Html,
    URL
};

/* @var $this yii\web\View */
/* @var $model common\models\Page */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="page-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->languageSwitcher($model); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'content')->widget(Redactor::class, [
        'settings' => [
            'lang' => 'ru',
            'replaceDivs' => false,
            'allowedTags' => ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div','span','img','br','strong','em','li','ul','ol','blockquote','a','table','hr','source','tbody','tr','td','th','video'],
            'minHeight' => 200,
            'pastePlainText' => true,
            'imageUpload' => Url::to(['image-upload']),
            'fileUpload'  => Url::to(['file-upload']),
         //   'deniedTags' => ['style'], // Оставляем только style, изначально их там два ['script', 'style']
            'plugins' => [
                'imagemanager',
                'table',
                'filemanager',
            ],
        ],
    ]) ?>

    <?= $form->field($model, 'active')->dropDownList([
            0 => Yii::t('backend', 'No'),
            1 => Yii::t('backend', 'Yes')
        ]); ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
