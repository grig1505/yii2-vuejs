<?php namespace api\modules\v1\models;

use common\models\Category;
use common\models\CategoryLang;
use Yii;
use yii\caching\TagDependency;
use yii\helpers\ArrayHelper;

class Department extends \common\models\Category
{
	/**
	 * @return CategoryShort[]
	 */
	private static function loadTree()
	{
		static $list = null;

		if ($list === null) {

			$key = 'category_short_tree_' . Yii::$app->language;
			$list = Yii::$app->cache->getOrSet($key, function () {
				$list = CategoryShort::find()
					->with(['currentLanguage'])
					->indexBy('category_id')
					->orderBy('order')
					->all();

				foreach ($list as $category) {
					if (empty($category->parent_id)) {
						continue;
					}

					try {
                        $parent = isset($list[$category->parent_id]) ? $list[$category->parent_id] : null;
                        if ($parent === null) {
                            continue;
                        }
                        $children = (array)ArrayHelper::getValue($parent->relatedRecords, 'children');
                        $children[] = $category;
                        $parent->populateRelation('children', $children);
                    } catch (\Exception $e) {
					    continue;
                    }
				}
				return $list;
			}, 0, new TagDependency(['tags' => 'departments_cache']));//86400
		}

		return $list;
	}

	/**
	 * @param $id
	 * @return array
	 */
	public function getTree($id)
	{
		$arr = [];
		$tree = self::loadTree();

		if (Yii::$app->language !== 'ru') {
            $subParent = $tree[$id]->parent_id;
            if ($subParent && $tree[$subParent]->parent_id !== null) {
                return $arr;
            }
        }

		if (!isset($tree[$id])) {
			// Обработка случая, когда $id не существует в $tree, например:
			return $arr; // или throw new Exception('Category not found');
		}
	 	$cats = (array)ArrayHelper::getValue($tree[$id]->relatedRecords, 'children');

		foreach ($cats as $cat)
		{
			/** @var CategoryShort $cat */
			$url = $cat->currentLanguage ? $cat->currentLanguage->name : $cat->name;

			if (\Yii::$app->language != "en" AND \Yii::$app->language != "ru") {

				if ($cat->defaultLanguage) {
					$url = $cat->defaultLanguage->name;
				}
			}

			$arr[] = [
				"id"       => $cat->category_id,
				"title"    => $cat->name,
				"url"      => $url,
				"children" => $this->getTree($cat->category_id),
			];
		}
		return $arr;
	}

	/**
	 * @inheritdoc
	 */
	public function fields()
	{
		return [
			'id'         => 'category_id',
			'title'      => 'name',
			'url'        => function (self $model) {
				if (\Yii::$app->language == "en" OR \Yii::$app->language == "ru") {
					return $model->name;
				} else {
					$res = CategoryLang::find()
						->select(['name'])
						->andWhere(['=', 'owner_id', $model->category_id])
						->andWhere(['=', 'language', 'en'])
						->one();
					if (is_null($res)) {
						$res = Category::find()
							->andWhere(['=', 'category_id', $model->category_id])
							->one();
						if ($res->name) {
							return $res->name;
						}
					}
					if (isset($res->name) AND $res->name) {
						return $res->name;
					}
					return $model->name;
				}
			},
			'icon'=> 'on_main_icon',
			'underlink'=> 'on_main_url',
			'order' => 'order',
			'description',
			'categories' => function (self $model) {
		 	return $this->getTree($model->category_id); //ошибка протестить
			},
		];
	}
}