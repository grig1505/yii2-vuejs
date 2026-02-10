<?php

namespace common\models;

use common\components\TreeTraitCategory;

use common\traits\SoftDeleteQueryTrait;
use common\traits\SoftDeleteTrait;

use common\components\multilingual\db\MultilingualQuery;
use common\components\multilingual\behaviors\MultilingualBehavior;
use common\components\multilingual\db\MultilingualLabelsTrait;
use common\components\multilingual\db\MultilingualTrait;

use Yii;
use yii\caching\TagDependency;
use yii\db\ActiveQuery;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "category".
 *
 * @property int            $category_id
 * @property string         $slug
 * @property int            $parent_id
 * @property string         $original_id
 * @property int            $level
 * @property string         $name
 * @property string         $description
 * @property int            $created_at
 * @property int            $deleted_at
 * @property int            $updated_at
 * @property int            $order
 * @property int            $on_main
 * @property string         $image
 * @property string         $on_main_icon
 * @property string         $on_main_url
 * @property CategoryLang   $currentLanguage
 * @property CategoryLang   $defaultLanguage
 *
 * @property UserCategory[] $userCategories
 * @property Category       $parent
 */
class Category extends \yii\db\ActiveRecord
{
	use SoftDeleteTrait;
	use TreeTraitCategory;

	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return '{{%category}}';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['parent_id', 'level', 'created_at', 'updated_at', 'deleted_at', 'order','on_main'], 'integer'],
			[['slug','on_main_icon','on_main_url'],'safe'],
			[['original_id'], 'string', 'max' => 300],
			[['name'], 'string', 'max' => 255],
			[['description', 'meta_description', 'image'], 'string'],
		];
	}

	/**
	 * @return array
	 */
	public function behaviors()
	{
		return [
			'timestamp'    => [
				'class' => TimestampBehavior::class,
			],
			'multilingual' => [
				'class'      => MultilingualBehavior::class,
				'attributes' => [
					'name', 'description', 'meta_description'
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
			'category_id'         => Yii::t('main', 'Category ID'),
			'parent_id'           => Yii::t('main', 'Parent ID'),
			'level'               => Yii::t('main', 'Level'),
			'original_id'         => Yii::t('main', 'Original ID'),
			'name'                => Yii::t('main', 'Name'),
			'name_ru'             => 'Название Ru',
			'name_en'             => 'Название En',
			'name_cn'             => 'Название Cn',
			'name_tr'             => 'Название Tr',
			'description'         => Yii::t('main', 'Description'),
			'description_ru'      => 'Описание Ru',
			'description_en'      => 'Описание En',
			'description_cn'      => 'Описание Cn',
			'description_tr'      => 'Описание Tr',
			'meta_description'    => Yii::t('main', 'Meta Description'),
			'meta_description_ru' => 'Мета-описание Ru',
			'meta_description_en' => 'Мета-описание En',
			'meta_description_cn' => 'Мета-описание Cn',
			'meta_description_tr' => 'Мета-описание Tr',
			'created_at'          => Yii::t('main', 'Created At'),
			'deleted_at'          => Yii::t('main', 'Deleted at'),
			'updated_at'          => Yii::t('main', 'Updated At'),
			'order'               => Yii::t('main', 'Order'),
            'image'               => 'Изображение',
            'on_main'               => 'Да/Нет',
            'on_main_icon'               => 'иконка',
            'on_main_url'               => 'внешний url',
		];
	}

	public function afterSave($insert, $changedAttributes)
	{
		parent::afterSave($insert, $changedAttributes);
		TagDependency::invalidate(Yii::$app->cache, 'departments_cache');
	}

	public function afterDelete()
	{
		parent::afterDelete();
		TagDependency::invalidate(Yii::$app->cache, 'departments_cache');
	}

	/**
	 * @return \yii\db\ActiveQuery
	 */
	public function getCategoryLangs()
	{
		return $this->hasMany(CategoryLang::class, ['owner_id' => 'category_id']);
	}

	public function getCurrentLanguage()
	{
		return $this->hasOne(CategoryLang::class, ['owner_id' => 'category_id'])
			->where(['language' => Yii::$app->language]);
	}

	public function getDefaultLanguage()
	{
		return $this->hasOne(CategoryLang::class, ['owner_id' => 'category_id'])
			->where(['language' => 'en']);
	}

	/**
	 * @return \yii\db\ActiveQuery
	 */
	public function getUserCategories()
	{
		return $this->hasMany(UserCategory::class, ['category_id' => 'category_id']);
	}

	public static function getFilterMappingTop()
	{
		$result = [];
		foreach (self::find()->parent()->all() as $entity)
			$result[$entity->category_id] = $entity->name;
		return $result;
	}

	public static function getFilterMappingTop2()
	{
		$result = [];
		foreach (self::find()->parent()->all() as $entity)
			$result[$entity->category_id] = $entity->name;
			print_r($result);
		return $result;
	}

	/**
	 * @return \yii\db\ActiveQuery
	 */
	public function getParent()
	{
		return $this->hasOne(Category::class, ['category_id' => 'parent_id']);
	}


	/**
	 * @return CategoryQuery
	 */
	public static function find()
	{
		return new CategoryQuery(get_called_class());
	}
}

/**
 * Class CategoryQuery
 * @package common\models
 */
class CategoryQuery extends ActiveQuery
{
	use MultilingualTrait;
	use SoftDeleteQueryTrait;

	/**
	 * @return $this
	 */
	public function parent()
	{
		return $this->andWhere([$this->modelClass::tableName() . '.[[parent_id]]' => null]);
	}

	/**
	 * @return $this
	 */
	public function notParent()
	{
		return $this->andWhere(['>', $this->modelClass::tableName() . '.[[parent_id]]', 0])
			->andWhere($this->modelClass::tableName() . '.parent_id IS NOT NULL');
	}

	/**
	 * @return $this
	 */
	public function not($id)
	{
		return $this->andWhere(['<>', $this->modelClass::tableName() . '.[[category_id]]', $id]);
	}
}