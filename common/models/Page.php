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
 * This is the model class for table "page".
 *
 * @property int $page_id
 * @property string $title
 * @property string $content
 * @property int $active
 * @property int $created_at
 *
 * @property PageLang[] $pageLangs
 */
class Page extends \yii\db\ActiveRecord
{
    use MultilingualLabelsTrait;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%page}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['content'], 'string'],
            [['active', 'created_at'], 'integer'],
            [['title', 'slug'], 'string', 'max' => 255],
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
            'page_id' => Yii::t('main', 'Page ID'),
            'slug' => Yii::t('main', 'Slug'),
            'title' => Yii::t('main', 'Title'),
            'content' => Yii::t('main', 'Content'),
            'active' => Yii::t('main', 'Active'),
            'created_at' => Yii::t('main', 'Created At'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPageLangs()
    {
        return $this->hasMany(PageLang::className(), ['owner_id' => 'page_id']);
    }

    /**
     * @return PageQuery
     */
    public static function find()
    {
        return new PageQuery(get_called_class());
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
 * Class PageQuery
 */
class PageQuery extends ActiveQuery
{
    use MultilingualTrait;
}