<?php
return [
    'bootstrap' => ['gii'],
    'modules' => [
        'gii' => [
            'class' => 'yii\gii\Module',
            'generators' => [
                'model' => [
                    'class' => 'yii\gii\generators\model\Generator',
                    'templates' => [
                        'timestamp' => '@console/templates/model/timestamp',
                    ]
                ],
                'crud' => [
                    'class' => 'yii\gii\generators\crud\Generator',
                    'templates' => [
                        'noview' => '@console/templates/crud/noview',
                    ]
                ],
            ],
        ],
    ],
];
