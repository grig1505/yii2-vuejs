<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */

?>
<?php echo Yii::t('main', 'Hello') ?>.

<?php echo Yii::t('main', 'Your application for registration on utsrus.com is confirmed by the manager. Your Personal Account is activated.') ?>

<?php echo Yii::t('main', 'You can log in to the site with the credentials you provided during registration.') ?>

<?php echo Yii::t('main', 'You have access to the following departments:') ?>

<?php echo implode('<br/>', $departments); ?>

<?php echo Yii::t('main', 'Your personal manager:') ?>

<?php echo $manager["name"] . '<br/>' . $manager["phone"] ?>

<?php echo Yii::t('main', 'You can contact him for any questions.') ?>

<?php echo Yii::t('main', 'Have a nice day!') ?>
