<?php

namespace backend\models;

use common\models\User;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ClientSearch represents the model behind the search form of `common\models\User`.
 */
class ClientSearch extends User
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'country', 'group', 'type', 'status' /*, 'created_at', 'updated_at'*/], 'integer'],
            [['auth_key', 'password_hash', 'password_reset_token', 'email', 'name', 'phone', 'company', 'city', 'category_id'], 'safe'],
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
        $query = User::find()->joinWith('userCategories', true);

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
            'user_id' => $this->user_id,
            'country' => $this->country,
            'group' => $this->group,
            'type' => $this->type,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'company', $this->company])
            ->andFilterWhere(['like', 'city', $this->city])
            ->andFilterWhere(['group' => \common\models\User::ROLE_USER]);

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

                $query->andFilterWhere(['in', \common\models\User::tableName() . '.user_id', $users]);
            }

            //$query->andFilterWhere(['group' => \common\models\User::ROLE_RESTAURANT_OPERATOR]);
            //$query->andFilterWhere(['restaurant_id' => Yii::$app->user->identity->restaurant_id]);
            $query->groupBy(['user_id']);
        }

        return $dataProvider;
    }
}
