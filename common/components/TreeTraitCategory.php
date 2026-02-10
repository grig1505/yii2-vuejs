<?php

namespace common\components;
use common\models\CategoryLang;

trait TreeTraitCategory
{
	public static function getWidgetTree($selected = [])
	{
		$data = self::find()->orderBy('parent_id, category_id')->asArray()->all();
	//	var_dump($data);die;
		return self::buildTree($data, $selected);
	}

	private static function buildTree(&$data, $selected = [], $parent_id = null, $disabled = false)
	{
		$tree = [];
		$list = self::findByParentId($data, $parent_id);
		foreach ($list as $item) {
			if( $item['deleted_at'] != 1 ) {
			$result = [
				'id'       => $item['category_id'],
				'label'    => CategoryLang::find()->where(['language'=>'ru','owner_id'=> $item['category_id']])->one()['name'],//$item['name']
				'parent'   => $parent_id,
				'selected' => in_array($item['category_id'], $selected),
				'disabled' => $disabled
			];
		  
			$childItems = self::buildTree($data, $selected, $item['category_id'], $result['selected']);
			if (count($childItems)) {
				$result['items'] = $childItems;
			}
			$tree[] = $result;
		   
		} 

		}

		return $tree;
	}

	private static function findByParentId(&$data, $parent_id)
	{
		$list = [];
		foreach ($data as $key => $item) {
			if ($item['parent_id'] === $parent_id) {
				$list[] = $item;
			}
		}
		return $list;
	}

	public static function renderTree($data, &$list = [], $level = 1) {
		foreach ($data as $item) {
			$list[$item['id']] = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $level) . $item['label'];
			if (isset($item['items'])) {
				self::renderTree($item['items'], $list, $level + 1);
			}
		}
		return $list;
	}
}