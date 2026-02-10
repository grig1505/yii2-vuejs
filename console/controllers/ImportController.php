<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Class ImportController
 * @package console\controllers
 */
class ImportController extends Controller
{
    /**
     * @return int
     */
    public function actionDo()
    {
        try {
            Yii::$app->import->importGlobal();
        } catch (\Throwable $e) {
            echo $e->getMessage(), "\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }
        return ExitCode::OK;
    }

    public function actionCreate()
    {
        try {
            Yii::$app->import->queueImport('');
        } catch (\Throwable $e) {
            echo $e->getMessage(), "\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }
        return ExitCode::OK;
    }

}
