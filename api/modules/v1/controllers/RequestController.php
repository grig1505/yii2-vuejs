<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\Request;
use api\modules\v1\forms\RequestShort;
use api\modules\v1\forms\Support;
use Yii;
use yii\helpers\ArrayHelper;

class RequestController extends Controller
{
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['support', 'feedback'],
            ],
        ]);
    }

    public function actionCreate()
    {
        $params = Yii::$app->request->getBodyParams();
        $form = new RequestShort();
        $form->load($params, '');
        if (!$form->validate()) {
            return $form;
        }
        $model = new Request();
        $data = Yii::$app->user->identity->attributes;
        unset($data["created_at"]);
        $model->load($data, '');
        $model->load($form->attributes, '');
        $model->status = 0;
        if (empty($model->position))
            $model->position = '---';
        if (!$model->validate()) {
            return $model;
        }
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                $transaction->commit();
            } else {
                $transaction->rollBack();
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function actionSupport()
    {
        $params = Yii::$app->request->getBodyParams();
        $form = new Support();
        $form->load($params, '');
        if (!$form->validate()) {
            return $form;
        }

        $model = new Request();
        $model->load($form->attributes, '');
        $model->status = 0;
        $model->type = Request::TYPE_SITE_SUPPORT;
        if (!$model->validate()) {
            return $model;
        }
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                $transaction->commit();
            } else {
                $transaction->rollBack();
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * @return array
     */
    public function actionFeedback()
    {
        $form = Yii::$app->request->post();
        if (!empty($form['name'] ) && !empty($form['message'])) {
            $content = "<p>".$form['nazvanie_zayvki'].":</p> <p>Контактное лицо: " . $form['name'] . "</p> <p>Телефон: " . $form['phone'] . "</p> <p>Сообщение: " . $form['message'] . "</p>";
            return $this->sendFeedbackMessage($content);
        }

        return ['error' => 'Не заполнены все поля'];
    }

    public function sendFeedbackMessage($content)
    {
        $emails = Yii::$app->params['feedback-emails'];
        $email_feedback = Yii::$app->params['feedbackEmail'];
        $namecompany = Yii::$app->params['nameLogo'];
        $errors = [];
        foreach ($emails as $email) {
            $res = Yii::$app
                ->mailer
                ->compose()
                ->setFrom([ $email_feedback => $namecompany])
                ->setTo($email)
                ->setSubject("Отзыв из формы обратной связи")
                ->setHtmlBody($content)
                ->send();
            if (!$res) {
                $errors[] = $email;
                Yii::error('Unable to send mail to ' . $email, 'mailer');
            }
        }

        if (count($emails) === count($errors)) {
            return ['error' => 'Ни одна отправка на прошла'];
        }

        return [
            'success' => 'Сообщение отправлено',
            'failedMails' => count($errors) > 0 ? implode(',', $errors) : 0,
        ];
    }
}