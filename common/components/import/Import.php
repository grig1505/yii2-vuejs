<?php

namespace common\components\import;

use common\models\Category;
use common\models\Import as ImportStatus;
use common\models\Product;
use common\models\ProductCategory;
use common\models\ProductFiles;
use common\models\ProductLink;
use common\models\ProductSphere;
use common\models\Sphere;
use Yii;
use yii\caching\TagDependency;
use yii\base\ErrorException;

class Import
{
	protected $products = [];
	protected $spheres = [];
	protected $categories = [];
	protected $departments = [];
	protected $level = 0;
	protected $cats = [];
	protected $sphere_id;
	protected $category_id;
	protected $relation_id;

	/**
	 * Constructor.
	 *
	 */
	public function __construct()
	{
		if (!extension_loaded('json')) {
			throw new \Exception('JSON extension is not loaded.');
		}
	}

	public function getChildren($children)
	{
		foreach ($children as $cat) {
			$this->cats[$cat->id] = [
				"order"                => (isset($cat->order) AND !empty($cat->order)) ? $cat->order : 0,
				"title"                => $cat->title,
				"title_usa"            => $cat->title_usa,
				"title_chn"            => $cat->title_chn,
				"title_tr"             => $cat->title_tr,
				"description"          => $cat->description,
				"description_usa"      => $cat->description_usa,
				"description_chn"      => $cat->description_chn,
				"description_tr"       => $cat->description_tr,
				"meta_description"     => (isset($cat->meta_description) AND !empty($cat->meta_description)) ? $cat->meta_description : null,
				"meta_description_usa" => (isset($cat->meta_description_usa) AND !empty($cat->meta_description_usa)) ? $cat->meta_description_usa : null,
				"meta_description_chn" => (isset($cat->meta_description_chn) AND !empty($cat->meta_description_chn)) ? $cat->meta_description_chn : null,
				"meta_description_tr"  => (isset($cat->meta_description_tr) AND !empty($cat->meta_description_tr)) ? $cat->meta_description_tr : null,
				"departments"          => (isset($cat->departments) && $cat->departments != "null") ? array_map(function ($e) {
					return $e->department_id;
				}, $cat->departments) : '',
				"original_id"          => $cat->id,
				"parent_id"            => (isset($cat->parentid) && $cat->parentid != "null") ? $cat->parentid : '',
			];
			if (isset($cat->descendants)) {
				$this->getChildren(
					$cat->descendants
				);
			}
		}

		return $children;
	}

	protected function _transformCategories($list)
	{
		$this->cats = [];
		foreach ($list as $cat) {
			$this->cats[$cat->id] = [
				"order"                => (isset($cat->order) && $cat->order != "null") ? $cat->order : 0,
				"title"                => $cat->title,
				"title_usa"            => $cat->title_usa,
				"title_chn"            => $cat->title_chn,
				"title_tr"             => $cat->title_tr,
				"description"          => $cat->description,
				"description_usa"      => $cat->description_usa,
				"description_chn"      => $cat->description_chn,
				"description_tr"       => $cat->description_tr,
				"meta_description"     => (isset($cat->meta_description) AND !empty($cat->meta_description)) ? $cat->meta_description : null,
				"meta_description_usa" => (isset($cat->meta_description_usa) AND !empty($cat->meta_description_usa)) ? $cat->meta_description_usa : null,
				"meta_description_chn" => (isset($cat->meta_description_chn) AND !empty($cat->meta_description_chn)) ? $cat->meta_description_chn : null,
				"meta_description_tr"  => (isset($cat->meta_description_tr) AND !empty($cat->meta_description_tr)) ? $cat->meta_description_tr : null,
				"original_id"          => $cat->id,
				"departments"          => (isset($cat->departments) && $cat->departments != "null") ? array_map(function ($e) {
					return $e->department_id;
				}, $cat->departments) : '',
				"parent_id"            => (isset($cat->parentid) && $cat->parentid != "null") ? $cat->parentid : '',
			];
			if (isset($cat->descendants)) {
				$this->getChildren($cat->descendants);
			}
		}

		return $this->cats;
	}

	/**
	 * Will read CSV file into array
	 * @return $array csv filtered data
	 * @throws Exception
	 */
	protected function _readFile($filename)
	{
		if (!file_exists($filename)) {
			throw new \Exception(__CLASS__ . ' couldn\'t find JSON file.');
		}

		$json = json_decode(file_get_contents($filename));

		$lines = [];
		foreach ($json as $type => $entity) {
			foreach ($entity as $data) {
				$lines[$type][] = $data;
			}
		}

		$lines["categories"] = $this->_transformCategories($lines["categories"]);
		$lines["spheres"] = $this->_transformCategories($lines["spheres"]);

		return $lines;
	}

