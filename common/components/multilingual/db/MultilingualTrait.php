<?php

namespace common\components\multilingual\db;

use Yii;

/**
 * Trait MultilingualTrait
 */
trait MultilingualTrait
{
    /**
     * @var string
     */
    public $languageField = 'language';

    /**
     * @param string $language
     * @return $this
     */
    public function localized($language = null)
    {
        if (!$language) {
            $language = Yii::$app->language;
        }

        if (!isset($this->with['translations'])) {
            $this->with(['translation' => function ($query) use ($language) {
                $query->where([$this->languageField => $language]);
            }]);
        }

        return $this;
    }

    /**
     * @return $this
     */
    public function multilingual()
    {
        if (isset($this->with['translation'])) {
            unset($this->with['translation']);
        }
        $this->with('translations');
        return $this;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    //abstract public function with();
}