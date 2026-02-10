<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "publication_lang".
 *
 * @property int $id
 * @property int $owner_id
 * @property string $language
 * @property string $title
 * @property string $content
 * @property int $active
 *
 * @property Publication $owner
 */
class PublicationLang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%publication_lang}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['owner_id'], 'required'],
            [['owner_id'], 'integer', 'min' => 1],
            [['active'], 'integer'],
            [['content'], 'string'],
            [['language'], 'string', 'max' => 6],
            [['title'], 'string', 'max' => 255],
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
            'content' => Yii::t('main', 'Content'),
            'active' => Yii::t('main', 'Active'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        return $this->hasOne(Publication::className(), ['publication_id' => 'owner_id']);
    }
}
