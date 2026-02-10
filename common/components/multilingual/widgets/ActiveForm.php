<?php

namespace common\components\multilingual\widgets;

use common\components\multilingual\containers\MultilingualFieldContainer;

/**
 * Class ActiveForm
 */
class ActiveForm extends \yii\bootstrap\ActiveForm
{
    /**
     * @var string the default field class name when calling [[field()]] to create a new field.
     */
    public $fieldClass = 'common\components\multilingual\widgets\ActiveField';

    /**
     * @param \yii\base\Model $model
     * @param string $attribute
     * @param array $options
     * @return MultilingualFieldContainer|\yii\bootstrap\ActiveField
     */
    public function field($model, $attribute, $options = [])
    {
        $fields = [];
        $isNonMultilingual = (isset($options['multilingual']) && $options['multilingual'] === false);
        $isFieldMultilingual = (isset($options['multilingual']) && $options['multilingual']);
        $isAttributeMultilingual = ($model->getBehavior('multilingual') && $model->hasMultilingualAttribute($attribute));
        if (!$isNonMultilingual && ($isFieldMultilingual || $isAttributeMultilingual)) {
            $languages = array_keys($model->getBehavior('multilingual')->languages);
            foreach ($languages as $language) {
                $fields[] = parent::field($model, $attribute, array_merge($options, ['language' => $language]));
            }
        } else {
            return parent::field($model, $attribute, $options);
        }

        return new MultilingualFieldContainer(['fields' => $fields]);
    }

    /**
     * @param \yii\base\Model $model
     * @param string|null $view
     * @return string
     * @throws \Exception
     */
    public function languageSwitcher($model, $view = null)
    {
        return FormLanguageSwitcher::widget(['model' => $model, 'view' => $view]);
    }
}