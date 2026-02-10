<?php

use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin();?>

    <?=$form->field($model, 'email')->textInput(['maxlength' => true])?>

    <?=$form->field($model, 'name')->textInput(['maxlength' => true])?>

    <?=$form->field($model, 'phone')->textInput(['maxlength' => true])?>

    <?=$form->field($model, 'company')->textInput(['maxlength' => true])?>

    <?=$form->field($model, 'country')->dropDownList(\backend\models\User::getCountriesMapping())?>

    <?=$form->field($model, 'city')->textInput(['maxlength' => true])?>

    <div class="form-group field-user-category">
    <label class="control-label" for="user-category"><?php echo Yii::t('backend', 'Department') ?></label><br/><br/><?php

if ($list = \common\models\Category::getFilterMappingTop()) {
    $existing = [];
    foreach ($model->getUserCategories()->all() as $category) {
        $existing[$category['category_id']] = $category['manager_id'];
    }

    echo '<table class="table">';

    foreach ($list as $id => $cat) {
        echo '<tr><td>' . $cat . '</td><td>';
        echo '<input class="form-control" type="checkbox" name="User[user_categories][' . $id . '][cid]" value="' . $id . '" ';
        if (isset($existing[$id])) {
            echo 'checked';
        }
        echo '></td>';
        echo '<td>' . Html::dropDownList('User[user_categories][' . $id . '][uid]', isset($existing[$id]) ? $existing[$id] : null, [0 => Yii::t('backend', 'Please select manager...')] + ArrayHelper::map(User::find()->active()->managerRole()->all(), 'user_id', 'name'), ['class' => 'form-control']) . '</td></tr>';
    }

    echo '<tr><td></td><td></td><td></td></tr>';
    echo '</table>';
}

?>
    </div>

    <?=$form->field($model, 'status')->dropDownList(\backend\models\User::getStatusMapping())?>

    <div class="form-group">
        <?=Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'])?>
    </div>

    <?php ActiveForm::end();?>

</div>
