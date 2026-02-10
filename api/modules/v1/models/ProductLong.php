<?php

namespace api\modules\v1\models;

class ProductLong extends \common\models\Product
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
	 * @inheritdoc
	 */
	public function fields()
	{
		return [
			'id'         => 'product_id',
			'title'      => 'name',
			'categories' => function (self $model) {
				$level = $ccat = 0;
				foreach ($model->productCategories as $cat) {
					if ($cat->category->level > $level) {
						$level = $cat->category->level;
						$ccat = $cat->category;
					}
				}
				if ($ccat) {
					return [
						"department" => $this->getTop($ccat->category_id),
						"category"   => [
							"id"      => $ccat->category_id,
							"title"   => $ccat->name,
							"titleEn" => $ccat->getCategoryLangs()
								->where(['language' => 'en'])
								->select('name')
								->scalar()
						],
					];
				}
				return [];
			},
		];
	}
}
