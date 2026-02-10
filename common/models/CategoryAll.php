<?php

namespace common\models;

use common\components\TreeTraitCategory;
//use common\components\TreeTraitCategoryIndex;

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
use yii\caching\DbDependency;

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
class CategoryAll extends \yii\db\ActiveRecord
{
	//use SoftDeleteTrait;
	use TreeTraitCategory;
	//use TreeTraitCategoryIndex;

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
			['on_main', 'default', 'value' => 0],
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
			'deleted_at'          => 'Статус(Вкл,Выкл)',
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
			->where(['language' => 'ru']);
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

	public function getChildren()
    {
        return $this->hasMany(Category::class, ['parent_id' => 'category_id']);
    }
	

	public function statusdeletecategory($n){
		if($n == null or $n == 0){
			return 'Вкл';
		}else{
			return 'Выкл';
		}
	}
	public function recursiveForeach($parentId = null)
	{
	 	 $categories = $this->find()->where(['parent_id' => $parentId])->orderBy('order')->all();
	 //	 var_dump($categories);die;
/* 	$dependency = new DbDependency(['sql' => 'SELECT MAX(updated_at) FROM category']);
	$categories = $this->getDb()
		->cache(function ($db) use ($parentId) {
			return $this->find()
				->where(['parent_id' => $parentId])
				->orderBy('name')
				->all();
    }, 3600, $dependency); */
	
        $categoriesTree = [];
        
        foreach ($categories as $category) {
			//var_dump($categories);die;
            $children = $this->recursiveForeach($category->category_id);
            $categoriesTree[] = [
                'category_id' => $category->category_id,
                'name' => $category->name,
                'level' => $category->level,
                'children' => $children,
                'deleted_at' => $category->deleted_at,
				'order' => $category->order
            ];
        }
        
        return $categoriesTree;
	}

    /*function renderCategoriesTree($categoriesTree)
		{
			if (empty($categoriesTree)) {
				return;
			}

			echo '<ul class="accordion">';
			foreach ($categoriesTree as $category) {
				echo '<li>';
				echo $category['name'];
				
				// Рекурсивный вызов для вывода подкатегорий
				$this->renderCategoriesTree($category['children']);
				
				echo ' <a href="/sphere-edit/update?id=1713" title="Редактировать" aria-label="Редактировать" data-pjax="0"><span class="glyphicon glyphicon-pencil"></span></a></li>';
			}
			echo '</ul>';
		}
	*/

	
	public function renderCategoriesTree($categoriesTree)
	{
		if (empty($categoriesTree)) {
		return;
		}

		echo '<ul class="accordion">';
		 
		foreach ($categoriesTree as $category) {
		$hasChildren = !empty($category['children']);
		echo '<li class="'.($hasChildren ? 'has-children' : '').'">';
		echo '<div class="category-name">'.$category['order'].'  '.$category['name'];
		echo ' <a href="/category-edit/update?id='.$category['category_id'].'" title="Редактировать" aria-label="Редактировать" data-pjax="0"><span class="glyphicon glyphicon-pencil"></span></a>';
		echo '  ('.$this->statusdeletecategory($category['deleted_at']).')  <a href="/category-edit/delete?id='.$category['category_id'].'" title="Удалить" aria-label="Удалить" data-pjax="0" data-confirm="Вы уверены, что хотите удалить этот элемент?" data-method="post"><svg aria-hidden="true" style="display:inline-block;font-size:inherit;height:1em;overflow:visible;vertical-align:-.125em;width:.875em" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M32 464a48 48 0 0048 48h288a48 48 0 0048-48V128H32zm272-256a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zm-96 0a16 16 0 0132 0v224a16 16 0 01-32 0zM432 32H312l-9-19a24 24 0 00-22-13H167a24 24 0 00-22 13l-9 19H16A16 16 0 000 48v32a16 16 0 0016 16h416a16 16 0 0016-16V48a16 16 0 00-16-16z"></path></svg></a>';
		
		if ($hasChildren) {
			echo '<span class="toggle"> + </span>';
		}

		echo '</div>';
		
		// Рекурсивный вызов для вывода подкатегорий
		if ($hasChildren) {
			echo '<div class="children">';
			$this->renderCategoriesTree($category['children']);
			echo '</div>';
		}
		
		echo '</li>';
		}
		echo '</ul>';
	}

	
	

	/**
	 * @return CategoryQuery
	 */
  	public static function find()
	{
		return new CategoryQuery2(get_called_class());
	}  
}

/**
 * Class CategoryQuery
 * @package common\models
 */
class CategoryQuery2 extends ActiveQuery
{
	use MultilingualTrait;
	//use SoftDeleteQueryTrait;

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