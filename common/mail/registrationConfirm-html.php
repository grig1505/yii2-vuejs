<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

?>
<div class="confirm-mail">
    <p><?php echo Yii::t('main', 'Hello') ?>.</p>

    <p><?php echo Yii::t('main', 'Your application for registration on utsrus.com is confirmed by the manager. Your Personal Account is activated.') ?></p>

    <p><?php echo Yii::t('main', 'You can log in to the site with the credentials you provided during registration.') ?></p>

    <p><?php echo Yii::t('main', 'You have access to the following departments:') ?></p>

    <p><?php echo implode('<br/>', $departments); ?></p>

    <p><?php echo Yii::t('main', 'Your personal manager:') ?></p>

    <p><?php echo $manager["name"] . '<br/>' . $manager["phone"] ?></p>

    <p><?php echo Yii::t('main', 'You can contact him for any questions.') ?></p>

    <p><?php echo Yii::t('main', 'Have a nice day!') ?></p>
</div>
