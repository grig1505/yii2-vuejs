<?php
namespace common\models;
use common\components\multilingual\db\MultilingualQuery;
use common\components\multilingual\behaviors\MultilingualBehavior;
use common\components\multilingual\db\MultilingualLabelsTrait;
use common\components\multilingual\db\MultilingualTrait;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use common\models\BlockLang;
use yii\web\UploadedFile;

/**
 * This is the model class for table "block".
 *
 * @property int $block_id
 * @property int $type
 * @property string $title
 * @property string $subtitle
 * @property string $sectitle
 * @property string $href
 * @property string $hrefpdf
 * @property int $sort
 * @property int $created_at
 *
 * @property BlockLang[] $blockLangs
 */
class Block extends \yii\db\ActiveRecord
{
 

    use MultilingualLabelsTrait;

    const TYPE_NONE = 0;
    const TYPE_INDIVIDUAL = 10;
    const TYPE_PRODUCTS = 20;
    const TYPE_CATEGORIES = 30;

    static $types = [
        Block::TYPE_NONE => 'None',
        Block::TYPE_INDIVIDUAL => 'Block Individual',
        Block::TYPE_PRODUCTS => 'Block Products',
        Block::TYPE_CATEGORIES => 'Block Categories',
    ];

    //file uploads
   
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%block}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'sort', 'created_at'], 'integer'],
            [['title', 'subtitle'], 'string', 'max' => 255],
            [['title', 'href'], 'string', 'min' => 3],
            [['sectitle'], 'string'],
            [['sort'], 'required'],
           // [['delfile1','delfile2','delfile3','delfile4'], 'safe'],
            [['href'], 'url', 'defaultScheme' => 'https'],
            [['hrefpdf'], 'string', 'max' => 255], 
         //   [['hrefpdf'], 'file',  'extensions' => 'pdf, jpg, png, jpeg'], 
          //  [['hrefpdf'], 'file',  'extensions' => 'pdf,jpg,png,jpeg', 'skipOnEmpty' => true, 'on'=>'insert'],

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
                'updatedAtAttribute' => false,
            ],
            'multilingual' => [
                'class' => MultilingualBehavior::class,
                'attributes' => [
                    'title','sectitle', 'subtitle', 'href', 'hrefpdf',
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'block_id' => \Yii::t('main', 'Block ID'),
            'type' => \Yii::t('main', 'Type'),
            'typer' => \Yii::t('main', 'Type'),
            'title' => \Yii::t('main', 'Title'),
            'sectitle' => \Yii::t('main', 'Sectitle'),
            'subtitle' => \Yii::t('main', 'Subtitle'),
            'href' => \Yii::t('main', 'Href'),
            'sort' => \Yii::t('main', 'Sort'),
            'created_at' => \Yii::t('main', 'Created At'),
            'hrefpdf' => Yii::t('main', 'pdf ссылка'),
 
        ];
    }
    

    public function getTypeName()
    {
        return \Yii::t('backend', self::$types[$this->type]);
    }

    public static function getTypeMapping()
    {
        return array_map(function ($a) {
            return \Yii::t('backend', $a);
        }, self::$types);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlockLangs()
    {
        return $this->hasMany(BlockLang::class, ['owner_id' => 'block_id']);
    }

    /**
     * @return BlockQuery
     */
    public static function find()
    {
        return new BlockQuery(get_called_class());
    }


 
 /*    public function beforeSave($insert)
    {
        $dir = Yii::getAlias('@file_block'.'/pdf/');
        $allowedExtensions = ['pdf', 'png', 'jpg'];
    
        foreach(['ru','en','tr','cn'] as $lang){
    
            $attribute = 'hrefpdf' . '_' . $lang;

            if ($direction_file = UploadedFile::getInstance($this, $attribute)) {
                $dir = Yii::getAlias('@file_block'.'/pdf/');
                if(!is_dir($dir)){  
                    mkdir($dir, 0777, true);
                 }
                $file_name = str_replace(" ", "_", $direction_file->baseName) . '.' . $direction_file->extension;
                $this->attribute =  $dir .$file_name;

                                // Проверка формата файла
                if (!in_array(strtolower($direction_file->extension), $allowedExtensions)) {
                    Yii::$app->session->setFlash('success', Yii::t('app', 'Разрешены только файлы в форматах PDF, PNG и JPG.'));
                } else {
    
                    if( $this->$attribute !== $dir . $file_name) {

                        // Сохранение нового файла
                        $direction_file->saveAs($this->attribute);
                        $this->attribute = $file_name;
                     
                    }
                }
        
            }

       
        }
    
    
    } */
 
 
 
}

/**
 * Class BlockQuery
 */
class BlockQuery extends ActiveQuery
{
    use MultilingualTrait;
}