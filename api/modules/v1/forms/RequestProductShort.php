<?php

namespace api\modules\v1\forms;

use yii\base\Model;

/**
 * Class RequestShort
 */
class RequestProductShort extends Model
{
    public $message;
    public $description;
    public $category_id;
    public $departament_id;
    public $product_id;
    public $status;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['message'], 'required'],
            [['category_id', 'product_id', 'departament_id'], 'integer'],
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
