<?php

namespace common\validators;

use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\ShortNumbersRegionCodeSet;
use Yii;
use yii\validators\Validator;

class PhoneValidator extends Validator
{
    /**
     * @var array
     */
    public $countries = ['RU', 'US', 'CN', 'TR'];
    /**
     * @var string
     */
    public $message = 'Phone number does not seem to be a valid phone number';
    /**
     * @var string
     */
    public $numberParseExceptionMessage = 'Unexpected Phone Number Format';

    /**
     * Validate attribute
     *
     * @param \yii\base\Model $model
     * @param string $attribute
     */
    public function validateAttribute($model, $attribute)
    {
        $this->countries = ShortNumbersRegionCodeSet::$shortNumbersRegionCodeSet;
        Validator::createValidator('string', $model, $attribute, ['min' => 6, 'max' => 26])->validateAttribute($model, $attribute);
        Validator::createValidator('match', $model, $attribute, ['pattern' => '/^\d+$/u'])->validateAttribute($model, $attribute);
        if (!$model->hasErrors($attribute)) {
            $result = false;
            try {
                $phoneNumberUtil = PhoneNumberUtil::getInstance();
                foreach ($this->countries as $country) {
                    $phoneNumber = $phoneNumberUtil->parse($model->$attribute, $country);
                    if ($phoneNumberUtil->isValidNumberForRegion($phoneNumber, $country)) {
                        $result = true;
                        break;
                    }
                }
                if (!$result) {
                    $model->addError($attribute, Yii::t('main', $this->message));
                }
            } catch (NumberParseException $e) {
                $model->addError($attribute, Yii::t('main', $this->numberParseExceptionMessage));
            }
        }
    }
}