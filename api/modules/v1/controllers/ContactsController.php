<?php

namespace api\modules\v1\controllers;

use api\modules\v1\components\Controller;
use api\modules\v1\models\Contacts;
use api\modules\v1\models\ContactsDetail;
use common\validators\PhoneValidator;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;

class ContactsController extends Controller {
    public function behaviors() {
        return ArrayHelper::merge(parent::behaviors(), [
            'authenticator' => [
                'optional' => ['index', 'view'],
            ],
        ]);
    }

    public function actionIndex() {
        return $this->_groupContacts(Contacts::find()
                ->joinWith(['translation' => function (ActiveQuery $query) {
                    /** @var ActiveRecord $modelClass */
                    $modelClass = $query->modelClass;
                    return $query->andFilterWhere([$modelClass::tableName() . '.[[active]]' => 1]);
                }])
                ->multilingual()
                ->all());
    }

    protected function _groupContacts($contacts) {
        $mapped = [];
        foreach ($contacts as $contact) {
            $mapped[$contact->city][] = [
                'id' => $contact->contact_id,
                'city' => $contact->city,
                'name' => $contact->title,
                'address' => $contact->address,
                'phone' => $this->_getFormattedPhone($contact->phone),
                'phoneExt' => $contact->additional_number,
                'fax' => $this->_getFormattedPhone($contact->fax),
                'email' => $contact->email,
                'latitude' => $contact->latitude,
                'longitude' => $contact->longitude,
                //'drivingDirections' => $contact->getImageUrl(),
                'drivingDirections' => $contact->direction,
                'active' => $contact->active,
            ]; 
        }
        return $mapped;
    }

    protected function _getFormattedPhone($phone) {
        if ($phone) {
            $pUtil = \libphonenumber\PhoneNumberUtil::getInstance();
            foreach ((new PhoneValidator)->countries as $country) {
                $phoneNumber = $pUtil->parse($phone, $country);
                if ($pUtil->isValidNumberForRegion($phoneNumber, $country)) {
                    $result = true;
                    break;
                }
            }
            $number = explode(" ", str_replace("-", " ", $pUtil->format($phoneNumber, 1)));
            if (strlen($number[1]) <= 3) {
                $number[1] = "(" . $number[1] . ")";
            }
            $number = implode(" ", $number);
        } else {
            $number = null;
        }
        return $number;
    }
    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $model;
    }

    protected function findModel($id)
    {
        $model = ContactsDetail::find()
            ->multilingual()
            ->andWhere(['contact_id' => $id])
            ->one();
        if (!isset($model) || !($model->active)) {
            throw new NotFoundHttpException(\Yii::t('api', 'Contact not found'));
        }
        return $model;
    }
}
