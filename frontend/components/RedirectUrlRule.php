<?php

namespace frontend\components;

use yii\web\UrlRuleInterface;
use yii\base\BaseObject;

class RedirectUrlRule extends BaseObject implements UrlRuleInterface
{
    const FILE_PATH = '@frontend/urls.txt';
    const FILE_SEPARATOR = ';';

    public function createUrl($manager, $route, $params)
    {
        return false;  // данное правило не применимо
    }

    public function parseRequest($manager, $request)
    {
        $pathInfo = $request->getAbsoluteUrl();
        $pathInfo = explode('?', $pathInfo);
        $pathInfo = trim($pathInfo[0], '/');

        var_dump(file_exists(\Yii::getAlias(self::FILE_PATH)));
        die;
        if (file_exists(\Yii::getAlias(self::FILE_PATH))) {
            $file = file(\Yii::getAlias(self::FILE_PATH));
            $fileTmp = [];
            foreach($file as $v) {
                list($old, $new) = explode(self::FILE_SEPARATOR, $v);
                if ($old == $pathInfo) {
                    return ['redirect/index', ['new' => $new]];
                }
            }
        }
        return false;
    }
}