<?php

namespace api\modules\v1\models\search;

use api\modules\v1\models\Publication;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;

/**
 * Class PublicationSearch
 */
class PublicationSearch extends Model
{
    /**
     * @param $params
     * @return $this|ActiveDataProvider
     */
    public function search($params)
    {
        $this->load($params, '');
        if (!$this->validate()) {
            return $this;
        }
        if (!empty($params['order']))
            $order = SORT_DESC;
        else
            $order = SORT_ASC;
        $query = Publication::find()
                ->joinWith(['translation' => function (ActiveQuery $query) {
                    /** @var ActiveRecord $modelClass */
                    $modelClass = $query->modelClass;
                    return $query->andFilterWhere([$modelClass::tableName() . '.[[active]]' => 1]);
                }])
;
        return new ActiveDataProvider([
            'query' => $query,
            'sort'=> ['defaultOrder' => ['created_at' => $order]]
        ]);
    }
}
