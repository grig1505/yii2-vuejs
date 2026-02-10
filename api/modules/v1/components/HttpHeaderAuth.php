<?php

namespace api\modules\v1\components;

/**
 * Class HttpHeaderAuth
 * @package api\modules\v1\components
 */
class HttpHeaderAuth extends \yii\filters\auth\HttpHeaderAuth
{
    public $header = 'Auth-Token';

    /**
     * @inheritdoc
     */
    public function authenticate($user, $request, $response)
    {
        $identity = parent::authenticate($user, $request, $response);
        if ($identity) {
            $identity->lang = \Yii::$app->language;
            $identity->save(false);
        }
        return $identity;
    }
}
