<?php 
namespace backend\controllers;

use common\models\CategoryLang;
use common\models\Category;
use common\models\Sphere;
use common\models\News;
use common\models\Page;
use common\models\Product;
use backend\models\User;
use frontend\components\web\XmlResponseFormatter;
use Yii;
use yii\helpers\Url;
use yii\web\Response;


use common\components\AccessControl;
//use yii\filters\VerbFilter;
use common\components\AccessRule;

class SitemapController extends MainController
{
	public function behaviors()
	{
		return [
			'access' => [
				'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class,
                ],
                'rules' => [
                    [
                        'actions' => ['index'],//, 'record-url', 'generateMap'
                        'allow' => true,
                        'roles' => [
                        User::ROLE_ADMIN,
                                   ],
                    ],
                ],
            ],

		];
	}

	public function actionIndex()
	{
		Yii::$app->response->format = \yii\web\Response::FORMAT_XML;
		Yii::$app->response->formatters = [
			Response::FORMAT_XML => new XmlResponseFormatter([
				'rootTag'       => 'urlset',
				'rootNamespace' => 'http://www.sitemaps.org/schemas/sitemap/0.9',
				'itemTag'       => 'url'
			])
		];
		return Yii::$app->cache->getOrSet('sitemap', [$this, 'generateMap'], 1);
	}

    public function actionRecordUrl()
    {
    /*$model = new Product();
	$models = Product::find()->all();//Обновить весь столбец
	$models = Product::find()->where('id = 283')->all();//Обновить только одно поле
	foreach ($models as $v) {
	$v->slug = '';
	$v->update(false); 
	} */
	$products = Product::find();
	foreach ($products->each() as $product) {
		if($product->slug == null){
			$product->slug = $this->translitEncode($product->name) . '-' . $product->product_id;
			$product->save(false); 
		}
	}

	$categories = Category::find();
	foreach ($categories->each() as $category) {
		if($category->slug == null){
			$category->slug = $this->translitEncode($category->name) . '-' . $category->category_id;
			$category->save(false); 
		}
	}
	$spheres = Sphere::find();
	foreach ($spheres->each() as $sphere) {
		if($sphere->slug == null){
			$sphere->slug = $this->translitEncode($sphere->name) . '-' . $sphere->sphere_id;
			$sphere->save(false); 
		}
	}
	echo Yii::$app->session->setFlash('success', 'url обновлены!');
	return $this->render('/site/index', [
		//'fl' => ,
	]);
    // http://site.com/sitemap/record-url
    }

	/**
	 * @return array
	 */
	public function generateMap(): array
	{
		$urls = [];


	  $urls[] = array(
			'loc'        => Url::to('/catalog', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);
     foreach(['en','cn','tr'] as $v){
		$urls[] = array(
			'loc'        => Url::to('/'.$v.'/catalog', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);
	   }

         /* $urls[] = array(
			'loc'        => Url::to('/catalog', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => Url::to('/en/catalog', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => Url::to('/cn/catalog', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => Url::to('/tr/catalog', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		); */

		$pages = Page::find();
		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => Url::to('/company/' . $page->slug, true),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => Url::to('/en/company/' . $page->slug, true),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => Url::to('cn/company/' . $page->slug, true),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => Url::to('tr/company/' . $page->slug, true),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		$urls[] = array(
			'loc'        => Url::to('/contacts', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => Url::to('/en/contacts', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => Url::to('/cn/contacts', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => Url::to('/tr/contacts', true),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$news = News::find();
		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => Url::to('/news/' . $new->news_id, true),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => Url::to('/en/news/' . $new->news_id, true),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => Url::to('/cn/news/' . $new->news_id, true),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => Url::to('/tr/news/' . $new->news_id, true),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		$products = Product::find();
		foreach ($products->each() as $product) {
			$urls[] = array(
				'loc'        => Url::to('/' . $this->translitEncode($product->name) . '-' . $product->product_id, true),
				'changefreq' => 'daily',
				'priority'   => 1.0
			);

		}

	 
		$categoriesRu = CategoryLang::find()->where(['language' => 'ru']);
		foreach ($categoriesRu->each() as $category) {
			$urls[] = array(
				'loc'        => Url::to('/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, true),
				'changefreq' => 'daily',
				'priority'   => 2
			);
		}

		$categoriesForeign = CategoryLang::find()->where(['language' => 'en']);
		foreach ($categoriesForeign->each() as $category) {
			$urls[] = array(
				'loc'        => Url::to('/en/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, true),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($categoriesForeign->each() as $category) {
			$urls[] = array(
				'loc'        => Url::to('/cn/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, true),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($categoriesForeign->each() as $category) {
			$urls[] = array(
				'loc'        => Url::to('/tr/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, true),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		return $urls;
	}

	function translitEncode($str)
	{
		static $map = [
			'а' => 'a',
			'б' => 'b',
			'в' => 'v',
			'г' => 'g',
			'д' => 'd',
			'е' => 'e',
			'ё' => 'yo',
			'ж' => 'zh',
			'з' => 'z',
			'и' => 'i',
			'й' => 'y',
			'к' => 'k',
			'л' => 'l',
			'м' => 'm',
			'н' => 'n',
			'о' => 'o',
			'п' => 'p',
			'р' => 'r',
			'с' => 's',
			'т' => 't',
			'у' => 'u',
			'ф' => 'f',
			'х' => 'h',
			'ц' => 'c',
			'ч' => 'ch',
			'ш' => 'sh',
			'щ' => 'shch',
			'ъ' => '',
			'ы' => 'y',
			'ь' => '',
			'э' => 'e',
			'ю' => 'yu',
			'я' => 'ya',
		];

		$str = mb_strtolower($str);
		$str = str_replace(array_keys($map), array_values($map), $str);
		$str = preg_replace('/[ _]+/', '-', $str);
		$str = preg_replace('/[^a-z0-9-]+/', '', $str);
		return rtrim($str, '-');
	}
}

