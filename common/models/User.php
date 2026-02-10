<?php

namespace common\models;

use common\validators\EmailValidator;
use common\validators\NameValidator;
use common\validators\PhoneValidator;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $auth_key
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $email
 * @property string $name
 * @property string $phone
 * @property string $additional_number
 * @property string $company
 * @property string $city
 * @property string $lang
 * @property int $country
 * @property int $position
 * @property int $group
 * @property int $type
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property Session[] $sessions
 * @property UserCategory[] $userCategories
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    public $user_categories = [];

    const ROLE_USER = 0;
    const ROLE_MANAGER = 10;
    const ROLE_ADMIN = 20;
  

    const STATUS_CREATED = 0;
    const STATUS_ACTIVE = 10;
    const STATUS_BANNED = 20;

    const TYPE_NORMAL = 0;
    const TYPE_MAIN = 10;

    static $statuses = [
        User::STATUS_CREATED => 'Created',
        User::STATUS_ACTIVE => 'Active',
        User::STATUS_BANNED => 'Banned',
    ];

    static $groups = [
        User::ROLE_USER => 'User',
        User::ROLE_MANAGER => 'Manager',
        User::ROLE_ADMIN => 'Admin',
    ];

    static $types = [
        User::TYPE_NORMAL => 'Normal manager',
        User::TYPE_MAIN => 'Main manager',
    ];

    static $countries = [
         0 => 'Russia',
        10 => 'Ukraine',
        20 => 'Belarus',
        30 => 'Kazakhstan',
        40 => 'Azerbaijan',
        50 => 'Armenia',
        60 => 'Georgia',
        70 => 'Moldova',
        80 => 'Uzbekistan',
        90 => 'Tajikistan',
       100 => 'Kyrgyzstan',
       110 => 'Turkmenistan',
       120 => 'Estonia',
       130 => 'Latvia',
       140 => 'Lithuania',
       150 => 'Austria',
       160 => 'Argentina',
       170 => 'Belgium',
       180 => 'Bulgaria',
       190 => 'Bolivia',
       200 => 'Brazil',
       210 => 'United Kingdom',
       220 => 'Hungary',
       230 => 'Venezuela',
       240 => 'Vietnam',
       250 => 'Germany',
       260 => 'Greece',
       270 => 'Denmark',
       280 => 'Egypt',
       290 => 'Israel',
       300 => 'India',
       310 => 'Indonesia',
       320 => 'Iraq',
       330 => 'Iran',
       340 => 'Ireland',
       350 => 'Iceland',
       360 => 'Spain',
       370 => 'Italy',
       380 => 'Qatar',
       390 => 'Cyprus',
       400 => 'China',
       410 => 'Colombia',
       420 => 'Lebanon',
       430 => 'Liechtenstein',
       440 => 'Luxembourg',
       450 => 'Malaysia',
       460 => 'Malta',
       470 => 'Morocco',
       480 => 'Mexico',
       490 => 'Monaco',
       500 => 'Netherlands',
       510 => 'New Zealand',
       520 => 'Norway',
       530 => 'United Arab Emirates',
       540 => 'Paraguay',
       550 => 'Peru',
       560 => 'Poland',
       570 => 'Portugal',
       580 => 'Romania',
       590 => 'Saudi Arabia',
       600 => 'Northern Macedonia',
       610 => 'Serbia',
       620 => 'Singapore',
       630 => 'Syria',
       640 => 'Slovakia',
       650 => 'Slovenia',
       660 => 'USA',
       670 => 'Thailand',
       680 => 'Tunisia',
       690 => 'Turkey',
       700 => 'Finland',
       710 => 'France',
       720 => 'Croatia',
       730 => 'Montenegro',
       740 => 'Czech Republic',
       750 => 'Chile',
       760 => 'Switzerland',
       770 => 'Sweden',
       780 => 'Ecuador',
       790 => 'South Africa',
       800 => 'Japan'
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['auth_key', 'password_hash', 'email'], 'required'],
            [['country', 'group', 'type', 'status', 'created_at', 'updated_at'], 'integer'],
            [['auth_key'], 'string', 'max' => 32],
            ['lang', 'string', 'max' => 2],
            [['password_hash', 'password_reset_token', 'email'], 'string', 'max' => 255],
            [['company', 'city', 'position'], 'string', 'max' => 300],
            ['name', NameValidator::class],
            ['phone', PhoneValidator::class],
            ['email', EmailValidator::class],
            [['password_reset_token'], 'unique'],
            [['user_categories'], 'safe'],
            [['additional_number'], 'string', 'max' => 30],
            /*['phone', function ($attribute, $params, $validator) {
                $query = self::find()
                    ->active()
                    ->andWhere([$attribute => $this->{$attribute}]);
                if ($this->getPrimaryKey()) {
                    $query->andWhere(['!=', 'user_id', $this->getPrimaryKey()]);
                }
                if ($query->exists()) {
                    $validator->addError($this, $attribute, Yii::t('main', 'Phone number has already been taken.'));
                }
            }],*/
            [['email'], function ($attribute, $params, $validator) {
                $query = self::find()
                    ->active()
                    ->andWhere(['lower(' . $attribute . ')' => mb_strtolower($this->{$attribute})]);
                if ($this->getPrimaryKey()) {
                    $query->andWhere(['!=', 'user_id', $this->getPrimaryKey()]);
                }
                if ($query->exists()) {
                    $validator->addError($this, $attribute, Yii::t('main', 'Email has already been taken.'));
                }
            }],
        ];
    }

    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('main', 'ID'),
            'auth_key' => Yii::t('main', 'Auth Key'),
            'password_hash' => Yii::t('main', 'Password Hash'),
            'password_reset_token' => Yii::t('main', 'Password Reset Token'),
            'email' => Yii::t('main', 'Email'),
            'name' => Yii::t('main', 'Name'),
            'phone' => Yii::t('main', 'Phone'),
            'company' => Yii::t('main', 'Company'),
            'city' => Yii::t('main', 'City'),
            'country' => Yii::t('main', 'Country'),
            'position' => Yii::t('main', 'Position'),
            'lang' => Yii::t('main', 'Language'),
            'group' => Yii::t('main', 'Group'),
            'type' => Yii::t('main', 'Type'),
            'status' => Yii::t('main', 'Status'),
            'created_at' => Yii::t('main', 'Created At'),
            'updated_at' => Yii::t('main', 'Updated At'),
            'additional_number' => Yii::t('main', 'Additional Number'),
        ];
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByEmail($email, $active = true)
    {
        if ($active)
            return static::findOne(['email' => $email, 'status' => self::STATUS_ACTIVE]);
        else
            return static::findOne(['email' => $email]);
    }

    /**
     * Finds an identity by the given ID.
     * @param string|int $id the ID to be looked for
     * @return IdentityInterface the identity object that matches the given ID.
     * Null should be returned if such an identity cannot be found
     * or the identity is not in an active state (disabled, deleted, etc.)
     */
    public static function findIdentity($id)
    {
        return static::findOne(['user_id' => $id]);
    }

    /**
     * Finds an identity by the given token.
     * @param mixed $token the token to be looked for
     * @param mixed $type the type of the token. The value of this parameter depends on the implementation.
     * For example, [[\yii\filters\auth\HttpBearerAuth]] will set this parameter to be `yii\filters\auth\HttpBearerAuth`.
     * @return IdentityInterface the identity object that matches the given token.
     * Null should be returned if such an identity cannot be found
     * or the identity is not in an active state (disabled, deleted, etc.)
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        $session = Session::findOne(['token' => (string)$token]);
        return !empty($session->user_id)
            ? static::findIdentity($session->user_id)
            : null;
    }

    /**
     * Returns an ID that can uniquely identify a user identity.
     * @return string|int an ID that uniquely identifies a user identity.
     */
    public function getId()
    {
        return $this->user_id;
    }

    /**
     * Returns a key that can be used to check the validity of a given identity ID.
     *
     * The key should be unique for each individual user, and should be persistent
     * so that it can be used to check the validity of the user identity.
     *
     * The space of such keys should be big enough to defeat potential identity attacks.
     *
     * This is required if [[User::enableAutoLogin]] is enabled.
     * @return string a key that is used to check the validity of a given identity ID.
     * @see validateAuthKey()
     */
    public function getAuthKey()
    {
        // TODO: Implement getAuthKey() method.
    }

	/**
	 * Validates the given auth key.
	 *
	 * This is required if [[User::enableAutoLogin]] is enabled.
	 * @param string $authKey the given auth key
	 * @return void whether the given auth key is valid.
	 * @see getAuthKey()
	 */
    public function validateAuthKey($authKey)
    {
        // TODO: Implement validateAuthKey() method.
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

	/**
	 * Generates password hash from password and sets it to the model
	 *
	 * @param string $password
	 * @throws \yii\base\Exception
	 */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Get available countries
     */
    public static function getCountriesMapping()
    {
        return array_map(function ($a) {
            return Yii::t('backend', $a);
        }, self::$countries);
    }

    public static function getCountry($data)
    {
        return Yii::t('backend', self::$countries[$data]);
    }

    public function getCountryName()
    {
        return Yii::t('backend', self::$countries[$this->country]);
    }

    public function getRoleName()
    {
        return Yii::t('backend', self::$groups[$this->group]);
    }

    public function getStatusName()
    {
        return Yii::t('backend', self::$statuses[$this->status]);
    }

    public function getTypeName()
    {
        return Yii::t('backend', self::$types[$this->type]);
    }

    public static function getStatusMapping()
    {
        return array_map(function ($a) {
            return Yii::t('backend', $a);
        }, self::$statuses);
    }

    public static function getRoleMapping()
    {
        return array_map(function ($a) {
            return Yii::t('backend', $a);
        }, self::$groups);
    }

    public static function getTypeMapping()
    {
        return array_map(function ($a) {
            return Yii::t('backend', $a);
        }, self::$types);
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int)substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }

    public function loadValues($values, $modelValues, $modelId)
    {
        $this->$values = [];
        foreach ($this->$modelValues as $value)
            $this->$values[] = [$value->$modelId, $value->manager_id];
    }

    public function saveValues($entity, $link, $values, $modelValues, $entity_id)
    {
        $existing = [];
        $new = [];

        if (empty($this->$values))
            $this->$values = [];

        foreach ($this->$modelValues as $productEntity)
            $existing[$productEntity->$entity_id] = $productEntity;

        $allCategories = [];
        foreach ($entity::find()->all() as $ent)
            $allCategories[$ent->$entity_id] = $ent;

        if (is_array($this->$values)) {
            foreach ($this->$values as $entId) {
                if (empty($entId['cid']))
                    continue;

                $new[$entId['cid']] = $entId['uid'];

                if (!isset($allCategories[$entId['cid']]))
                    continue;

                if (isset($existing[$entId['cid']]))
                    continue;

                $productEntity = new $link;
                $productEntity->$entity_id = $entId['cid'];
                $productEntity->user_id = $this->user_id;
                $productEntity->manager_id = $entId['uid'];
                $productEntity->save();

                $existing[$entId['cid']] = $productEntity;
            }
        }

        foreach ($existing as $entId => $productEntity) {
            if (!array_key_exists($entId, $new))
                $productEntity->delete();
            else {
                if (isset($new[$productEntity->category_id]) && ($new[$productEntity->category_id] != $productEntity->manager_id))
                {
                    $productEntity->manager_id = $new[$productEntity->category_id];
                    $productEntity->save();
                }
            }
        }
    }

    public function addCategory($entity_id)
    {
        foreach ($this->userCategories as $catEntity)
            if ($catEntity->category_id == $entity_id)
                return;

        $productEntity = new UserCategory;
        $productEntity->category_id = $entity_id;
        $productEntity->user_id = $this->user_id;
        $productEntity->save();
    }

    public function sendRecoveryEmail()
    {
        foreach ($this->userCategories as $catEntity)
            if ($catEntity->category_id == $entity_id)
                return;

        $productEntity = new UserCategory;
        $productEntity->category_id = $entity_id;
        $productEntity->user_id = $this->user_id;
        $productEntity->save();
    }


    public function isActive()
    {
        return $this->status === User::STATUS_ACTIVE;
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Category::class, ['category_id' => 'category_id'])
            ->via('userCategories');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSessions()
    {
        return $this->hasMany(Session::class, ['user_id' => 'user_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserCategories()
    {
        return $this->hasMany(UserCategory::class, ['user_id' => 'user_id']);
    }

    /**
     * @return UserQuery
     */
    public static function find()
    {
        return new UserQuery(get_called_class());
    }

    public function showRoleUser() {
        return  self::ROLE_USER;
    }
    public function showRoleManager() {
        return  self::ROLE_MANAGER;
    }
    public function showRoleAdmin() {
        return  self::ROLE_ADMIN;
    }
}

/**
 * Class UserQuery
 * @package common\models
 */
class UserQuery extends ActiveQuery
{
    /**
     * @return $this
     */
    public function active()
    {
        /** @var ActiveRecord $modelClass */
        $modelClass = $this->modelClass;
        return $this->andWhere(['>=', $modelClass::tableName() . '.[[status]]', User::STATUS_ACTIVE]);
    }

    /**
     * @return $this
     */
    public function userRole()
    {
        /** @var ActiveRecord $modelClass */
        $modelClass = $this->modelClass;
        return $this->andWhere([$modelClass::tableName() . '.[[group]]' => User::ROLE_USER]);
    }

    /**
     * @return $this
     */
    public function managerRole()
    {
        /** @var ActiveRecord $modelClass */
        $modelClass = $this->modelClass;
        return $this->andWhere([$modelClass::tableName() . '.[[group]]' => User::ROLE_MANAGER]);
    }

    /**
     * @return $this
     */
    public function adminRole()
    {
        /** @var ActiveRecord $modelClass */
        $modelClass = $this->modelClass;
        return $this->andWhere([$modelClass::tableName() . '.[[group]]' => User::ROLE_ADMIN]);
    }
    
}