	protected function _getCollection($name, $entity)
	{
		if ($this->$name === null) {
			$this->$name = (new $entity())->find()->all();
		}
		return $this->$name;
	}

	protected function _saveValues($model, $entity, $link, $values, $modelValues, $entity_id, $primary_id, $primary = false)
	{
		$existing = [];

		foreach ($model->$modelValues as $itemEntity) {
			$existing[$itemEntity->$entity_id] = $itemEntity;
		}

		$allCategories = [];

		foreach ($this->_getCollection($entity_id, $entity) as $ent) {
			if ($primary) {
				$allCategories[$ent->$primary_id] = $ent;
			} else {
				$allCategories[$ent->$entity_id] = $ent;
			}

		}

		if (is_array($values)) {
			foreach ($values as $entId) {
				if (!isset($allCategories[$entId])) {
					continue;
				}

				if (isset($existing[$entId])) {
					continue;
				}

				$itemEntity = new $link;
				$itemEntity->$entity_id = $entId;
				$itemEntity->$primary_id = $model->$primary_id;
				$itemEntity->save();

				$existing[$entId] = $itemEntity;
			}
		} else {
			$values = [];
		}

		foreach ($existing as $entId => $itemEntity) {
			if (!in_array($entId, $values)) {
				$itemEntity->delete();
			}

		}
	}

	protected function _saveFiles($product, $files)
	{
		foreach ($product->productFiles as $itemEntity) {
			$itemEntity->delete();
		}

		if (is_array($files)) {
			foreach ($files as $file) {
				$filename = $this->_file($file['src']);
				if ($filename) {
					$itemEntity = new ProductFiles();
					$itemEntity->product_id = $product->product_id;
					$itemEntity->name = $file['title'];
					$itemEntity->path = $filename;
					$itemEntity->access_level = isset($file['access_level']) && is_int($file['access_level']) ? $file['access_level'] : 1;
					$itemEntity->save();
				}
			}
		}
	}

	protected function _file($file)
	{
		if (!empty($file)) {
			$filename = str_replace('\\', DIRECTORY_SEPARATOR, $file);
			$file = Yii::getAlias('@frontend') . DIRECTORY_SEPARATOR . Yii::$app->params['import.subDir'] . $filename;
			if (file_exists($file)) {
				return $filename;
			}
		}
		return '';
	}

	public function getData($filename)
	{
		$lines = $this->_readFile(Yii::getAlias('@api') . "/import/" . $filename);

		foreach ($lines["categories"] as $key => $line) {
			$this->categories[$key] = $line;
		}

		foreach ($lines["spheres"] as $key => $line) {
			if (!empty($line["departments"])) {
				foreach ($line["departments"] as $id) {
					if (isset($this->categories[$id])) {
						$this->departments[$id] = $this->categories[$id];
					}
				}
			}
			$this->spheres[$key] = $line;
		}

		foreach ($lines["products"] as $line) {
			$package = json_encode($line->packages);
			$product = [
				'order'            => !empty($line->order) ? $line->order : 0,
				'original_id'      => !empty($line->id) ? $line->id : '',
				'name'             => !empty($line->title) ? $line->title : '',
				'description'      => !empty($line->description) ? $line->description : '',
				'meta_description' => !empty($line->meta_description) ? $line->meta_description : '',
                'image'            => $this->_file($line->thumbnail),
				'formula'          => !empty($line->formula) ? $line->formula : '',
				'cas_number'       => !empty($line->casNumber) ? $line->casNumber : '',
				'manufacturer'     => !empty($line->manufacturer) ? $line->manufacturer : '',
				'package_json'     => $package,
			];
			$data = [];
			foreach ($line->category as $value) {
				$data[] = [
					"id" => $value,
				];
			}
			$product["categories"] = $data;
			$data = [];
			foreach ($line->spheres as $value) {
				$data[] = [
					"id" => $value,
				];
			}
			$product["spheres"] = $data;
			$data = [];
            foreach ($line->files as $value) {
                $data[] = [
                    "title"        => $value->title,
                    "src"          => $value->src,
                    "access_level" => $value->access_level,
                ];
			}
			$product["files"] = $data;
			$data = [];
			foreach ($line->linkeditems as $value) {
				$data[] = [
					"id" => $value,
				];
			}
			$product["related"] = $data;
			$this->products[$line->id] = $product;
		}
	}

