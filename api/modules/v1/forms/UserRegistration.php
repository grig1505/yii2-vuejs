<?php

namespace api\modules\v1\forms;

use api\modules\v1\models\User;
use common\validators\EmailValidator;
use common\validators\NameValidator;
use common\validators\PhoneValidator;
use yii\base\Model;
use Yii;

/**
 * Class UserRegistration
 * @property integer $user_id
 * @property string $phone
 * @property string $code
 * @property string $email
 * @property string $name
 */
class UserRegistration extends \common\models\Request
{
    public $sphere;
    public $password;
    public $message;
    public $description;
    public $category_id;
    public $email;
    public $name;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'email', 'phone', 'country', 'city', 'company', 'position', 'sphere', 'password', 'message'], 'required'],
            [['country', 'sphere', 'phone'], 'integer'],
            [['company', 'city', 'message'], 'string', 'max' => 300],
            ['name', NameValidator::class],
            //['phone', PhoneValidator::class],
            ['email', EmailValidator::class],
            /*['phone', function ($attribute, $params, $validator) {
                $query = User::find()
                    ->andWhere([$attribute => $this->{$attribute}]);
                if ($this->getPrimaryKey()) {
                    $query->andWhere(['!=', 'user_id', $this->getPrimaryKey()]);
                }
                if ($query->exists()) {
                    $validator->addError($this, $attribute, Yii::t('main', 'Phone number has already been taken.'));
                }
            }],*/
            [['email'], function ($attribute, $params, $validator) {
                $query = User::find()
                    ->andWhere(['lower(' . $attribute . ')' => mb_strtolower($this->{$attribute})]);
                if ($this->getPrimaryKey()) {
                    $query->andWhere(['!=', 'user_id', $this->getPrimaryKey()]);
                }
                if ($query->exists()) {
                    $validator->addError($this, $attribute, Yii::t('main', 'Email has already been taken.'));
                }
            }],
            ['message', 'descriptionSet'],
            ['sphere', 'categorySet'],
            ['password', 'string', 'min' => 6, 'max' => 72],
            ['password', 'match', 'pattern' => '/^[\S]+$/u'],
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
