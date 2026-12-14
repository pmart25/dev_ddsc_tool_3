<?php
declare(strict_types=1);

namespace common\models;

use common\models\gii\UsersHasCompanies;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class CompanySearch extends Company
{
    public string $accounts = '';
    public string $address = '';

    public function rules(): array
    {
        return [
            [['name', 'accounts', 'address'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search($params): ActiveDataProvider
    {
        $query = Company::find()
            ->alias('c')
            ->joinWith(['industry i']);

        if (\Yii::$app->user->can('restrictedadmin'))
        {
            $query->leftJoin(UsersHasCompanies::tableName() . ' uhc', 'uhc.company_id = c.id');

            $query->andFilterWhere(['uhc.user_id' => \Yii::$app->user->id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
     
            
            'pagination' => [
                'pageSize' => 20
            ]
            
       
        ]);

        if (!$this->load($params) || !$this->validate()) {
            return $dataProvider;
        }

        if ($this->name)
        {
            $query->andFilterWhere(['like', 'c.name', $this->name]);
        }

        if ($this->accounts)
        {
            $query->joinWith(['users u']);
            $query->andFilterWhere(['u.username' => WflSimpleCryptography::generateHash(trim(strtolower($this->accounts)))]);
        }

        if ($this->address)
        {
            $query->andFilterWhere(['OR', ['like', 'c.street', $this->address], ['like', 'c.street_number', $this->address], ['like', 'c.zip_code', $this->address], ['like', 'c.city', $this->address]]);
        }

        return $dataProvider;
    }
}
