<?php

namespace common\models;

use common\components\multilingual\db\MultilingualQuery;
use common\components\multilingual\behaviors\MultilingualBehavior;
use common\components\multilingual\db\MultilingualLabelsTrait;
use common\components\multilingual\db\MultilingualTrait;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;

/**
 * This is the model class for table "publication".
 *
 * @property int $publication_id
 * @property string $title
 * @property string $content
 * @property int $active
 * @property int $created_at
 *
 * @property PublicationLang[] $publicationLangs
 */
class Publication extends \yii\db\ActiveRecord
{
    use MultilingualLabelsTrait;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%publication}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['content'], 'string'],
            [['active', 'created_at'], 'integer'],
            [['title'], 'string', 'max' => 255],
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
                    'title', 'content', 'active',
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
            'publication_id' => Yii::t('main', 'Publication ID'),
            'title' => Yii::t('main', 'Title'),
            'content' => Yii::t('main', 'Content'),
            'active' => Yii::t('main', 'Active'),
            'created_at' => Yii::t('main', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublicationLangs()
    {
        return $this->hasMany(PublicationLang::className(), ['owner_id' => 'publication_id']);
    }

    /**
     * @return PublicationQuery
     */
    public static function find()
    {
        return new PublicationQuery(get_called_class());
    }

    /**
     * @param $insert
     * @param $changedAttributes
     */
    public function beforeSave($insert)
    {
        $this->active = 0;
        return parent::beforeSave($insert);
    }
}

/**
 * Class PublicationQuery
 */
class PublicationQuery extends ActiveQuery
{
    use MultilingualTrait;
}