    public function fillCategories()
    {
        $ids = [];
        $list = [];
        foreach ($this->categories as $line) {
            $category = Category::find()
                ->multilingual()
                ->where([
                    'original_id' => $line["original_id"],
                ])
                ->one();
            if (!isset($category)) {
                ($category = new Category([
                    'name' => $line["title"],
                    'name_ru' => $line["title"],
                    'name_en' => !empty($line["title_usa"]) ? $line["title_usa"] : $line["title"],
                    'name_cn' => !empty($line["title_chn"]) ? $line["title_chn"] : $line["title"],
                    'name_tr' => !empty($line["title_tr"]) ? $line["title_tr"] : $line["title"],
                    'description' => $line["description"],
                    'description_ru' => $line["description"],
                    'description_en' => !empty($line["description_usa"]) ? $line["description_usa"] : $line["description"],
                    'description_cn' => !empty($line["description_chn"]) ? $line["description_chn"] : $line["description"],
                    'description_tr' => !empty($line["description_tr"]) ? $line["description_tr"] : $line["description"],
                    'meta_description' => $line["meta_description"],
                    'meta_description_ru' => $line["meta_description"],
                    'meta_description_en' => (isset($line["meta_description_usa"]) AND !empty($line["meta_description_usa"])) ? $line["meta_description_usa"] : null,
                    'meta_description_cn' => (isset($line["meta_description_chn"]) AND !empty($line["meta_description_chn"])) ? $line["meta_description_chn"] : null,
                    'meta_description_tr' => (isset($line["meta_description_tr"]) AND !empty($line["meta_description_tr"])) ? $line["meta_description_tr"] : null,
                    'original_id' => $line["original_id"],
	                'order' => !empty($line["order"]) ? $line["order"] : 0,
                ]))->save(false);
            } else {
                $category->name = $line["title"];
                $category->name_ru = $line["title"];
                $category->name_en = !empty($line["title_usa"]) ? $line["title_usa"] : $line["title"];
                $category->name_cn = !empty($line["title_chn"]) ? $line["title_chn"] : $line["title"];
                $category->name_tr = !empty($line["title_tr"]) ? $line["title_tr"] : $line["title"];
                $category->description = $line["description"];
                $category->description_ru = $line["description"];
                $category->description_en = !empty($line["description_usa"]) ? $line["description_usa"] : $line["description"];
                $category->description_cn = !empty($line["description_chn"]) ? $line["description_chn"] : $line["description"];
                $category->description_tr = !empty($line["description_tr"]) ? $line["description_tr"] : $line["description"];
                $category->meta_description = $line["meta_description"];
                $category->meta_description_ru = $line["meta_description"];
                $category->meta_description_en = (isset($line["meta_description_usa"]) AND !empty($line["meta_description_usa"])) ? $line["meta_description_usa"] : null;
                $category->meta_description_cn = (isset($line["meta_description_chn"]) AND !empty($line["meta_description_chn"])) ? $line["meta_description_chn"] : null;
                $category->meta_description_tr = (isset($line["meta_description_tr"]) AND !empty($line["meta_description_tr"])) ? $line["meta_description_tr"] : null;
                $category->parent_id = null;
                $category->deleted_at = null;
                $category->order = !empty($line["order"]) ? $line["order"] : 0;
                $category->save(false);
            }
            $this->categories[$line["original_id"]] = $category->category_id;
            $ids[] = $category->category_id;
            $list[$category->category_id] = ["original_id" => $line["original_id"], "parent_id" => $line["parent_id"]];
        }
        foreach ($list as $key => $data) {
            if (!empty($data["parent_id"])) {
                $parent = Category::findOne([
                    'original_id' => $data["parent_id"],
                ]);
                $original = Category::findOne($key);
                $original->parent_id = $parent->category_id;
                $original->save(false);
            }
        }
        foreach ($list as $key => $data) {
            if (!empty($data["original_id"])) {
                $cat = Category::findOne([
                    'original_id' => $data["original_id"],
                ]);
                if ($cat) {
                    $cat->level = $this->getTopCat($cat->category_id);
                    $cat->save(false);
                }
            }
        };
        foreach (Category::find()->each() as $category) {
            if (!in_array($category->category_id, $ids)) {
                $category->delete();
            }
        }
    }

