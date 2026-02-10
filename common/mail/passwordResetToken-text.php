<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */

$resetLink = Yii::$app->urlManagerFrontend->createAbsoluteUrl(['account/reset-password', 'token' => $user->password_reset_token]);
?>
<?php echo Yii::t('main', 'Hello') ?>.

<?php echo Yii::t('main', 'Follow the link below to reset your password') ?>:

<?= $resetLink ?>
