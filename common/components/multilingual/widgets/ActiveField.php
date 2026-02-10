<?php

namespace common\components\multilingual\widgets;

use Yii;
use common\components\multilingual\helpers\MultilingualHelper;
use common\components\multilingual\assets\FormLanguageSwitcherAsset;

/**
 * Class ActiveField
 */
class ActiveField extends \yii\bootstrap\ActiveField
{
    /**
     * @var string
     */
    public $language;
    /**
     * @var bool
     */
    public $multilingual = false;

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        if ($this->language && ($this->model->getBehavior('multilingual') || $this->multilingual)) {
            $this->attribute = MultilingualHelper::getAttributeName($this->attribute, $this->language);
            $activeLanguage = (Yii::$app->language === $this->language);
            $switcherUsed = isset(Yii::$app->assetManager->bundles[FormLanguageSwitcherAsset::class]);
            $this->options = array_merge($this->options, [
                'data-lang' => $this->language,
                'data-toggle' => 'multilingual-field',
                'class' => ($activeLanguage ? 'in' : ''),
                'style' => ((!$activeLanguage && $switcherUsed) ? 'display:none' : ''),
            ]);
        }
    }
}