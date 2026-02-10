<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\SphereAll;

/**
 * SphereEditSearch represents the model behind the search form of `\common\models\Sphere`.
 */
class SphereEditSearch extends SphereAll
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sphere_id', 'parent_id', 'level'], 'integer'], //, 'created_at', 'deleted_at', 'updated_at', 'order'
            [['original_id', 'name', 'description'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = SphereAll::find()->with('parent');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => array('pageSize' => 250),
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'sphere_id' => $this->sphere_id,
            'parent_id' => $this->parent_id,
            'level' => $this->level,
          //  'created_at' => $this->created_at,
          //  'deleted_at' => $this->deleted_at,
          //  'updated_at' => $this->updated_at,
          //  'order' => $this->order,
        ]);

        $query->andFilterWhere(['like', 'original_id', $this->original_id])
            ->andFilterWhere(['like', 'name', $this->name])
           // ->andFilterWhere(['like', 'meta_description', $this->meta_description])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
