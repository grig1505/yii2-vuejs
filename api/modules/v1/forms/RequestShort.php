<?php

namespace api\modules\v1\forms;

use api\modules\v1\models\Request;
use yii\base\Model;
use Yii;

/**
 * Class RequestShort
 */
class RequestShort extends Model
{
    public $type;
    public $message;
    public $sphere;
    public $description;
    public $category_id;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['type', 'message', 'sphere'], 'required'],
            [['type', 'sphere'], 'integer'],
            ['message', 'descriptionSet'],
            ['sphere', 'categorySet'],
        ];
    }

    public function descriptionSet($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $this->description = $this->message;
        }
    }

    public function categorySet($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $this->category_id = $this->sphere;
        }
    }
}
