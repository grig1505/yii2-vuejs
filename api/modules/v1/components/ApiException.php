<?php

namespace api\modules\v1\components;

use Yii;
use yii\base\UserException;

/**
 * Class ApiException
 * @package api\modules\v1\components
 */
class ApiException extends UserException
{
    const CODE_ERROR = 0;
    const CODE_SUCCESS = 1;

    public function __construct($code = 0)
    {
        $message = isset($this->getMessages()[$code]) ? Yii::t('api', $this->getMessages()[$code]) : '';
        parent::__construct($message, $code);
    }

    /**
     * @return array
     */
    public static function getMessages()
    {
        return [
            self::CODE_ERROR => 'Error',
            self::CODE_SUCCESS => 'Success',
        ];
    }
}