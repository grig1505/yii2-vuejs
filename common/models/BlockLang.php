<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "block_lang".
 *
 * @property int $id
 * @property int $owner_id
 * @property string $language
 * @property string $title
 * @property string $subtitle
 * @property string $sectitle
 * @property string $href
 * @property string $hrefpdf
 *
 * @property Block $owner
 */
class BlockLang extends \yii\db\ActiveRecord
{
 
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%block_lang}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['owner_id'], 'required'],
            [['owner_id'], 'integer', 'min' => 1],
            [['subtitle', 'sectitle'], 'string'],
            [['language'], 'string', 'max' => 6],
            [['hrefpdf'], 'safe'],
            [['title', 'href'], 'string', 'max' => 255],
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
            'subtitle' => Yii::t('main', 'Subtitle'),
            'sectitle' => Yii::t('main', 'Sectitle'),
            'href' => Yii::t('main', 'Href'),
            'hrefpdf' => Yii::t('main', 'direction2'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        return $this->hasOne(Block::class, ['block_id' => 'owner_id']);
    }
}
