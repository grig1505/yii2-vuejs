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
 * @property string $phone
 * @property string $company
 * @property string $description
 * @property string $email
 * @property int $status
 * @property int $category_id
 * @property int $created_at
 * @property string $office
 */
class RequestProduct extends \yii\db\ActiveRecord
{
    const STATUS_CREATED = 0;
    const STATUS_APPROVED = 10;
    const STATUS_DECLINED = 20;

    static $statuses = [
        Request::STATUS_CREATED => 'Request Created',
        Request::STATUS_APPROVED => 'Request Approved',
        Request::STATUS_DECLINED => 'Request Declined',
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'request_product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'status', 'category_id', 'product_id', 'departament_id', 'created_at'], 'integer'],
            [['description', 'email', 'office'], 'string'],
            [['name', 'company', 'city'], 'string', 'max' => 250],
            [['subject'], 'string', 'max' => 500],
            [['phone'], 'string', 'max' => 50],
            [['phone'], 'filter', 'filter' => 'trim'],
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
            'request_id' => Yii::t('main', '№'),
            'user_id' => Yii::t('main', 'User ID'),
            'name' => Yii::t('main', 'Name'),
            'phone' => Yii::t('main', 'Phone'),
            'company' => Yii::t('main', 'Company'),
            'description' => Yii::t('main', 'Description'),
            'status' => Yii::t('main', 'Status'),
            'category_id' => Yii::t('main', 'Category ID'),
            'city' => Yii::t('backend', 'City'),
            'created_at' => Yii::t('main', 'Created At'),
	        'email' => 'email',
            'office' => 'Ближайший офис',
        ];
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['category_id' => 'category_id']);
    }
    public function getCategoryru()
    {
        return $this->hasOne(CategoryLang::class, ['owner_id' => 'category_id'])->where(['language'=>'ru']);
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

    public function _CategoriesAndManagers($user)
    {
        return array_map(function ($a) {
            if ($a->manager_id) {
                $manager = User::findOne($a->manager_id);
            } else {
                $manager = User::find()
                    ->joinWith('userCategories')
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
                'phone' => $number
            ];
        }, $user->getUserCategories()->all());
    }
}
