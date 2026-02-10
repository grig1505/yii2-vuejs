<?php

namespace api\modules\v1\models;

class Contacts extends \common\models\Contact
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
        ];
    }
}
