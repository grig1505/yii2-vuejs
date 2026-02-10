<?php

namespace console\controllers;

use common\models\Block;
use common\models\Page;
use common\models\Category;
use yii\console\Controller;
use yii\console\ExitCode;

class ServiceController extends Controller
{
    public function actionTest($message = 'Команда запущена!')//yii service/test 
    {
        echo $message . "\n";

        return ExitCode::OK;
    }

    public function actionDefaultValues()
    {
        $cat1 = new Category([
            'name' => 'Категория 1',
            'original_id' => '55.7507587',
        ]);
        $cat1->save();

        $cat2 = new Category([
            'name' => 'Категория 2',
            'original_id' => '59.9171483',
        ]);
        $cat2->save();

        $cat3 = new Category([
            'name' => 'Категория Sub 1',
            'original_id' => '59.917148343',
            'parent_id' => $cat1->category_id,
        ]);
        $cat3->save();
        echo 'Success' . PHP_EOL;
    }

    public function actionAddCmsBlocks()
    {
        $blocks = [
            [
                'type' => Block::TYPE_INDIVIDUAL,
                'title' => 'Base Formulation Additives Solution Finder Tool',
                'title_ru' => 'Base Formulation Additives Solution Finder Tool',
                'title_en' => 'Base Formulation Additives Solution Finder Tool EN',
                'title_cn' => 'Base Formulation Additives Solution Finder Tool CN',
                'title_tr' => 'Base Formulation Additives Solution Finder Tool TR',
                'subtitle' => 'Онлайн-подбор добавок BASF для рецептур ЛКМ.',
                'subtitle_ru' => 'Онлайн-подбор добавок BASF для рецептур ЛКМ.',
                'subtitle_en' => 'Онлайн-подбор добавок BASF для рецептур ЛКМ.',
                'subtitle_cn' => 'Онлайн-подбор добавок BASF для рецептур ЛКМ. CN',
                'subtitle_tr' => 'Онлайн-подбор добавок BASF для рецептур ЛКМ. TR',
                'sectitle' => '',
                'sectitle_ru' => '',
                'sectitle_en' => '',
                'sectitle_cn' => '',
                'sectitle_tr' => '',
                
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 1,
            ],
            [
                'type' => Block::TYPE_INDIVIDUAL,
                'title' => 'Приглашаем к сотрудничеству',
                'title_ru' => 'Приглашаем к сотрудничеству',
                'title_en' => 'Приглашаем к сотрудничеству EN',
                'title_cn' => 'Приглашаем к сотрудничеству CN',
                'title_tr' => 'Приглашаем к сотрудничеству TR',
                'subtitle' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей',
                'subtitle_ru' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей',
                'subtitle_en' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей EN',
                'subtitle_cn' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей CN',
                'subtitle_tr' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей TR',
                'sectitle' => '',
                'sectitle_ru' => '',
                'sectitle_en' => '',
                'sectitle_cn' => '',
                'sectitle_tr' => '',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 2,
            ],
            [
                'type' => Block::TYPE_INDIVIDUAL,
                'title' => 'Новые способы извлечения калия',
                'title_ru' => 'Новые способы извлечения калия',
                'title_en' => 'Новые способы извлечения калия EN',
                'title_cn' => 'Новые способы извлечения калия CN',
                'title_tr' => 'Новые способы извлечения калия TR',
                'sectitle' => '',
                'sectitle_ru' => '',
                'sectitle_en' => '',
                'sectitle_cn' => '',
                'sectitle_tr' => '',
                'subtitle' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей',
                'subtitle_ru' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей',
                'subtitle_en' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей EN',
                'subtitle_cn' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей CN',
                'subtitle_tr' => 'Научно-технический центр ГК ЕТС приглашает к сотрудничеству производителей TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 3,
            ],
            [
                'type' => Block::TYPE_PRODUCTS,
                'title' => 'Строительная химия',
                'title_ru' => 'Строительная химия',
                'title_en' => 'Строительная химия EN',
                'title_cn' => 'Строительная химия CN',
                'title_tr' => 'Строительная химия TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 1,
            ],
            [
                'type' => Block::TYPE_PRODUCTS,
                'title' => 'Композиты',
                'title_ru' => 'Композиты',
                'title_en' => 'Композиты EN',
                'title_cn' => 'Композиты CN',
                'title_tr' => 'Композиты TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 2,
            ],
            [
                'type' => Block::TYPE_PRODUCTS,
                'title' => 'Фармацевтика',
                'title_ru' => 'Фармацевтика',
                'title_en' => 'Фармацевтика EN',
                'title_cn' => 'Фармацевтика CN',
                'title_tr' => 'Фармацевтика TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 3,
            ],
            [
                'type' => Block::TYPE_CATEGORIES,
                'title' => 'Строительная химия',
                'title_ru' => 'Строительная химия',
                'title_en' => 'Строительная химия EN',
                'title_cn' => 'Строительная химия CN',
                'title_tr' => 'Строительная химия TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 1,
            ],
            [
                'type' => Block::TYPE_CATEGORIES,
                'title' => 'Композиты',
                'title_ru' => 'Композиты',
                'title_en' => 'Композиты EN',
                'title_cn' => 'Композиты CN',
                'title_tr' => 'Композиты TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 2,
            ],
            [
                'type' => Block::TYPE_CATEGORIES,
                'title' => 'Пищевая химия',
                'title_ru' => 'Пищевая химия',
                'title_en' => 'Пищевая химия EN',
                'title_cn' => 'Пищевая химия CN',
                'title_tr' => 'Пищевая химия TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 3,
            ],
            [
                'type' => Block::TYPE_CATEGORIES,
                'title' => 'Фармацевтика',
                'title_ru' => 'Фармацевтика',
                'title_en' => 'Фармацевтика EN',
                'title_cn' => 'Фармацевтика CN',
                'title_tr' => 'Фармацевтика TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 4,
            ],
            [
                'type' => Block::TYPE_CATEGORIES,
                'title' => 'Пластики',
                'title_ru' => 'Пластики',
                'title_en' => 'Пластики EN',
                'title_cn' => 'Пластики CN',
                'title_tr' => 'Пластики TR',
                'href' => 'google.ru',
                'href_ru' => 'google.ru',
                'href_en' => 'google.com',
                'href_cn' => 'google.cn',
                'href_tr' => 'google.tr',
                'sort' => 5,
            ],
        ];
        foreach ($blocks as $blk) {
            (new Block($blk))->save();
        }

//static
//О нас История компании Карьера Сотрудничество Научно-технический центр Партнеры Вакансии Пользовательское соглашение

        echo 'Success' . PHP_EOL;
    }

