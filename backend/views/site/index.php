<?php

/* @var $this yii\web\View */
use backend\models\User;

$this->title = 'UTS';
?>
<div class="site-index">

    <div class="jumbotron">
        <p class="lead">Панель администрирования.</p>
         
        <?= (new \DateTime('now', new \DateTimeZone('Europe/Moscow')))->format('d_m_Y_H_i_s_M') ;?><br>
        <?php echo isset($fl)?$fl:''; //echo \Yii::$app->cache->flush(); ?>
        <?php //echo Yii::$app->security->generatePasswordHash('h'); ?>
        <?php //echo Yii::$app->user->identity->group; ?>
        <?php //echo \backend\models\User::ROLE_ADMIN; ?>
        <?php //echo phpinfo();
        echo '||| '; __METHOD__;

        $catId = 1715;
         $manager = User::find()
        ->joinWith('userCategories')
        ->andWhere([User::tableName() . '.group' => User::ROLE_MANAGER])
        ->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
        ->andWhere([\common\models\UserCategory::tableName() . '.category_id' => $catId])
        ->distinct()->one();
       // var_dump($manager);die;
       
        ?>
       
        
    </div>
</div>
