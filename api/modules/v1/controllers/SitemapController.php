<?php 

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;

use common\models\CategoryLang;
use common\models\News;
use common\models\Page;
use common\models\Product;

use frontend\components\web\XmlResponseFormatter;
use Yii;
use yii\helpers\Url;
use yii\web\Response;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;


class SitemapController extends Controller
{    

    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['index'],
            ],
        ]);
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
	header("Content-Disposition:attachment;filename=sitemap.xml");	 
	return Yii::$app->response->data = Yii::$app->cache->getOrSet('sitemap', [$this, 'generateMap'], 1); 
	}

	/**
	 * @return array
	 */
	public function generateMap(): array
	{
		$urls = [];
		$namecompany = Yii::$app->params['nameLogo'];
		$sitename = 'https://'.$namecompany.'.com';
		$urls[] = array(
			'loc'        => $sitename.Url::to('/catalog', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => $sitename.Url::to('/en/catalog', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => $sitename.Url::to('/cn/catalog', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => $sitename.Url::to('/tr/catalog', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$pages = Page::find();
		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/company/' . $page->slug, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/en/company/' . $page->slug, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/cn/company/' . $page->slug, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($pages->each() as $page) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/tr/company/' . $page->slug, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		$urls[] = array(
			'loc'        => $sitename.Url::to('/contacts', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => $sitename.Url::to('/en/contacts', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => $sitename.Url::to('/cn/contacts', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$urls[] = array(
			'loc'        => $sitename.Url::to('/tr/contacts', false),
			'lastmod' =>  date("Y-m-d"),
			'changefreq' => 'daily',
			'priority'   => 0.8
		);

		$news = News::find();
		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/news/' . $new->news_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/en/news/' . $new->news_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/cn/news/' . $new->news_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		foreach ($news->each() as $new) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/tr/news/' . $new->news_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.6
			);
		}

		$products = Product::find();
		foreach ($products->each() as $product) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/' . $this->translitEncode($product->name) . '-' . $product->product_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.9
			);
		}

		$categoriesRu = CategoryLang::find()->where(['language' => 'ru']);
		foreach ($categoriesRu->each() as $category) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		$categoriesForeign = CategoryLang::find()->where(['language' => 'en']);
		foreach ($categoriesForeign->each() as $category) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/en/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($categoriesForeign->each() as $category) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/cn/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, false),
				'lastmod' =>  date("Y-m-d"),
				'changefreq' => 'daily',
				'priority'   => 0.8
			);
		}

		foreach ($categoriesForeign->each() as $category) {
			$urls[] = array(
				'loc'        => $sitename.Url::to('/tr/catalog/' . $this->translitEncode($category->name) . '-' . $category->owner_id, false),
				'lastmod' =>  date("Y-m-d"),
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

