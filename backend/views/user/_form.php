<?php

use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model \backend\models\UserForm */
/* @var $form yii\widgets\ActiveForm */
/* @var $category \common\models\Category */

$tree = \common\models\Category::getWidgetTree();
?>

	<div class="user-form">

		<?php $form = ActiveForm::begin(); ?>

		<?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>

		<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

		<?= $form->field($model, 'phone')->textInput(['maxlength' => true]); ?>

		<?= $form->field($model, 'additional_number')->textInput(['maxlength' => true]) ?>

		<?= $form->field($model, 'company')->textInput(['maxlength' => true]) ?>

		<?= $form->field($model, 'country')->dropDownList(\backend\models\User::getCountriesMapping()) ?>

		<?= $form->field($model, 'city')->textInput(['maxlength' => true]) ?>

		<?= $form->field($model, 'group')->dropDownList(\backend\models\User::getRoleMapping()) ?>

		<div id="manager-widget" style="display: none">
			<?= $form->field($model, 'type')->label(Yii::t('backend', 'Manager Type'))->dropDownList(\backend\models\User::getTypeMapping()) ?>
		</div>

		<div id="admin-widget" style="display: none">
			<h3>Уведомление о заявках</h3>
			<div class="row">
				<div class="col-xs-12 col-md-6" id="category-list">
					<?php
					 
                    echo Html::activeInput('hidden', $model, 'category_id[]', ['value' => 0]);
					echo \common\widgets\Tree::widget([
						'items'         => $tree,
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
		</div>
		<?php
 /* 			 foreach($list = \common\models\Category::getFilterMappingTop2() as $k){
				 echo $k;
			 }  */
			 
			?>

		<div class="form-group field-user-category" id="user-widget" style="display: none">
			<label class="control-label" for="user-category"><?php echo Yii::t('backend', 'Department') ?></label><br/><br/><?php

			if ($list = \common\models\Category::getFilterMappingTop()) {
				$existing = [];
				foreach ($model->getUserCategories() as $category) {
					$existing[$category['category_id']] = $category['manager_id'];
				}

				echo '<table class="table">';

				$managersList = ArrayHelper::map(
					User::find()
						->select(['user_id', 'name'])
						->active()
						->managerRole()
						->all(),
					'user_id',
					'name'
				);
				$managersList = ['' => Yii::t('backend', 'Please select manager...')] + $managersList;
				foreach ($list as $id => $cat) {
					echo '<tr><td>' . $cat . '</td><td>';
					echo Html::checkbox(
						Html::getInputName($model, 'user_categories[' . $id . '][cid]'),
						ArrayHelper::getValue($model, ['user_categories', $id, 'cid']) !== null,
						[
							'class' => 'form-control',
							'value' => $id
						]);
					echo '</td>';
					echo '<td>' . Html::activeDropDownList(
							$model,
							'user_categories[' . $id . '][uid]',
							$managersList,
							[
								'class' => 'form-control',
							]
						) . '</td></tr>';
				}

				echo '<tr><td></td><td></td><td></td></tr>';
				echo '</table>';
			}

			?>
		</div>


		<?= $form->field($model, 'status')->dropDownList(\backend\models\User::getStatusMapping()) ?>

		<?php if (Yii::$app->user->identity->group === \backend\models\User::ROLE_ADMIN) : ?>
			<?= $form->field($model, 'new_password')->textInput(['maxlength' => true])->label(Yii::t('backend', 'New Password')) ?>
		<?php endif; ?>

		<div class="form-group">
			<?= Html::submitButton($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Update'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
		</div>

		<?php ActiveForm::end(); ?>

	</div>

<?php $this->registerJs(<<<js
jQuery(function($) {
	var select = $('#userform-group'), 
	user = $('#user-widget'), 
	manager = $('#manager-widget'),
	admin = $('#admin-widget');
	
	function groupChanged() {
		switch (select.val()) 
		{
			case '10':
				user.hide();
				admin.show();
				manager.show();
				break;
			case '20':
				user.hide();
				manager.hide();
				admin.show();
				break;
			default:
				manager.hide();
				admin.hide();
				user.show();
				break;
		}
	}
	select.on('change', groupChanged);
	groupChanged();
})
js
);