<?php
declare(strict_types=1);

namespace common\models;


use common\modules\WflSimpleCryptography\behaviors\CryptographicKeyBehavior;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\data\SqlDataProvider;
use yii\data\ArrayDataProvider;
use Yii;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\UsersHasCompanies;



class UserSearch extends User
{
  
    public $lastname;
    public $globalSearch;
    public $email;
    public function rules(): array
    {
        return [
            [['lastname', 'email',  'created_at', 'globalSearch' ], 'safe'],
        ];
    }


        /**
     * In this example we keep this special property to know if columns should be 
     * filtered or not. See search() method below.
     */
    private $_filtered = false;

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search($params): ArrayDataProvider
    {

        if ($this->load($params) || $this->validate()) {
            $this->_filtered = true;
            
        } 

        $dataProvider = new ArrayDataProvider([
            'allModels' => $this->getData(),
            
            'sort' => [
                'attributes' => ['id', 'lastname', 'email',  'created_at'],
                'defaultOrder' => [
                    'lastname' => SORT_ASC,
                    
                ]
            ],
            'pagination' => [
                'pageSize' => 10
            ]
        ]);
       
        
        

        
       
          
        
        return $dataProvider; 
        

        

        
    }


       /**
     * Here we are preparing the data source and applying the filters
     * if _filtered property is set to true.
     */
    private function getData()
    {
       

     // Table contents based on role
     if (Yii::$app->user->can('superadmin')  && !(( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))) ) {
        // Superadmin can see all other superadmins (except himself) and admins
      
        $data1 = User::getAllSuperadminIds();
        $sa_ids = array_column($data1, "user_id");
        $data = User::find()->where([ "id" => $sa_ids ])->all();

    } else {
       
        $companyId = Yii::$app->session->get('companyId');
        if (is_null($companyId)) {
            $companyId = 0;
        }
        
        $data = User::findAllUsersByCompanyId($companyId);
    }



        $lower_data = [];
        $output_data = [];
        $o_data = [];
        foreach ($data as $key => $query) {

          
         
            $query->firstname = $query->getDecryptedFirstname(); 
            $query->lastname = $query->getDecryptedLastname(); 
            $query->email = $query->getDecryptedEmail(); 

            $lower_data[$key]['id'] = $query->id;

            if (!is_bool($query->firstname)){
                $lower_data[$key]['firstname'] = strtolower($query->firstname);
            }

            if (!is_bool($query->lastname)){
                $lower_data[$key]['lastname'] = strtolower($query->lastname);
            }
        
            $lower_data[$key]['email'] = strtolower($query->email);
            
            
            $o_data[$key]['id'] = $query->id;
            $o_data[$key]['firstname'] = $query->firstname;
            $o_data[$key]['lastname'] = $query->lastname; 
            $o_data[$key]['email'] = $query->email;
            $o_data[$key]['created_at'] = $query->created_at;   
          }
   
       
        
       

        if ($this->_filtered) {
            $data = array_filter($data, function ($value) {
                $conditions = [true];
                if (!empty($this->lastname)) {
                    $conditions[] = strpos(strtolower($value['lastname']),  strtolower($this->lastname)) !== false;
                }
                if (!empty($this->email)) {
                    $conditions[] = strpos(strtolower($value['email']), strtolower($this->email)) !== false;
                }
                if (!empty($this->created_at)) {
                    $conditions[] = strpos(strtolower($value['created_at']), strtolower($this->created_at)) !== false;
                }
                return array_product($conditions);
            });
        }


    

        return $data;
    }

    public function getDataExt()
    {
        
   
        
        $this->_filtered = true; 
        
        if ($this->getData() != FALSE){
        $dataProvider = new ArrayDataProvider([
            'allModels' => $this->getData(),
            
            'sort' => [
                'attributes' => ['id', 'lastname', 'email'],
                'defaultOrder' => [
                    'lastname' => SORT_ASC,
                    
                ]
            ],
            'pagination' => [
                'pageSize' => 10
            ]
        ]);
        return $dataProvider->getModels();
       } else {
         return false;  
       }

    }    



    public function search1($params)
    {


        $companyId = Yii::$app->session->get('companyId');
        
        $userEx = User::findUsersByCompanyId($companyId);
     

        $query = User::find()
        ->alias('u')
        ->innerJoin(
            CompaniesHasUsers::tableName() . ' cu',
            'cu.user_id = u.id'
        )
        ->where([
            'AND',
            [ '=', 'cu.company_id', $companyId ],
            [ '=', 'u.status', User::STATUS_ACTIVE ]
        ])
        ->all();

  

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        
        

        if (!$this->load($params) || !$this->validate()) {
            return $dataProvider;
        } 
        
        //$query->orFilterWhere(['like', 'lastname', WflSimpleCryptography::generateHash(trim(strtolower($this->globalSearch)))]);
        $query->andFilterWhere([ 'id'=> $this->id  ]);
       
        $models1 = $query;



        foreach ($models1 as $model1) {

           $model1->firstname = $model1->getDecryptedFirstname(); 
           $model1->lastname = $model1->getDecryptedLastname(); 



        }
  
        return $models1; 

    }


    public function searchADProvider($params) // : ActiveDataProvider
    {

        $userEx = User::findIdentity($this->id);
       


        $companyId = Yii::$app->session->get('companyId');
        
        $query = User::find()->alias('u')
        ->innerJoin(
            CompaniesHasUsers::tableName() . ' cu',
            'cu.user_id = u.id'
        )
        ->where([
            'AND',
            [ '=', 'cu.company_id', $companyId ],
            [ '=', 'u.status', User::STATUS_ACTIVE ]
        ])
        ->all();


 

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        
        

        if (!$this->load($params) || !$this->validate()) {
            return $dataProvider;
        } 
        
        //$query->orFilterWhere(['like', 'lastname', WflSimpleCryptography::generateHash(trim(strtolower($this->globalSearch)))]);
        //$query->andFilterWhere([ 'lastname'=> $this->lastname  ]);
        //$query->andFilterWhere([ 'email'=> $this->email  ]);
      
        //return $dataProvider; 
        
        $model1 = $dataProvider->getModels();

        foreach ($models1 as $model1) {

            $model1->firstname = $model1->getDecryptedFirstname(); 
            $model1->lastname = $model1->getDecryptedLastname(); 
 
 
 
         }

         return $model1;
        

        
    }



    public function getCompanyUsers() {
           


        $companyId = Yii::$app->session->get('companyId');
        $CompanyUsers = User::findUsersByCompanyId($companyId);

        foreach ($CompanyUsers as $CompanyUser) {

            $CompanyUser->firstname = $CompanyUser->getDecryptedFirstname(); 
            $CompanyUser->lastname = $CompanyUser->getDecryptedLastname(); 
            $CompanyUser->email = $CompanyUser->getDecryptedEmail(); 
 
 
 
         }

         return $CompanyUsers;
      
    }




}
