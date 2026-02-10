<?php namespace backend\models;

use common\models\Category;
use common\models\Product;
 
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
class ProductForm extends Model
{
	/** @var Product */
	public $model;
	public $category_id = [];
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

	public function rules()
	{
		return [
			['name', 'required'],
			[['name', 'description', 'meta_description', 'original_id','formula','cas_number','manufacturer'], 'string'],
			[['order','user_id','product_id','deleted_at'], 'integer'],
			['category_id', 'each', 'rule' => ['integer']],
			//[['image'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
		 	[['image'], 'safe'],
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
			'original_id'      => '1С id (не обязательно)',
			'image'            => 'Изображение (не обязательно)',
			'user_id'          => 'Менеджер (если без менеджера, то выводится менеджер с категории)',
			'manufacturer'     => 'manufacturer (производитель не выводится)',
			'formula'     => 'formula (Химическое название )',
			'cas_number'     => 'cas_number',
			'deleted_at' => 'Если поле не пустое то товар удален (очистите поле и сохрните чтобы вывести товар на сайте)'
		];
	}

 

	/**
	 * @throws InvalidConfigException
	 */
	public function init()
	{
		parent::init();
		if (!$this->model instanceof Product) {
			throw new InvalidConfigException();
		}

		$this->setAttributes($this->model->getAttributes([
			'name',
			'manufacturer',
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

		if (!$this->load($data) || !$this->validate()) {
			return false;
		}

		$this->image = UploadedFile::getInstance($this, 'image');
		
		if (!empty($this->image)) {
			$path = 'uploads/' . $this->image->baseName . '.' . $this->image->extension;
			FileHelper::createDirectory('uploads');
			//FileHelper::getMimeType($path);
			$this->image->saveAs($path);
			$this->model->image = $path;
		}

		$this->model->setAttributes([
			'name'             => $this->name,
			'description'      => $this->description,
			'meta_description' => $this->meta_description,
			'order'            => $this->order,
			'user_id'          => $this->user_id,
			'formula'          => $this->formula,
			'cas_number'       => $this->cas_number,
			'manufacturer'     => $this->manufacturer,
			'deleted_at'       => $this->deleted_at
		]);

		//$this->addRequiredFields();

		if (!$this->model->save()) {
			return false;
		}

		$this->linkCategories();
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
        $data = User::find()->where(['group' => 10])->asArray()->all();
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
}