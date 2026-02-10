<?php

namespace common\components;

use common\models\Sphere;
use common\models\SphereLang;

trait TreeTraitSphere
{
	public static function getWidgetTree($selected = [])
	{
		$data = self::find()->orderBy('parent_id, sphere_id')->asArray()->all();
		return self::buildTree($data, $selected);
	}

	private static function buildTree(&$data, $selected = [], $parent_id = null, $disabled = false)
	{
		$tree = [];
		$list = self::findByParentId($data, $parent_id);
		foreach ($list as $item) {
			$result = [
				'id'       => $item['sphere_id'],
				'label'    => SphereLang::find()->where(['language'=>'ru','owner_id'=> $item['sphere_id']])->one()['name'],//$item['name']
				'parent'   => $parent_id,
				'selected' => in_array($item['sphere_id'], $selected),
				'disabled' => $disabled
			];
			$childItems = self::buildTree($data, $selected, $item['sphere_id'], $result['selected']);
			if (count($childItems)) {
				$result['items'] = $childItems;
			}
			$tree[] = $result;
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