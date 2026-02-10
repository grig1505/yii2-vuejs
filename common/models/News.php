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
 * This is the model class for table "news".
 *
 * @property int $news_id
 * @property string $title
 * @property string $content
 * @property int $active
 * @property int $created_at
 *
 * @property NewsLang[] $newsLangs
 */
class News extends \yii\db\ActiveRecord
{
    use MultilingualLabelsTrait;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%news}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['content', 'meta'], 'string'],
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
            'multilingual' => [
                'class' => MultilingualBehavior::class,
                'attributes' => [
                    'title', 'content', 'active', 'meta',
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
            'news_id' => Yii::t('main', 'News ID'),
            'title' => Yii::t('main', 'Title'),
            'content' => Yii::t('main', 'Content'),
            'active' => Yii::t('main', 'Active'),
            'publication_date' => Yii::t('main', 'Publication date'),
            'created_at' => Yii::t('main', 'Created At'),
            'meta' => Yii::t('main', 'Metatag')
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNewsLangs()
    {
        return $this->hasMany(NewsLang::className(), ['owner_id' => 'news_id']);
    }

    /**
     * @return NewsQuery
     */
    public static function find()
    {
        return new NewsQuery(get_called_class());
    }

    /**
     * @param bool $insert
     * @return bool
     * @throws ServerErrorHttpException
     */
    public function beforeSave($insert)
    {
        if (empty($this->created_at)) {
            $this->created_at = time();
        }
        $this->active = 0;
        return parent::beforeSave($insert);
    }
}

/**
 * Class NewsQuery
 */
class NewsQuery extends ActiveQuery
{
    use MultilingualTrait;
}