<?php

namespace backend\models;

use common\models\Request;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * RequestSearch represents the model behind the search form about `common\models\Request`.
 */
class RequestSearch extends Request
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['request_id', 'user_id', 'country', 'type', 'status', 'email_confirmed', 'category_id'], 'integer'],
            [['name', 'email', 'phone', 'city', 'company', 'position', 'description'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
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
        $query = Request::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'request_id' => $this->request_id,
            'user_id' => $this->user_id,
            'country' => $this->country,
            'type' => $this->type,
            'status' => $this->status,
            'email_confirmed' => $this->email_confirmed,
            'category_id' => $this->category_id,
            'created_at' => $this->created_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'city', $this->city])
            ->andFilterWhere(['like', 'company', $this->company])
            ->andFilterWhere(['like', 'position', $this->position])
            ->andFilterWhere(['like', 'description', $this->description]);

        if (Yii::$app->user->identity->group === \common\models\User::ROLE_MANAGER) {
            $cats = array_map(function ($a) {
                return $a->category_id;
            }, Yii::$app->user->identity->getUserCategories()->all());

            if (empty($cats)) {
                $cats = [-1];
            }

            $query->andFilterWhere(['in', 'category_id', $cats]);

            if (Yii::$app->user->identity->type === \common\models\User::TYPE_NORMAL) {
                $users = \common\models\User::find()
                    ->joinWith('userCategories')
                    ->andWhere([\common\models\UserCategory::tableName() . '.manager_id' => Yii::$app->user->identity->user_id])
                    ->all();

                $users = array_map(function ($a) {
                    return $a->user_id;
                }, $users);

                if (empty($users)) {
                    $users = [-1];
                }

                $query->andFilterWhere(['in', 'user_id', $users]);
            }
        }

        return $dataProvider;
    }
}
