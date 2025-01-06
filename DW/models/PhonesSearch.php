<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Phones;

/**
 * PhonesSearch represents the model behind the search form of `app\models\Phones`.
 */
class PhonesSearch extends Phones
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['phone_id', 'color_id', 'condition_id', 'ram_id', 'storage_id'], 'integer'],
            [['phone_size', 'phone_price', 'phone_battery', 'phone_pcamera', 'phone_scamera', 'phone_chip', 'phone_model', 'phone_weight', 'phone_brand', 'phone_conection'], 'safe'],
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
        $query = Phones::find();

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
            'phone_id' => $this->phone_id,
            'color_id' => $this->color_id,
            'condition_id' => $this->condition_id,
            'ram_id' => $this->ram_id,
            'storage_id' => $this->storage_id,
        ]);

        $query->andFilterWhere(['like', 'phone_size', $this->phone_size])
            ->andFilterWhere(['like', 'phone_price', $this->phone_price])
            ->andFilterWhere(['like', 'phone_battery', $this->phone_battery])
            ->andFilterWhere(['like', 'phone_pcamera', $this->phone_pcamera])
            ->andFilterWhere(['like', 'phone_scamera', $this->phone_scamera])
            ->andFilterWhere(['like', 'phone_chip', $this->phone_chip])
            ->andFilterWhere(['like', 'phone_model', $this->phone_model])
            ->andFilterWhere(['like', 'phone_weight', $this->phone_weight])
            ->andFilterWhere(['like', 'phone_brand', $this->phone_brand])
            ->andFilterWhere(['like', 'phone_conection', $this->phone_conection]);

        return $dataProvider;
    }
}
