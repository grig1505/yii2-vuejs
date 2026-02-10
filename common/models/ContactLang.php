<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "contact_lang".
 *
 * @property int $id
 * @property int $owner_id
 * @property string $language
 * @property string $title
 * @property string $city
 * @property string $address
 * @property double $latitude
 * @property double $longitude
 * @property string $phone
 * @property string $additional_number
 * @property string $fax
 * @property string $email
 * @property int $active
 *
 * @property Contact $owner
 */
class ContactLang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%contact_lang}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['owner_id'], 'required'],
            [['owner_id', 'active'], 'integer'],
//            [['latitude', 'longitude'], 'number'],
            [['language'], 'string', 'max' => 6],
            [['title', 'address', 'email'], 'string', 'max' => 255],
            [['city'], 'string', 'max' => 300],
            [['phone', 'fax'], 'string', 'max' => 30],
            [['phone', 'fax'], 'filter', 'filter' => 'trim'],
            [['additional_number'], 'string', 'max' => 7],
            [['owner_id'], 'exist', 'skipOnError' => true, 'targetClass' => Contact::class, 'targetAttribute' => ['owner_id' => 'contact_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('main', 'ID'),
            'owner_id' => Yii::t('main', 'Owner ID'),
            'language' => Yii::t('main', 'Language'),
            'title' => Yii::t('main', 'Title'),
            'city' => Yii::t('main', 'City'),
            'address' => Yii::t('main', 'Address'),
            'latitude' => Yii::t('main', 'Latitude'),
            'longitude' => Yii::t('main', 'Longitude'),
            'phone' => Yii::t('main', 'Phone'),
            'additional_number' => Yii::t('main', 'Additional Number'),
            'fax' => Yii::t('main', 'Fax'),
            'email' => Yii::t('main', 'Email'),
            'active' => Yii::t('main', 'Active'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        return $this->hasOne(Contact::class, ['contact_id' => 'owner_id']);
    }
}