	public function getTopCat($id)
	{
		$this->level = 0;
		return $this->_getCatLevels($id);
	}

	protected function _getCatLevels($id)
	{
		$cats = Category::find()
			->andWhere(['=', 'category_id', $id])
			->all();
		foreach ($cats as $cat) {
			if ($cat->parent_id) {
				$this->level++;
				$this->_getCatLevels($cat->parent_id);
			}
		}
		return $this->level;
	}

	public function getTopSphere($id)
	{
		$this->level = 0;
		return $this->_getSphereLevels($id);
	}

	protected function _getSphereLevels($id)
	{
		$cats = Sphere::find()
			->andWhere(['=', 'sphere_id', $id])
			->all();
		foreach ($cats as $cat) {
			if ($cat->parent_id) {
				$this->level++;
				$this->_getSphereLevels($cat->parent_id);
			}
		}
		return $this->level;
	}

	public function fillSpheres()
	{
		$ids = [];
		$list = [];

		foreach ($this->departments as $department) {
			$cat = Category::find()
				->where(['=', 'original_id', $department["original_id"]])
				->one();
			if (isset($cat)) {
				$sphere = Sphere::find()
					->multilingual()
					->where([
						'sphere_id' => $cat->category_id,
					])
					->one();
				if (!isset($sphere)) {
					($sphere = new Sphere([
						'sphere_id'      => $cat->category_id,
						'name'           => $cat->name,
						'name_ru'        => $cat->name_ru,
						'name_en'        => $cat->name_en,
						'name_cn'        => $cat->name_cn,
						'name_tr'        => $cat->name_tr,
						'description'    => $cat->description,
						'description_ru' => $cat->description_ru,
						'description_en' => $cat->description_en,
						'description_cn' => $cat->description_cn,
						'description_tr' => $cat->description_tr,
						'level'          => 0,
						'original_id'    => $cat->original_id,
					]))->save(false);
				} else {
					$sphere->name = $cat->name;
					$sphere->name_ru = $cat->name_ru;
					$sphere->name_en = $cat->name_en;
					$sphere->name_cn = $cat->name_cn;
					$sphere->name_tr = $cat->name_tr;
					$sphere->description = $cat->description;
					$sphere->description_ru = $cat->description_ru;
					$sphere->description_en = $cat->description_en;
					$sphere->description_cn = $cat->description_cn;
					$sphere->description_tr = $cat->description_tr;
					$sphere->parent_id = null;
					$sphere->deleted_at = null;
					$sphere->level = 0;
					$sphere->original_id = $cat->original_id;
					$sphere->save();
				}
				$ids[] = $sphere->sphere_id;
			}
		}

		foreach ($this->spheres as $line) {
			$sphere = Sphere::find()
				->multilingual()
				->where([
					'original_id' => $line["original_id"],
				])
				->one();
			if (!isset($sphere)) {
				($sphere = new Sphere([
					'name'           => $line["title"],
					'name_ru'        => $line["title"],
					'name_en'        => !empty($line["title_usa"]) ? $line["title_usa"] : $line["title"],
					'name_cn'        => !empty($line["title_chn"]) ? $line["title_chn"] : $line["title"],
					'name_tr'        => !empty($line["title_tr"]) ? $line["title_tr"] : $line["title"],
					'description'    => $line["description"],
					'description_ru' => $line["description"],
					'description_en' => !empty($line["description_usa"]) ? $line["description_usa"] : $line["description"],
					'description_cn' => !empty($line["description_chn"]) ? $line["description_chn"] : $line["description"],
					'description_tr' => !empty($line["description_tr"]) ? $line["description_tr"] : $line["description"],
					'original_id'    => $line["original_id"],
				]))->save(false);
			} else {
				$sphere->name = $line["title"];
				$sphere->name_ru = $line["title"];
				$sphere->name_en = !empty($line["title_usa"]) ? $line["title_usa"] : $line["title"];
				$sphere->name_cn = !empty($line["title_chn"]) ? $line["title_chn"] : $line["title"];
				$sphere->name_tr = !empty($line["title_tr"]) ? $line["title_tr"] : $line["title"];
				$sphere->description = $line["description"];
				$sphere->description_ru = $line["description"];
				$sphere->description_en = !empty($line["description_usa"]) ? $line["description_usa"] : $line["description"];
				$sphere->description_cn = !empty($line["description_chn"]) ? $line["description_chn"] : $line["description"];
				$sphere->description_tr = !empty($line["description_tr"]) ? $line["description_tr"] : $line["description"];
				$sphere->parent_id = null;
				$sphere->deleted_at = null;
				$sphere->save();
			}
			$this->spheres[$line["original_id"]] = $sphere->sphere_id;
			$ids[] = $sphere->sphere_id;
			$list[$sphere->sphere_id] = ["original_id" => $line["original_id"], "parent_id" => $line["parent_id"], "departments" => $line["departments"]];
		}
		foreach ($list as $key => $data) {
			if (!empty($data["parent_id"])) {
				$parent = Sphere::findOne([
					'original_id' => $data["parent_id"],
				]);
				$original = Sphere::findOne($key);
				$original->parent_id = $parent->sphere_id;
				$original->save(false);
			}
			if (!empty($data["departments"])) {
				foreach ($data["departments"] as $id) {
					$parent = Sphere::findOne([
						'original_id' => $id,
					]);
					$original = Sphere::findOne($key);
					$original->parent_id = $parent->sphere_id;
					$original->save(false);
				}
			}
		}
		foreach ($list as $key => $data) {
			if (!empty($data["original_id"])) {
				$cat = Sphere::findOne([
					'original_id' => $data["original_id"],
				]);
				if ($cat) {
					$cat->level = $this->getTopSphere($cat->sphere_id);
					if ($cat->level === 0) {
						foreach (Sphere::find()->andWhere(['parent_id' => $cat->sphere_id])->each() as $sphere) {
							$sphere->delete();
						}
						$cat->delete();
					} else {
						$cat->save(false);
					}
				}
			}
		};
		foreach (Sphere::find()->each() as $sphere) {
			if (!in_array($sphere->sphere_id, $ids)) {
				$sphere->delete();
			}
		}
	}

