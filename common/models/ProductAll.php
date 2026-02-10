<?php

namespace common\models;

//use common\traits\SoftDeleteQueryTrait;
//use common\traits\SoftDeleteTrait;
//use common\validators\Jpgcontentvalidator;

use Yii;
use yii\db\ActiveQuery;
use yii\behaviors\TimestampBehavior;


/**
 * This is the model class for table "product".
 *
 * @property int $product_id
 * @property string $original_id
 * @property string $name
 * @property string $description
 * @property string $meta_description
 * @property string $image
 * @property string $formula
 * @property string $cas_number
 * @property string $manufacturer
 * @property string $package_json
 * @property string $slug
 * @property int $created_at
 * @property int $deleted_at
 * @property int $updated_at
 * @property int $order
 * @property int $user_id
 *
 * @property ProductFiles[] $productFiles
 * @property ProductSphere[] $productSpheres
 * @property ProductCategory[] $productCategories
 * @property ProductLink[] $productLinks
 * @property Category[] $categories
 */
class ProductAll extends \yii\db\ActiveRecord
{
  //  use SoftDeleteTrait;
 
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'meta_description','slug'], 'string'],
            [['created_at', 'updated_at', 'deleted_at', 'order','user_id'], 'integer'],
            [['original_id'], 'string', 'max' => 300], //,'image'
            [['name'], 'string', 'max' => 255],
            [['formula', 'cas_number'], 'string', 'max' => 150],
            [['manufacturer'], 'string', 'max' => 250],
            [['package_json'], 'string', 'max' => 500],
            [['image'], 'safe'],
        ];
    }



    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::class,
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'product_id' => Yii::t('app', 'Product ID'),
            'original_id' => Yii::t('app', 'Original ID'),
            'name' => Yii::t('app', 'Name'),
            'description' => Yii::t('app', 'Description'),
            'meta_description' => Yii::t('app', 'Meta Description'),
            'image' => Yii::t('app', 'Image'),
            'formula' => Yii::t('app', 'Formula'),
            'cas_number' => Yii::t('app', 'Cas Number'),
            'manufacturer' => Yii::t('app', 'Manufacturer'),
            'package_json' => Yii::t('app', 'Package Json'),
            'created_at' => Yii::t('app', 'Created At'),
            'deleted_at' => Yii::t('app', 'Deleted at'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'user_id' => Yii::t('app', 'Manager'),
        ];
    }

  
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Category::class, ['category_id' => 'category_id'])
            ->via('productCategories');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSpheres()
    {
        return $this->hasMany(Sphere::class, ['sphere_id' => 'sphere_id'])
            ->via('productSpheres');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductFiles()
    {
        return $this->hasMany(ProductFiles::class, ['product_id' => 'product_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductSpheres()
    {
        return $this->hasMany(ProductSphere::class, ['product_id' => 'product_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductCategories()
    {
        return $this->hasMany(ProductCategory::class, ['product_id' => 'product_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProdCategories()
    {
        return $this->hasMany(ProductCategory::class, ['product_id' => 'product_id']);
    }
    //SELECT COUNT(*) FROM `product` LEFT JOIN `product_category` ON `product`.`product_id` = `product_category`.`product_id` WHERE `category`.`name` LIKE '%ПОКРЫТИЯ%'


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductLinks()
    {
        return $this->hasMany(ProductLink::class, ['product_id' => 'product_id']);
    }


    /**
     * @return ProductQuery
     */
/*     public static function find()
    {
        return new ProductQuery(get_called_class());
    } */
    
    public function get_file_extension($filename) {
        
        $mime_type = mime_content_type($filename); 

        if($mime_type == 'image/jpeg' || $mime_type == 'image/png'){
          return 'Изображение - '.$filename.'<br>';
        } else {
            return 'Не изображение -'.$filename.'<br>';
        }
    }

 
}

/**
 * Class ProductQuery
 */
//class ProductQuery extends ActiveQuery
//{
 //   use SoftDeleteQueryTrait;
//}
