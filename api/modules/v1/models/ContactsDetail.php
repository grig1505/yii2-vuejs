<?php

namespace api\modules\v1\models;

use Carbon\Carbon;

class ContactsDetail extends \common\models\Contact
{
    /**
     * @inheritdoc
     */
    public function fields()
    {
        return [
            'id' => 'contact_id',
            'name' => 'title',
            'city',
            'address',
            'phone',
            'phoneExt' => 'additional_number',
            'fax',
            'email',
            'latitude',
            'longitude',
            'direction'
        ];
    }
}
