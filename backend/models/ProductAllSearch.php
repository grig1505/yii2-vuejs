<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ProductAll;

/**
 * ProductSearch represents the model behind the search form of `\common\models\Product`.
 */
class ProductAllSearch extends ProductAll
{
    public $categoryFilter;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'created_at', 'deleted_at', 'updated_at', 'order'], 'integer'],
            [['categoryFilter'], 'safe'],
            [['original_id', 'name', 'description', 'meta_description', 'image', 'formula', 'cas_number', 'manufacturer', 'package_json'], 'safe'],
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
        $query = ProductAll::find();
        //$query->joinWith(['prodCategories']);
        
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 100,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'product_id' => $this->product_id,
            'created_at' => $this->created_at,
            'deleted_at' => $this->deleted_at,
            'updated_at' => $this->updated_at,
            'order' => $this->order,
        ]);

      $query->andFilterWhere(['like', 'original_id', $this->original_id])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'meta_description', $this->meta_description])
            ->andFilterWhere(['like', 'image', $this->image])
            ->andFilterWhere(['like', 'formula', $this->formula])
            ->andFilterWhere(['like', 'cas_number', $this->cas_number])
            ->andFilterWhere(['like', 'manufacturer', $this->manufacturer])
            ->andFilterWhere(['like', 'category.name', $this->categoryFilter])
            ->andFilterWhere(['like', 'package_json', $this->package_json]);

        return $dataProvider;
    }
}