    public function actionAddCmsPages()
    {
        $pages = [
            [
                'slug' => 'about-us',
                'title' => 'О нас',
                'title_ru' => 'О нас',
                'title_en' => 'About Us',
                'title_cn' => 'About Us CN',
                'title_tr' => 'About Us TR',
                'content' => 'Content :: О нас',
                'content_ru' => 'Content :: О нас',
                'content_en' => 'Content :: About Us',
                'content_cn' => 'Content :: About Us CN',
                'content_tr' => 'Content :: About Us TR',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
                'active_tr' => 1
            ],
/*            [
                'slug' => 'history',
                'title' => 'История компании',
                'title_ru' => 'История компании',
                'title_en' => 'Company\'s history',
                'title_cn' => 'Company\'s history CN',
                'content' => 'Content :: История компании',
                'content_ru' => 'Content :: История компании',
                'content_en' => 'Content :: Company\'s history',
                'content_cn' => 'Content :: Company\'s history CN',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
            ],*/
            [
                'slug' => 'career',
                'title' => 'Карьера',
                'title_ru' => 'Карьера',
                'title_en' => 'Career',
                'title_cn' => 'Career CN',
                'title_tr' => 'Career TR',
                'content' => 'Content :: Карьера',
                'content_ru' => 'Content :: Карьера',
                'content_en' => 'Content :: Career',
                'content_cn' => 'Content :: Career CN',
                'content_tr' => 'Content :: Career TR',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
                'active_tr' => 1,
            ],
            [
                'slug' => 'collaboration',
                'title' => 'Сотрудничество',
                'title_ru' => 'Сотрудничество',
                'title_en' => 'Collaboration',
                'title_cn' => 'Collaboration CN',
                'title_tr' => 'Collaboration TR',
                'content' => 'Content :: Сотрудничество',
                'content_ru' => 'Content :: Сотрудничество',
                'content_en' => 'Content :: Collaboration',
                'content_cn' => 'Content :: Collaboration CN',
                'content_tr' => 'Content :: Collaboration TR',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
                'active_tr' => 1,
            ],
            [
                'slug' => 'scientific-and-technical-center',
                'title' => 'Научно-технический центр',
                'title_ru' => 'Научно-технический центр',
                'title_en' => 'Scientific and Technical Center',
                'title_cn' => 'Scientific and Technical Center CN',
                'title_tr' => 'Scientific and Technical Center TR',
                'content' => 'Content :: Научно-технический центр',
                'content_ru' => 'Content :: Научно-технический центр',
                'content_en' => 'Content :: Scientific and Technical Center',
                'content_cn' => 'Content :: Scientific and Technical Center CN',
                'content_tr' => 'Content :: Scientific and Technical Center TR',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
                'active_tr' => 1,
            ],
/*            [
                'slug' => 'partners',
                'title' => 'Партнеры',
                'title_ru' => 'Партнеры',
                'title_en' => 'Partners',
                'title_cn' => 'Partners CN',
                'content' => 'Content :: Партнеры',
                'content_ru' => 'Content :: Партнеры',
                'content_en' => 'Content :: Partners',
                'content_cn' => 'Content :: Partners CN',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
            ],*/
            [
                'slug' => 'jobs',
                'title' => 'Вакансии',
                'title_ru' => 'Вакансии',
                'title_en' => 'Jobs',
                'title_cn' => 'Jobs CN',
                'title_tr' => 'Jobs TR',
                'content' => 'Content :: Вакансии',
                'content_ru' => 'Content :: Вакансии',
                'content_en' => 'Content :: Jobs',
                'content_cn' => 'Content :: Jobs CN',
                'content_tr' => 'Content :: Jobs TR',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
                'active_tr' => 1,
            ],
            [
                'slug' => 'user-agreement',
                'title' => 'Пользовательское соглашение',
                'title_ru' => 'Пользовательское соглашение',
                'title_en' => 'User Agreement',
                'title_cn' => 'User Agreement CN',
                'title_cn' => 'User Agreement CN',
                'title_tr' => 'User Agreement TR',
                'content' => 'Content :: Пользовательское соглашение',
                'content_ru' => 'Content :: Пользовательское соглашение',
                'content_en' => 'Content :: User Agreement',
                'content_cn' => 'Content :: User Agreement CN',
                'content_tr' => 'Content :: User Agreement TR',
                'active' => 0,
                'active_ru' => 1,
                'active_en' => 1,
                'active_cn' => 1,
                'active_tr' => 1,
            ],
        ];
        foreach ($pages as $blk) {
            (new Page($blk))->save();
        }
    }
}
