<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\forms\RequestProductShort;
use api\modules\v1\models\Request;
use api\modules\v1\models\User;
use common\models\RequestProduct;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\ServerErrorHttpException;


class RequestProductController extends Controller
{
	public function behaviors()
	{
		return ArrayHelper::merge(parent::behaviors(), [
			'authenticator' => [
				'optional' => ['support', 'create','index'],
			],
		]);
	}

	public function actionCreate()
	{

		$params = Yii::$app->request->getBodyParams();
		$form = new RequestProductShort();
		$form->load($params, '');
		if (!$form->validate()) {
			return $form;
		}
		$data = Yii::$app->request->post();
		$model = new RequestProduct();

		if (isset($data['name']) AND $data['name']) {
		$model->name = $data['name'];
		}else {
		    $model->name = '';
        }

		if (isset($data['company']) AND $data['company']) {
			$model->company = $data['company'];
		}else {
		    $model->company = '';
        }		

		if (isset($data['departament_id']) AND $data['departament_id']) {
			$model->departament_id = $data['departament_id'];
		} else {
			$model->departament_id = null;
		}
		if (isset($data['product_id']) AND $data['product_id']) {
			$model->product_id = $data['product_id'];
		} else {
			$model->product_id = null;
		}

		if (isset($data['subject']) AND $data['subject']) {
			$model->subject = $data['subject'];
		}else {
		    $model->subject = '';
        }	

		if (isset($data['phone']) AND $data['phone']) {
			$model->phone = $data['phone'];
		}else {
		    $model->phone = '';
        }

		if (isset($data['city']) AND $data['city']) {
			$model->city = $data['city'];
		}else {
		    $model->city = '';
        }
 
		$model->email = $data['email'];
		if (isset($data['office'])) {
		    $model->office = $data['office'];
        } else {
		    $model->office = 'Не указан';
        }
		$model->load($form->attributes, '');
		$model->status = 0;
		$transaction = Yii::$app->db->beginTransaction();
		try {
			if ($model->save()) {
				$transaction->commit();
				$data = Yii::$app->request->post();

			//	if ($data AND $data['name'] AND $data['phone']) {

					$content = isset($data['nazvanie_zayvki'])!=''?"<p>Новая заявка: ".$data['nazvanie_zayvki']."</p>":'';
					$content .= "<p>Дата и время: " . date("d-m-Y H:i:s", strtotime('+3 hours')) . "</p>";
					$content .= isset($data['name'])!=''?"<p>Контактное лицо: <b>{$data['name']}</b></p>":'';
					$content .= isset($data['company'])!=''?"<p>Компания/ИНН: <b>{$data['company']}</b></p>":'';
					$content .= isset($data['subject'])!=''?"<p>Тема: <b>{$data['subject']}</b></p>":'';
					$content .= isset($data['city'])!=''?"<p>Город: <b>{$data['city']}</b></p>":'';
					$content .= isset($data['office'])!=''?"<p>Ближайший офис: <b>{$data['office']}</b></p>":'';
					$content .= isset($data['phone'])!=''?"<p>Телефон: <b><a href='tel:+{$data['phone']}'>+{$data['phone']}</a></b></p>":'';
					$content .= isset($data['email'])!=''?"<p>E-mail: <b>{$data['email']}</b></p>":'';
					//$content .= "<p>Сообщение:</p>";
					$content .= "<p>Сообщение: <b>{$data['message']}</p>";

					if (isset($data['category_id']) AND $data['category_id'] !== 'undefined') {
						$managers = User::find()
						->joinWith('userCategories')
						->andWhere([User::tableName() . '.type' => User::TYPE_MAIN])
						->andWhere([\common\models\UserCategory::tableName() . '.category_id' => $data['category_id']])
						->all();
					}else{
						$managers = '';
					}


					$res = $this->sendRequestEmail($managers, $data, $content);

					if ($res) {
						return ["success" => true];
					}
			//	}
				Yii::warning($data, 'mailer');
				throw new ServerErrorHttpException("Failed to send mail");
			} else {
				$transaction->rollBack();
			}
		} catch (\Exception $e) {
			$transaction->rollBack();
			throw $e;
		}
	}

	public function sendRequestEmail($managers, $data, $content)
	{
		$emails = Yii::$app->params['feedback-emails'];

         /*switch ($data['office']) {
            case 'МОСКВА':
            case 'ДЗЕРЖИНСК':
                $emails[] = 'kz@mail.com';
                break;
            case 'КАЗАНЬ':
                $emails[] = 'kz@mail.com';
                break;
            case 'РОСТОВ-НА-ДОНУ':
            case 'КРАСНОДАР':
                $emails[] = 'kz@mail.com';
                break;
            case 'ЕКАТЕРИНБУРГ':
                $emails[] = 'kz@mail.com';
                break;
            case 'НОВОСИБИРСК':
            case 'ВЛАДИВОСТОК':
                $emails[] = 'kz@mail.com';
                break;
            case 'МИНСК':
                $emails[] = 'kz@mail.com';
                break;
            case 'АЛМАТЫ':
                $emails[] = 'kz@mail.com';
                break;
            case 'КИЕВ':
                $emails[] = 'kz@mail.com';
				break;
			case 'ТАШКЕНТ':
				$emails[] = 'kz@mail.com';
				break;	
			case 'САНКТ-ПЕТЕРБУРГ':
				$emails[] = 'kz@mail.com';
				break;	
        } */

		if (!empty($managers)) {
			foreach ($managers as $manager) {
				$emails[] = $manager->email;
			}
		}

		$result = false;
		Yii::warning($emails, 'mailer');
		$email_zakaz = Yii::$app->params['zakazEmail'];
		$namecompany = Yii::$app->params['nameLogo'];
		foreach ($emails as $email) {
			$res = Yii::$app
				->mailer
				->compose()
				->setFrom([ $email_zakaz => $namecompany])
				->setTo($email)
				->setSubject("Запрос с сайта {$namecompany} - {$data['nazvanie_zayvki']}") //"Запрос с сайта  - {$data['subject']} - {$data['name']}"
				->setHtmlBody($content)
				->send();
			if (!$res) {
				Yii::error('Unable to send mail to ' . $email, 'mailer');
			}
			$result |= $res;
		}

		return $result;
	}


}