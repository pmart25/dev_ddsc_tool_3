<?php

namespace common\models\gii;

use Yii;
use common\models\AnswerGroup;


/**
 * This is the model class for table "questionnaires_has_status".
 *
 * @property int $id
 * @property int $questionnaire_id
 * @property int $company_id
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 */
class QuestionnairesHasStatus extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'questionnaires_has_status';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['questionnaire_id', 'company_id', 'status'], 'required'],
            [['questionnaire_id', 'company_id', 'status'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'questionnaire_id' => Yii::t('app', 'Questionnaire ID'),
            'company_id' => Yii::t('app', 'Company ID'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }


  /*
   * from Questionnaires 
    
    const STATUS_OUTSTANDING = 1;
    const STATUS_IN_WORK = 2;
    const STATUS_FINISHED = 3;
   
   * 
   * 
   */


  /**
     * Saves given answer data. Previous Answers are deleted if answer field is not archived
     *
     * @param int $groupId
     * @param int $questionnaireId
     * @param array $answers
     * @param bool $isDefault
     *
     * @return null|Answer[]
     * @throws \yii\db\Exception
     */
    public static function saveStatus( int  $questionnaireId, $status )
    {
        // Begin with transaction
        

        
       if ($questionnaireStatus = self::find()->where([ 'questionnaire_id' =>  $questionnaireId, 'company_id' =>  Yii::$app->session->get('companyId') ] )->one())
       {
      
        $questionnaireStatus->status = $status;
     
        

       } else {
      
        $questionnaireStatus = new QuestionnairesHasStatus;
        $questionnaireStatus->questionnaire_id = $questionnaireId;
        $questionnaireStatus->company_id = Yii::$app->session->get('companyId');
        $questionnaireStatus->status = $status;
      

       }

       if($questionnaireStatus->save())
       {
        //Yii::info ("status saved");
       }

 



        if (!empty($errors)) {
            $transaction->rollBack();
            return null;
        }


       
        return $status;
    }

    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStatus($company_id)
    {
        return $this->hasOne(QuestionnairesHasStatus::className(), ['company_id' => $company_id]);
    }
}
