<?php

use common\components\multilingual\widgets\ActiveForm;
use vova07\imperavi\Widget as Redactor;
use yii\helpers\{
    Html,
    URL
};

/* @var $this yii\web\View */
/* @var $model common\models\News */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="news-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->languageSwitcher($model); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'content')->widget(Redactor::class, [
        'settings' => [
            'lang' => 'ru',
            'minHeight' => 200,
            'pastePlainText' => true,
            'imageUpload' => Url::to(['image-upload']),
            'fileUpload'  => Url::to(['file-upload']),
            'plugins' => [
                'imagemanager',
                'table',
                'filemanager',
            ],
        ],
    ]) ?>

    <?php //$form->field($model, 'created_at')->textInput() ?>

    <?= $form->field($model, 'active')->dropDownList([
            0 => Yii::t('backend', 'No'),
            1 => Yii::t('backend', 'Yes')
        ]); ?>

    <?= $form->field($model, 'meta')->textInput() ?>

    <label class="control-label" for="created_at"><?= Yii::t('backend', 'Publication date') ?></label>
    <?= $form->field($model, 'created_at')->widget(\kirjuha1982\datetimepicker\Datetimepicker::class,[ 'options' => [
            'lang'=>'ru',
            'inline' => true,
            'format' => 'unixtime',
            'timepicker' => false,
        ]])->label(false);
    ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
