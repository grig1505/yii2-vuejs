<?php namespace backend\models;

use common\models\Category;
use common\models\Sphere;
use common\models\ProductAll;
use common\models\ProductFiles;
 
use yii\base\InvalidConfigException;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;
use common\models\User;

/**
 *
 * @property bool $isNewRecord
 */
class ProductAllForm extends Model
{
	/** @var ProductAll */
	public $model;
	public $category_id = [];
	public $sphere_id = [];
	public $name;
	public $user_id;
	public $description;
	public $meta_description;
	public $formula;
	public $deleted_at;
	public $cas_number;
	public $manufacturer;
	public $order;
	public $original_id;
	public $product_id;
	 
	/** @var UploadedFile */
	public $image;

	/** @var uploadFiles[] */
	public $uploadFiles;

	public function rules()
	{
		return [
			['name', 'required'],
			[['name', 'description', 'meta_description', 'original_id','formula','cas_number','manufacturer'], 'string'],
			[['order','user_id','product_id','deleted_at'], 'integer'],
			['category_id', 'each', 'rule' => ['integer']],
			['sphere_id', 'each', 'rule' => ['integer']],
			[['image'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
		 	//[['image'], 'safe'],
		 	[['uploadFiles'], 'file','skipOnEmpty'=>true, 'extensions' => 'pdf','maxFiles'=> 8],
		 //	['image', 'file', 'skipOnEmpty' => true , 'mimeTypes' => 'image/jpeg, image/png',
		// 'message'=>'Изображение не загрузилось, неправильный тип картинки!'],
 
			 
		];
	}

	public function attributeLabels()
	{
		return [
			'name'             => 'Название товара',
			'description'      => 'Описание товара',
			'meta_description' => 'Мета тег описание',
			'order'            => 'Порядок (не обязательно)',
			'product_id'      => 'product_id',
			'original_id'      => '1С id (не обязательно)',
			'image'            => 'Изображение (не обязательно)',
			'user_id'          => 'Менеджер (если без менеджера, то выводится менеджер с категории)',
			'manufacturer'     => 'manufacturer (производитель не выводится)',
			'formula'     => 'formula (Химическое название )',
			'cas_number'     => 'cas_number',
			'deleted_at' => 'Товар скрыт',
			'uploadFiles' => 'Загрузка файлов',
		];
	}

 

	/**
	 * @throws InvalidConfigException
	 */
	public function init()
	{
		parent::init();
		if (!$this->model instanceof ProductAll) {
			throw new InvalidConfigException();
		}

		$this->setAttributes($this->model->getAttributes([
			'name',
			'manufacturer',
			'image',
			'formula',
			'cas_number',
			'description',
			'meta_description',
			'order',
			'original_id',
			'product_id',
			'user_id',
			'deleted_at'
		]));
	}

	/**
	 * @param $data
	 * @return bool
	 * @throws \yii\base\Exception
	 */
	public function process($data)
	{
		$this->loadCategories();
		$this->loadSpheres();

		if (!$this->load($data) || !$this->validate()) {
			return false;
		}

		$this->image = UploadedFile::getInstance($this, 'image');
		
		if (!empty($this->image)) {
			$path = 'ETS_WWW/files/images' . DIRECTORY_SEPARATOR . $this->image->baseName . '.' . $this->image->extension;
			$this->image->saveAs(\Yii::getAlias('@frontend') .'/web/data/'. $path);
			$this->model->image = $path;
		}

		$this->uploadFiles = UploadedFile::getInstances($this, 'uploadFiles');
		
		if (!empty($this->uploadFiles)) {
			foreach ($this->uploadFiles as $file) {
				$filePath = 'ETS_WWW/files/doc' . DIRECTORY_SEPARATOR . $this->model->product_id.'_'.$file->baseName . '.' . $file->extension;
				if($file->saveAs(\Yii::getAlias('@frontend') .'/web/data/'. $filePath)){
					$productFile = new ProductFiles([
						'product_id' => $this->product_id,
						'name' => $file->baseName,
						'path' => $filePath,
					]);
					$productFile->save();
				}

			}		
		}
		 

		// Устанавливаем атрибуты модели
		$this->model->name = $this->name;
		$this->model->description = $this->description;
		$this->model->meta_description = $this->meta_description;
		$this->model->order = $this->order;
		$this->model->user_id = $this->user_id;
		$this->model->formula = $this->formula;
		$this->model->cas_number = $this->cas_number;
		$this->model->manufacturer = $this->manufacturer;
		$this->model->deleted_at = $this->deleted_at;
		// image уже установлен выше, если был загружен новый файл

		//$this->addRequiredFields();

		if (!$this->model->save()) {
			return false;
		}

		$this->linkCategories();
		$this->linkSpheres();
		return true;
	}
	
	private function linkCategories()
	{
		$categories = Category::find()
			->where(['category_id' => $this->category_id])
			->all();

		foreach ($categories as $category) {
			$this->model->link('categories', $category);
		}

		foreach ($this->model->categories as $category) {
			if (!in_array($category->category_id, $this->category_id)) {
				$this->model->unlink('categories', $category, true);
			}
		}
	}

	private function loadCategories()
	{
		if (!$this->model || $this->model->isNewRecord) {
			return;
		}

		$this->category_id = (array)ArrayHelper::getColumn($this->model->categories, 'category_id');
	}


	private function linkSpheres()
	{
		$spheres = Sphere::find()
			->where(['sphere_id' => $this->sphere_id])
			->all();

		foreach ($spheres as $sphere) {
			$this->model->link('spheres', $sphere);
		}

		foreach ($this->model->spheres as $sphere) {
			if (!in_array($sphere->sphere_id, $this->sphere_id)) {
				$this->model->unlink('spheres', $sphere, true);
			}
		}
	}

	private function loadSpheres()
	{
		if (!$this->model || $this->model->isNewRecord) {
			return;
		}

		$this->sphere_id = (array)ArrayHelper::getColumn($this->model->spheres, 'sphere_id');
	}


	public function getIsNewRecord()
	{
		return $this->model && $this->model->isNewRecord;
	}

	public function addRequiredFields()
	{
		if (!$this->model->isNewRecord) {
			return;
		}

		$this->model->setAttributes([
			'original_id'  => !empty($this->original_id) ? $this->original_id : 'no-original-id',
		//	'formula'      => ' ',
			//'cas_number'   => ' ',
			//'manufacturer' => ' ',
			//'user_id' => ' ',
			//'product_id' => ' ',
		]);
	}

	public function getUserManagers(){
        $data = User::find()->where(['group' => 10, 'lang' => 'ru'])->orderBy(['name'=> SORT_ASC])->asArray()->all();
		$data = [ 0 => 'Без менеджера'] + ArrayHelper::map($data , 'user_id', 'name');
		return $data;
    }


	public function get_file_extension($filename) {
        
        $mime_type = FileHelper::getMimeType($filename); 

        if($mime_type == 'image/jpeg' || $mime_type == 'image/png'){
        //  return 'Изображение - '.$filename.'<br>';
          return true;
        } else {
            return false;
        }
    } 
	public function containsETSImages($image) {
		// Используйте === для проверки на точное соответствие, включая тип данных
		if(strpos($image, 'ETS_WWW') !== false){
			return 'data/'.$image;
		} else {
			return 'data/ETS_WWW/files/images/'.$image;
		}
	}
	
}