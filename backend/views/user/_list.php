<?php
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
?>
<tr>
    <td><?= $model->getTypeName() ?></td>
    <td><?= Yii::$app->formatter->asNtext($model->description) ?></td>
    <td><?= $model->getStatusName() ?></td>
    <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
</tr>

        