	public function fillProducts()
	{
		$ids = [];
		foreach ($this->products as $k => $productData) {
			$product = Product::find()
				->where([
					'original_id' => $k,
				])
				->one();
			if (!isset($product)) {
				$product = new Product();
			}
			$product->setAttributes($productData, false);
			$product->deleted_at = null;
			$product->save(false);
			$ids[] = $product->product_id;

			$productData["spheres"] = array_map(function ($e) {
				$sphere = Sphere::findOne(['original_id' => $e["id"]]);
				if ($sphere) {
					return $sphere->sphere_id;
				} else {
					Yii::info("Linked sphere " . $e["id"] . " absent! ", 'import');;
					return false;
				}
			}, $productData["spheres"]);
			self::_saveValues(
				$product,
				Sphere::class,
				ProductSphere::class,
				$productData["spheres"],
				"productSpheres",
				"sphere_id",
				"product_id"
			);

			$productData["categories"] = array_map(function ($e) {
				$categories = Category::findOne(['original_id' => $e["id"]]);
				if ($categories) {
					return $categories->category_id;
				} else {
					Yii::info("Linked category " . $e["id"] . " absent! ", 'import');;
					return false;
				}
			}, $productData["categories"]);
			self::_saveValues(
				$product,
				Category::class,
				ProductCategory::class,
				$productData["categories"],
				"productCategories",
				"category_id",
				"product_id"
			);

			$productData["related"] = array_map(function ($e) {
				$related = Product::findOne(['original_id' => $e["id"]]);
				if ($related) {
					return $related->product_id;
				} else {
					Yii::info("Linked product " . $e["id"] . " absent! ", 'import');;
					return false;
				}
			}, $productData["related"]);
			self::_saveValues(
				$product,
				Product::class,
				ProductLink::class,
				$productData["related"],
				"productLinks",
				"relation_id",
				"product_id",
				true
			);
			self::_saveFiles($product, $productData["files"]);
		}

		foreach (Product::find()->each() as $product) {
			if (!in_array($product->product_id, $ids)) {
				$product->delete();
			}
		}
	}

	public function doImport($filename)
	{
		$this->getData($filename);
		$this->fillSpheres();
		$this->fillCategories();
		$this->fillProducts();
	}

	public function importGlobal()
	{
		if ($import = ImportStatus::getQueued()) {
			$import->process();
			try {
				$this->doImport($import->filename, true);
				$import->complete();
			} catch (\Throwable $e) {
				$import->error($e->getMessage());
			}
		}

		TagDependency::invalidate(Yii::$app->cache, 'departments_cache');
	}

	public function queueImport($json)
	{
		ImportStatus::queue($json);
	}

	public function stopImport()
	{
		if ($import = ImportStatus::getProcessing()) {
			$import->stop();
		}

	}
}