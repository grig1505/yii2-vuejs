<?php

namespace api\modules\v1\components;

use yii\filters\auth\CompositeAuth;
use yii\filters\ContentNegotiator;
use yii\filters\Cors;
use yii\filters\RateLimiter;
use yii\helpers\ArrayHelper;
use yii\web\Response;

class Controller extends \yii\rest\Controller
{
    /**
     * @var string|array
     */
    public $serializer = 'api\modules\v1\components\Serializer';

    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'contentNegotiator' => [
                'class' => ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                    'application/xml' => Response::FORMAT_XML,
                ],
                'languages' => [
                    'en',
                    'ru',
                    'cn',
                    'tr'
                ],
            ],
            'corsFilter' => [
                'class' => Cors::class,
            ],
            'authenticator' => [
                'class' => CompositeAuth::class,
                'except' => ['options'],
                'authMethods' => [
                    [
                        'class' => HttpHeaderAuth::class,
                        'header' => 'Auth-Token',
                    ],
                ],
            ],
            'rateLimiter' => [
                'class' => RateLimiter::class,
                'errorMessage' => 'Request limit exceeded',
            ],
        ]);
    }

    public function actions()
    {
        return [
            'options' => [
                'class' => 'yii\rest\OptionsAction',
            ],
        ];
    }
}