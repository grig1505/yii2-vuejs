<?php

namespace common\models;

use common\validators\EmailValidator;
use common\validators\NameValidator;
use common\validators\PhoneValidator;
use common\components\multilingual\db\MultilingualQuery;
use common\components\multilingual\behaviors\MultilingualBehavior;
use common\components\multilingual\db\MultilingualLabelsTrait;
use common\components\multilingual\db\MultilingualTrait;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\web\UploadedFile;

/**
 * This is the model class for table "contact".
 *
 * @property int $contact_id
 * @property string $title
 * @property string $city
 * @property string $address
 * @property double $latitude
 * @property double $longitude
 * @property string $phone
 * @property string $additional_number
 * @property string $direction
 * @property string $fax
 * @property string $email
 * @property int $active
 * @property int $created_at
 *
 * @property ContactLang[] $contactLangs
 */
class Contact extends \yii\db\ActiveRecord
{
    use MultilingualLabelsTrait;

    public $original_direction = null;

    public $delete_direction = null;

    public $direction_file;
    
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%contact}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['latitude', 'longitude'], 'number', 'skipOnEmpty' => false],
            [['active', 'created_at'], 'integer'],
            [['title', 'address', 'email'], 'string', 'max' => 255],
            [['city'], 'string', 'max' => 300],
            [['phone', 'fax'], 'string', 'max' => 30],
            [['phone', 'fax'], 'filter', 'filter' => 'trim'],
            [['additional_number'], 'string', 'max' => 7],
            [['delete_direction'], 'integer'],
            [['direction_file'], 'file', 'extensions' => 'pdf'],
            ['email', EmailValidator::class],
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
            'multilingual' => [
                'class' => MultilingualBehavior::class,
                'attributes' => [
                    'title', 'address', 'email', 'city', 'phone', 'additional_number', 'fax', 'active',
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'contact_id' => Yii::t('main', 'Contact ID'),
            'title' => Yii::t('main', 'Contact Title'),
            'city' => Yii::t('main', 'City'),
            'address' => Yii::t('main', 'Address'),
            'latitude' => Yii::t('main', 'Latitude'),
            'longitude' => Yii::t('main', 'Longitude'),
            'phone' => Yii::t('main', 'Phone'),
            'fax' => Yii::t('main', 'Fax'),
            'email' => Yii::t('main', 'Email'),
            'active' => Yii::t('main', 'Active'),
            'created_at' => Yii::t('main', 'Created At'),
            'additional_number' => Yii::t('main', 'Additional Number'),
            'direction_file' => Yii::t('main', 'Direction Scheme'),
            'delete_direction' => Yii::t('main', 'Delete'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getContactLangs()
    {
        return $this->hasMany(ContactLang::class, ['owner_id' => 'contact_id']);
    }

    /**
     * @return ContactQuery
     */
    public static function find()
    {
        return new ContactQuery(get_called_class());
    }

    /**
     * @param $insert
     * @param $changedAttributes
     */
    public function beforeSave($insert)
    {
        if ($direction_file = UploadedFile::getInstance($this, 'direction_file')) {
            $dir = Yii::getAlias('@file'.'/pdf/');
            if(!is_dir($dir)){  
                mkdir($dir, 0777, true);
             }
            $file_name = str_replace(" ", "_", $direction_file->baseName) . '.' . $direction_file->extension;
            $this->direction =  $dir .$file_name;
            $direction_file->saveAs($this->direction);
            $this->direction = $file_name;
        }

        $this->active = 0;
        return parent::beforeSave($insert);
    }




    public function afterFind()
    {
        $this->original_direction = $this->direction;
        return parent::afterFind();
    }
    
    protected function _loadImageFromPost($field)
    {
        $deleteKey = 'delete_' . $field;
        $originalKey = 'original_' . $field;
        if ($this->$deleteKey)
            $this->$field = null;
        $this->$field = UploadedFile::getInstance($this, $field);
        if ($this->$field === null && ! $this->$deleteKey)
            $this->$field = $this->$originalKey;
        
        return true;
    }
    
    public function loadImagesFromPost()
    {
        return $this->_loadImageFromPost('direction');
    }
    
    protected function _uploadImage($field, $required = false)
    {
        if ( ! $this->$field instanceof UploadedFile && empty($this->$field))
            return ! $required;
        
        if ( ! $this->$field instanceof UploadedFile)
            return true;
        
        $result = Yii::$app->imageManager->upload($this->$field);
        if ($result !== false)
            $this->$field = $result;
        
        return (bool) $result;
    }
    
    public function uploadImages()
    {
        $result = $this->_uploadImage('direction');
        return $result;
    }

    public function getImageUrl()
    {
        if (empty($this->direction))
            return null;
        
        return Yii::$app->imageManager->original($this->direction);
    }
}

/**
 * Class ContactQuery
 */
class ContactQuery extends ActiveQuery
{
    use MultilingualTrait;
}