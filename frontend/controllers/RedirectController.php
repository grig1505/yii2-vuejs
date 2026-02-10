<?php

namespace frontend\controllers;

use yii\web\Controller;

/**
 * TguserController implements the CRUD actions for Tguser model.
 */
class RedirectController extends Controller
{

    /**
     * Lists all Tguser models.
     * @return mixed
     */
    public function actionIndex($new)
    {
        return $this->redirect($new, 301);
    }
}
