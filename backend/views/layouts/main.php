<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use common\widgets\Alert;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<div class="wrap">
    <?php
    NavBar::begin([
        'brandLabel' => Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar-inverse navbar-fixed-top',
        ],
    ]);
    $menuItems = [
        ['label' => 'Home', 'url' => ['/site/index']],
    ];
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => Yii::t('backend', 'Login'), 'url' => ['/site/login']];
    } else {
        if (Yii::$app->user->identity->group == \backend\models\User::ROLE_MANAGER)
            $menuItems = [
                ['label' => Yii::t('backend', 'Home'), 'url' => ['/site/index']],
                ['label' => Yii::t('backend', 'Users'), 'url' => ['/client/index']],
                ['label' => Yii::t('backend', 'Requests'), 'url' => ['/request/index']],
                ['label' => Yii::t('backend', 'Requests Products'), 'url' => ['/request-product/index']],
            ];
        elseif (Yii::$app->user->identity->group == \backend\models\User::ROLE_ADMIN)
            $menuItems = [
                ['label' => Yii::t('backend', 'Home'), 'url' => ['/site/index']],
                ['label' => Yii::t('backend', 'Users'), 'url' => ['/user/index']],
                ['label' => Yii::t('backend', 'Requests'), 'url' => ['/request/index']],
                ['label' => Yii::t('backend', 'Requests Products'), 'url' => ['/request-product/index']],

                ['label' => Yii::t('backend', 'Каталог'), 'items' => [
                    ['label' => 'Товары', 'url' => ['/product-all']],
                  //  ['label' => 'Товары', 'url' => ['/product']],
                    ['label' => Yii::t('backend', 'Category-edit'), 'url' => ['/category-edit/index']],
                    ['label' => Yii::t('backend', 'Sphere-edit'), 'url' => ['/sphere-edit/index']],
                    ['label' => 'Очистить кеш', 'url' => ['/site/clear']],
                  //  ['label' => 'Карта сайта', 'url' => ['/sitemap/index']],
                  //  ['label' => 'Записать Url', 'url' => ['/sitemap/record-url']],
                ]],

                ['label' => Yii::t('backend', 'Content'), 'items' => [
                    ['label' => Yii::t('backend', 'Blocks'), 'url' => ['/block/index']],
                    ['label' => Yii::t('backend', 'News'), 'url' => ['/news/index']],
                    ['label' => Yii::t('backend', 'Publications'), 'url' => ['/publication/index']],
                    ['label' => Yii::t('backend', 'Pages'), 'url' => ['/page/index']],
                    ['label' => Yii::t('backend', 'Contacts'), 'url' => ['/contact/index']],
                ]],
            ];
        $menuItems[] = '<li>'
            . Html::beginForm(['/site/logout'], 'post')
            . Html::submitButton(
                Yii::t('backend', 'Logout') . ' (' . Yii::$app->user->identity->name . ')',
                ['class' => 'btn btn-link']
            )
            . Html::endForm()
            . '</li>';
    }
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav navbar-right'],
        'items' => $menuItems,
    ]);
    NavBar::end();
    ?>

    <div class="container-fluid">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
    <?php 
    if(!(Yii::$app->user->isGuest)){
    if( '/'.Yii::$app->controller->id.'/index' !== Yii::$app->request->url || '/'.Yii::$app->controller->id !== Yii::$app->request->url ) {
        //echo '/'.Yii::$app->controller->id.'/index'.'<br>';
        //echo Yii::$app->request->url;
        ?>
        <div class="backers">
         <a class="btn btn-success" href="<?php echo '/'.Yii::$app->controller->id;?>">Назад</a>
        </div>
    <?php 
        } 
    }    
    ?>
        <?= $content ?>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p class="pull-right">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>

        <p class="pull-left"></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
