<?php

namespace common\components\multilingual\db;

/**
 * Trait MultilingualLabelsTrait
 */
trait MultilingualLabelsTrait
{
    /**
     * @param $attribute
     * @return mixed
     */
    public function getAttributeLabel($attribute)
    {
        if ($this->isAttributeMultilingual($attribute)) {
            return $this->getMultilingualAttributeLabel($attribute);
        } else {
            return parent::getAttributeLabel($attribute);
        }
    }

}
