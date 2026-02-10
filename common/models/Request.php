<?php

namespace common\models;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "request".
 *
 * @property int $request_id
 * @property int $user_id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $city
 * @property int $country
 * @property string $company
 * @property string $position
 * @property int $type
 * @property string $description
 * @property int $status
 * @property int $email_confirmed
 * @property int $category_id
 * @property int $created_at
 */
class Request extends \yii\db\ActiveRecord
{

    const TYPE_NONE = 0;
    const TYPE_ORDER = 10;
    const TYPE_SAMPLE = 20;
    const TYPE_CONSULTATION = 30;
    const TYPE_REGISTRATION = 40;
    const TYPE_SITE_SUPPORT = 50;

    const STATUS_CREATED = 0;
    const STATUS_APPROVED = 10;
    const STATUS_DECLINED = 20;

    static $statuses = [
        Request::STATUS_CREATED => 'Request Created',
        Request::STATUS_APPROVED => 'Request Approved',
        Request::STATUS_DECLINED => 'Request Declined',
    ];

    static $types = [
        Request::TYPE_NONE => 'None',
        Request::TYPE_ORDER => 'Order',
        Request::TYPE_SAMPLE => 'Sample',
        Request::TYPE_CONSULTATION => 'Consultation',
        Request::TYPE_REGISTRATION => 'Registration',
        Request::TYPE_SITE_SUPPORT => 'Site Consultation',
    ];

    static $types_short = [
        Request::TYPE_ORDER => 'Request Order',
        Request::TYPE_SAMPLE => 'Request Sample',
        Request::TYPE_CONSULTATION => 'Consultation',
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%request}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'country', 'type', 'status', 'email_confirmed', 'category_id', 'created_at'], 'integer'],
            [['email'], 'required'],
            [['description'], 'string'],
            [['name', 'city', 'company'], 'string', 'max' => 300],
            [['email'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 30],
            [['phone'], 'filter', 'filter' => 'trim'],
            [['position'], 'string', 'max' => 100],
        ];
    }

    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'request_id' => Yii::t('main', 'Request ID'),
            'user_id' => Yii::t('main', 'User ID'),
            'name' => Yii::t('main', 'Name'),
            'email' => Yii::t('main', 'Email'),
            'phone' => Yii::t('main', 'Phone'),
            'city' => Yii::t('main', 'City'),
            'country' => Yii::t('main', 'Country'),
            'company' => Yii::t('main', 'Company'),
            'position' => Yii::t('main', 'Position'),
            'type' => Yii::t('main', 'Type'),
            'description' => Yii::t('main', 'Description'),
            'status' => Yii::t('main', 'Status'),
            'email_confirmed' => Yii::t('main', 'Email Confirmed'),
            'category_id' => Yii::t('main', 'Category ID'),
            'created_at' => Yii::t('main', 'Created At'),
        ];
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['category_id' => 'category_id']);
    }


    public function getTypeName()
    {
        return Yii::t('backend', self::$types[$this->type]);
    }

    public static function getTypeMapping()
    {
        return array_map(function ($a) {
            return Yii::t('backend', $a);
        }, self::$types);
    }

    public static function getTypeMappingShort()
    {
        return array_map(function ($a) {
            return Yii::t('backend', $a);
        }, self::$types_short);
    }

    public function getStatusName()
    {
        return Yii::t('backend', self::$statuses[$this->status]);
    }

    public static function getStatusMapping()
    {
        return array_map(function ($a) {
            return Yii::t('backend', $a);
        }, self::$statuses);
    }

    public function sendDeclined($user)
    {
        if (!empty($user->lang))
            Yii::$app->language = $user->lang;

        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'reject-html', 'text' => 'reject-text']
            )
            ->setFrom(Yii::$app->params['supportEmail'])
            ->setTo($this->email)
            ->setSubject(Yii::t('main', 'Your application has been rejected'))
            ->send();
    }

    public function sendRegistered($user)
    {
        if (!empty($user->lang))
            Yii::$app->language = $user->lang;

        $data = $this->_CategoriesAndManagers($user);

        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'registrationConfirm-html', 'text' => 'registrationConfirm-text'],
                ['departments' => array_map(function ($a) { return ' ▪ ' . $a["department"]; }, $data),
                'manager' => array_shift($data)]
            )
            ->setFrom(Yii::$app->params['supportEmail'])
            ->setTo($this->email)
            ->setSubject(Yii::t('main', 'Your registration request has been approved'))
            ->send();
    }

    public function _CategoriesAndManagers($user)
    {
        return array_map(function ($a) {
            if ($a->manager_id) {
                $manager = User::findOne($a->manager_id);
            } else {
                $manager = User::find()
                    ->joinWith('userCategories')
                    ->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
                    ->andWhere([UserCategory::tableName() . '.category_id' => $a->category->category_id])
                    ->distinct()->one();
                if (empty($manager)) {
                    $manager = new User();
                }
            }

            if ($manager->phone) {
                $pUtil = \libphonenumber\PhoneNumberUtil::getInstance();
                $pObject = $pUtil->parse($manager->phone, 'RU');
                $number = explode(" ", str_replace("-", " ", $pUtil->format($pObject, 1)));
                $number[1] = "(" . $number[1] . ")";
                $number = implode(" ", $number);
            } else {
                $number = null;
            }

            return [
                'department' => $a->category->name,
                'name' => $manager->name,
                'phone' => $number];
        }, $user->getUserCategories()->all());
    }
}
