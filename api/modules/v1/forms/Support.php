<?php

namespace api\modules\v1\forms;

use yii\base\Model;
use Yii;

/**
 * Class Support
 */
class Support extends Model
{
    public $message;
    public $description;
    public $email;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['email', 'message'], 'required'],
            ['email', 'email'],
            ['message', 'descriptionSet'],
        ];
    }

    public function descriptionSet($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $this->description = $this->message;
        }
    }
}
