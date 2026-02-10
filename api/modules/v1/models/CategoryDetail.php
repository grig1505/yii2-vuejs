<?php

namespace api\modules\v1\models;

use common\models\Category;
use common\models\CategoryLang;
use Yii;

class CategoryDetail extends \common\models\Category
{
	protected $parent;
	protected $changedCategory;

	/**
	 * @param $params
	 * @return $this|ActiveDataProvider
	 */

	public function getTopId($id)
	{
		$cats = CategoryFull::find()
			->andWhere(['=', 'category_id', $id])
			->all();
		foreach ($cats as $cat) {
			if ($cat->parent_id) {
				$this->getTopId($cat->parent_id);
			} else {
				$this->parent = $cat->category_id;
			}
		}
		return $this->parent;
	}

	public function getTree($id)
	{
		$arr = [];
		$cats = CategoryShort::find()
			->andWhere(['=', 'parent_id', $id])
			->orderBy('order')
			->all();

		foreach ($cats as $cat) {
			if (isset($cat->translation) AND isset($cat->translation->language) AND $cat->translation->language != 'ru' AND isset($cat->level) AND intval($cat->level) > 2) {
				continue;
			}

			if (Yii::$app->language !== 'ru') {
                $categoryParent = Category::findOne($cat->parent_id);
                $grandParent = Category::findOne($categoryParent->parent_id);
                if ($grandParent && $grandParent->parent_id) {
                    continue;
                }
            }

			$url = $cat->name;
			if (\Yii::$app->language != "en" AND \Yii::$app->language != "ru") {
				$res = CategoryLang::find()
					->select(['name'])
					->andWhere(['=', 'owner_id', $cat->category_id])
					->andWhere(['=', 'language', 'en'])
					->one();
				if (is_null($res)) {
					$res = Category::find()
						->andWhere(['=', 'category_id', $cat->category_id])
						->one();
					if ($res->name) {
						$url = $res->name;
					}
				} else if (isset($res->name) AND $res->name) {
					$url = $res->name;
				}
			}
			$urlRu = $cat->getCategoryLangs()
				->where(['language' => 'ru'])
				->select('name')
				->scalar();

			$urlEn = $cat->getCategoryLangs()
				->where(['language' => 'en'])
				->select('name')
				->scalar();

			if (empty($urlEn) || !self::isEnglish($urlEn)) {
				$model = $cat->getParent()->one();
				if ($model) {
					$urlEn = CategoryLang::find()
						->andWhere(['=', 'language', 'en'])
						->andWhere(['=', 'owner_id', $model->category_id])
						->select('name')
						->scalar();
				}
			}

			$fullCat = Category::find()->where(['category_id' =>$cat->category_id])->one();

			$arr[] = [
                "id"       => $cat->category_id,
                "title"    => $cat->name,
                "url"      => $url,
                "urlRu"    => $urlRu,
                "urlEn"    => $urlEn,
                "image"    => isset($fullCat->image) ? $fullCat->image : '',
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
			'id'             => 'category_id',
			'title'          => 'name',
			'description',
			'meta_description',
			'manager'        => function (self $model) {
				$mans = [];
				if (!empty($model["category_id"])) {
					$catId = $model["category_id"];
					$ident = Yii::$app->user->identity;
					if ($ident) {
						foreach ($ident->getManagers() as $manager) {
							if ($manager["departmentId"] == $catId && $manager["id"]) {
								$mans[$manager["id"]] = [
									'id'       => $manager["id"],
									'name'     => $manager["name"],
									'city'     => $manager["city"],
									'phone'    => $manager["phone"],
									'phoneExt' => $manager["phoneExt"],
								];
							}
						}
					}
					$manager = User::find()
						->joinWith('userCategories')
						->andWhere([User::tableName() . '.group' => User::ROLE_MANAGER])
						->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
						->andWhere([\common\models\UserCategory::tableName() . '.category_id' => $catId])
						->distinct()->one();
				}
				if (!empty($manager)) {
					if ($manager->phone) {
						$pUtil = \libphonenumber\PhoneNumberUtil::getInstance();
						$pObject = $pUtil->parse($manager->phone, 'RU');
						$number = explode(" ", str_replace("-", " ", $pUtil->format($pObject, 1)));
						$number[1] = "(" . $number[1] . ")";
						$number = implode(" ", $number);
					} else {
						$number = null;
					}
					$mans[$manager->user_id] = [
						'id'       => $manager->user_id,
						'name'     => $manager->name,
						'city'     => $manager->city,
						'phone'    => $number,
						'phoneExt' => $manager->additional_number,
					];
				}
				return array_values($mans);
			},
			'products'       => function (self $model) {
				return (\Yii::$app->language == "ru") ? ProductVeryShort::find()
					->joinWith(['productCategories'])
					->andWhere(['category_id' => $model->category_id])
					->orderBy('order')->all() : [];
			},
			'categories'     => function (self $model) {
				return $this->getTree($model->category_id);
			},
			'departament_id' => function (self $model) {
				$catId = $model->getTopId($model->category_id);
				return $catId;
			},
			'url'            => function (self $model) {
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
			"urlEn"          => function (self $model) {
				do {
					$name = $model->getCategoryLangs()
						->where(['language' => 'en'])
						->select('name')
						->scalar();

					if (!empty($name) && self::isEnglish($name)) {
						break;
					}
					$model = $model->getParent()->one();
					
					//$this->changedCategory = $model->category_id;
				} while ($model !== null);
				return $name;
			},
			"urlRu"          => function (self $model) {
				return $model->getCategoryLangs()
					->where(['language' => 'ru'])
					->select('name')
					->scalar();
			},
			"categoryId"     => function (self $model) {
				if ($this->changedCategory) {
					return $this->changedCategory;
				}

				if ($model === null) {
					return null;
				}

				return $model->category_id;
			},
		];
	}

	public static function isEnglish($input)
	{
		$input = preg_replace('/\W+/u', '', $input);
		return preg_match('/^[A-z0-9_-]+$/', $input);
	}
}
