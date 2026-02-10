<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "sphere_lang".
 *
 * @property int $id
 * @property int $owner_id
 * @property string $language
 * @property string $name
 * @property string $description
 *
 * @property Sphere $owner
 */
class SphereLang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{sphere_lang}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['owner_id'], 'required'],
            [['owner_id'], 'integer'],
            [['language'], 'string', 'max' => 6],
            [['name'], 'string', 'max' => 255],
            [['description'], 'string'],
            [['owner_id'], 'exist', 'skipOnError' => true, 'targetClass' => Sphere::class, 'targetAttribute' => ['owner_id' => 'sphere_id']],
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
            'name' => Yii::t('main', 'Name'),
            'description' => Yii::t('main', 'Description'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        return $this->hasOne(Sphere::class, ['sphere_id' => 'owner_id']);
    }
}
