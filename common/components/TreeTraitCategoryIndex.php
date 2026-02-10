<?php

namespace common\components;

trait TreeTraitCategoryIndex
{	 
		private $categories = [];
		private $tree = [];
	
	 
/* 		public static function getWidgetTreeIndex()
		{	
	 
			$result = self::find()->orderBy('parent_id, category_id')->asArray()->all();
			while ($row = $result->fetch_assoc()) {
				$this->categories[$row['category_id']] = $row;
				$this->categories[$row['category_id']]['subcategories'] = [];
			}
	
			$this->buildTree();
		} */
	
		// Строим дерево
		private function buildTree() {
			foreach ($this->categories as $id => &$category) {
				if ($category['parent_id'] == 0) {
					$this->tree[$id] = &$category;
				} else {
					$this->categories[$category['parent_id']]['subcategories'][$id] = &$category;
				}
			}
		}
	
		// Выводим дерево в HTML
		public function renderTree() {
			echo '<ul>';
			$this->renderSubtree($this->tree);
			echo '</ul>';
		}
	
		private function renderSubtree($tree) {
			foreach ($tree as $category) {
				echo '<li>';
				echo htmlspecialchars($category['name']);
				if (count($category['subcategories']) > 0) {
					echo '<ul>';
					$this->renderSubtree($category['subcategories']);
					echo '</ul>';
				}
				echo '</li>';
			}
		}
	 	
}