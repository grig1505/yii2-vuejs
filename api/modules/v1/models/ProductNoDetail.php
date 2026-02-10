<?php

namespace api\modules\v1\models;

use Yii;

class ProductNoDetail extends \common\models\Product
{
	public $parent = [];

	public function getTop($id)
	{
		$cats = CategoryFull::find()
			->andWhere(['=', 'category_id', $id])
			->all();
		foreach ($cats as $cat) {
			if ($cat->parent_id) {
				$this->getTop($cat->parent_id);
			} else {
				$this->parent = [
					"id"    => $cat->category_id,
					"title" => $cat->name,
				];
			}
		}
		return $this->parent;
	}

	/**
	 * @param $params
	 * @return $this|ActiveDataProvider
	 */

	public function getSphereTop($id)
	{
		$cats = SphereShort::find()
			->andWhere(['=', 'sphere_id', $id])
			->all();
		foreach ($cats as $cat) {
			if ($cat->parent_id) {
				$this->getTop($cat->parent_id);
			} else {
				$this->parent = [
					"id"    => $cat->sphere_id,
					"title" => $cat->name,
				];
			}
		}
		return $this->parent;
	}

	/**
	 * @inheritdoc
	 */
	public function fields()
	{
		return [
			'id'            => 'product_id',
			'title'         => 'name',
			'description',
			'meta_description',
			'image',
			'user_id',
			'formula',
			'casNumber'     => 'cas_number',
			'manufacturer'  => function (self $model) {
				return '';
			},
			'packing'       => function (self $model) {
				return []; //["title" => "Флекси", "count" => "22 Т"]];
			},
			'files'         => function () {
				$allowedFiles = [];

				foreach ($this->productFiles as $file) {
					if ($file->access_level === \common\models\ProductFiles::ACCESS_ALL) {
						$allowedFiles[] = $file;
					}
				}
					return $allowedFiles;
			},
			'coFormulation' => function (self $model) {
				return []; //["id" => "product_id", "title" => "Aquercer 503 DW 50555", "category" => "Whatever"]];
			},
			'manager' => function (self $model) {
				$mans = [];
				$ident = Yii::$app->user->identity;
				
				// Сохранение менеджеров в ассоциативном массиве для быстрого доступа
				if ($ident) {
					foreach ($ident->getManagers() as $manager) {
						// Добавляем менеджеров в массив только если departmentId совпадает с id
						$top = $this->getTop($manager["departmentId"]); 
						if ($top && $manager["id"]) {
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

				// Упрощение получения менеджеров по категориям
				foreach ($model->categories as $cat) {
					if (!empty($cat->category_id)) {
						$manager = User::find()
							->joinWith('userCategories')
							->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
							->andWhere([\common\models\UserCategory::tableName() . '.category_id' => $cat->category_id])
							->distinct()->one();

						if ($manager) {
							$number = $this->formatPhoneNumber($manager->phone);
							
							$mans[$manager->user_id] = [
								'id'       => $manager->user_id,
								'name'     => $manager->name,
								'city'     => $manager->city,
								'phone'    => $number,
								'phoneExt' => $manager->additional_number,
							];
						}
					}
				}
				
				// Если задан user_id, получаем пользователя
				if ($this->user_id != 0) {
					$user_manager = User::find()->select(['user_id','email','name','phone','additional_number','city'])
						->where(['user_id'=> $this->user_id])
						->andWhere(['group'=> 10])
						->one();

					if ($user_manager) {
						$mans[$user_manager['user_id']] = [
							'id'       => $user_manager['user_id'],
							'name'     => $user_manager['name'],
							'city'     => $user_manager['city'],
							'phone'    => $this->formatPhoneNumber($user_manager['phone']),
							'phoneExt' => $user_manager['additional_number'],
						];
					}
				}

				$resultMans = array_intersect_key($mans, array_flip(array_column($ident ? $ident->getManagers() : [], 'id')));
				return array_values(array_unique(array_merge($resultMans, [end($mans)]), SORT_REGULAR));
			},
			'categories'    => function (self $model) {
				$cats = [];
				foreach ($model->categories as $cat) {
					$top = $this->getTop($cat->category_id);
					if (!empty($top["id"]) && $top["id"] != $cat->category_id) {
						$cats[] = [
							"department" => !empty($top["id"]) ? (($top["id"] != $cat->category_id) ? $top : null) : null,
							"category"   => [
								"id"      => $cat->category_id,
								"title"   => $cat->name,
								"titleEn" => $cat->getCategoryLangs()
									->where(['language' => 'en'])
									->select('name')
									->scalar()
							],
						];
					}
				}
				return $cats;
			},
			'spheres'       => function (self $model) {
				$cats = [];
				foreach ($model->spheres as $cat) {
					$top = $this->getSphereTop($cat->sphere_id);
					if (!empty($top["id"]) && $top["id"] != $cat->sphere_id) {
						$cats[] = [
							"department" => !empty($top["id"]) ? (($top["id"] != $cat->sphere_id) ? $top : null) : null,
							"sphere"     => ["id" => $cat->sphere_id, "title" => $cat->name],
						];
					}
				}
				return $cats;
			},
			'departament'   => function (self $model) {
				foreach ($model->categories as $cat) {
					$top = $this->getTop($cat->category_id);
					return $top;
				}
			},
		];
	}

	private function formatPhoneNumber($phone) {
		if ($phone) {
			$pUtil = \libphonenumber\PhoneNumberUtil::getInstance();
			$pObject = $pUtil->parse($phone, 'RU');
			$number = explode(" ", str_replace("-", " ", $pUtil->format($pObject, 1)));
			$number[1] = "(" . $number[1] . ")";
			return implode(" ", $number);
		}
	
		return null;
	}

    public function getProductFiles()
    {
        return $this->hasMany(ProductFiles::class, ['product_id' => 'product_id']);
    }
}
