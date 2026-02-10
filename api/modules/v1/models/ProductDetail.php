<?php

namespace api\modules\v1\models;

use Yii;

class ProductDetail extends \common\models\Product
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
			'formula',
			'casNumber'     => 'cas_number',
			'manufacturer',
			'packing'       => function (self $model) {
				return []; //["title" => "Флекси", "count" => "22 Т"]];
			},
			'files'         => 'productFiles',
			'coFormulation' => function (self $model) {
				return []; //["id" => "product_id", "title" => "Aquercer 503 DW 50555", "category" => "Whatever"]];
			},
			'manager'       => function (self $model) {
				$mans = [];
				foreach ($model->categories as $cat) {
					$top = $this->getTop($cat->category_id);
					$ident = Yii::$app->user->identity;
                    $personalManagers = [];
					if ($ident) {
						foreach ($ident->getManagers() as $manager) {
							if ($manager["departmentId"] == $top["id"] && $manager["id"]) {
								$mans[$manager["id"]] = [
									'id'       => $manager["id"],
									'name'     => $manager["name"],
									'city'     => $manager["city"],
									'phone'    => $manager["phone"],
									'phoneExt' => $manager["phoneExt"],
								];
							}

                            $personalManagers[] = $manager['id'];
						}
					}
					if (!empty($cat->category_id)) {
						$manager = User::find()
							->joinWith('userCategories')
							->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
							->andWhere([\common\models\UserCategory::tableName() . '.category_id' => $cat->category_id])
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
				}
                $catManager = end($mans);
                $resultMans = [];
                if (!empty($personalManagers)) {
                    foreach ($personalManagers as $personalManager) {
                        if (isset($mans[$personalManager])) {
                            $resultMans[] = $mans[$personalManager];
                        }
                    }
                }

                $resultMans[] = $catManager;

                return array_unique($resultMans, SORT_REGULAR);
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

	public function getProductFiles()
	{
		return $this->hasMany(ProductFiles::class, ['product_id' => 'product_id']);
	}
}
