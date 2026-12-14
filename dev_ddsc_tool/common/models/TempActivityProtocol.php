<?php

namespace common\models;


use Yii;
use yii\helpers\ArrayHelper;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\ActivityProtocols as giiActivityProtocols;
use common\models\gii\ActivityProtocolFields;
use common\models\gii\ActivityProtocols;
use common\models\Answer;
use common\models\User;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use yii\helpers\VarDumper;



/**
 * This is the model class for table "temp_activity_protocol".
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $questionnaire_id
 * @property string|null $questionnaire_title
 * @property string|null $question_id
 * @property string|null $question_title
 * @property string|null $answer_id
 * @property string|null $answer_value
 * @property string|null $user_first_name
 * @property string|null $user_last_name
 * @property string|null $cryptographic_key_answer_value
 * @property string|null $cryptographic_key_user_first_name
 * @property string|null $cryptographic_key_user_last_name
 * @property string $created_at
 */
class TempActivityProtocol extends \yii\db\ActiveRecord
{

    const PROTOCOL_UPDATE = 1;
    const PROTOCOL_START = 2;
    const PROTOCOL_FINISHED = 3;

    const TEMPLATE_NEW_ANSWER = 1;
    const TEMPLATE_NEW_ANSWER_QUESTIONNAIRE = 2;
    const TEMPLATE_DELETE_ANSWER_QUESTIONNAIRE = 3;
    
    
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'temp_activity_protocol';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at'], 'safe'],
            [['questionnaire_id', 'questionnaire_title', 'question_id', 'question_title', 'answer_id', 'answer_value', 'user_first_name', 'user_last_name', 'cryptographic_key_answer_value', 'cryptographic_key_user_first_name', 'cryptographic_key_user_last_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'questionnaire_id' => 'Questionnaire ID',
            'questionnaire_title' => 'Questionnaire Title',
            'question_id' => 'Question ID',
            'question_title' => 'Question Title',
            'answer_id' => 'Answer ID',
            'answer_value' => 'Answer Value',
            'user_first_name' => 'User First Name',
            'user_last_name' => 'User Last Name',
            'cryptographic_key_answer_value' => 'Criptographic Key Answer Value',
            'cryptographic_key_user_first_name' => 'Criptographic Key User First Name',
            'cryptographic_key_user_last_name' => 'Criptographic Key User Last Name',
            'created_at' => 'Created At',
        ];
    }

   public static function deleteAllProtocolOfCompany ($companyId) {




   }



    /**
     * @param int $questionnaireId
     * @param int $companyId
     *
     * @return array
     * @throws \yii\base\InvalidConfigException
     */
    public static function findQuestionnaireProtocolByCompany(int $questionnaireId, int $companyId) : array
    {
        // Load protocol entries
        /*
        $protocolEntries = self::find()
            ->innerJoin(
                CompaniesHasUsers::tableName(),
                CompaniesHasUsers::tableName().'.user_id = '.self::tableName().'.user_id'
            )
            ->joinWith([ 'activityProtocolFields apf', 'template at' ], true, 'INNER JOIN')
            ->where([
                'AND',
                [ '=', 'apf.field_name', 'questionnaireId' ],
                [ '=', 'apf.field_value', $questionnaireId ],
                [ '=', CompaniesHasUsers::tableName().'.company_id', $companyId ]
            ])
            ->orderBy([self::tableName().'.created_at' => SORT_DESC])
            ->groupBy(self::tableName().'.id')
            ->asArray()
            ->all();
        */    

        $protocolEntries = self::find()
        ->innerJoin(
            Answer::tableName(),
            Answer::tableName().'.user_id = '.self::tableName().'.user_id'
        )
        /*
        

        ->innerJoin(
            Answer::tableName(),
            Answer::tableName().'.id = '.self::tableName().'.answer_id'
        )*/
        ->where([
            'AND',
            [ '=', Answer::tableName().'.questionnaire_id', $questionnaireId ],
            //[ '=', 'answer_id', Answer::tableName().'id' ]
            [ '=', Answer::tableName().'.company_id', $companyId ]
            //get the company_Id of answer id 
        ])
        ->orderBy([self::tableName().'.created_at' => SORT_DESC])
        ->groupBy(self::tableName().'.id')
        ->asArray()
        ->all();


        //{{userFirstname}} {{userLastname}} hat {{questionTitle}} beantwortet mit: <span class="history-record-answer">{{answerValue}}</span>

        // Check if there are any entries
        if (!is_array($protocolEntries) || empty($protocolEntries)) {
            return [];
        }

        // Prepare protocol
        $parsedProtocol = [];

        // Begin with the placeholders
        foreach ($protocolEntries as $entry) {
            
            $template = ArrayHelper::getValue($entry, 'template.template');
            //$fields = ArrayHelper::getValue($entry, 'activityProtocolFields');

            /*
            $entry['question_title'];
            $entry['cryptographic_key_answer_value'];
            $entry['cryptographic_key_user_first_name'];
            $entry['cryptographic_key_user_last_name'];
            */

            $questionTitle =  $entry['question_title']; 

            if (empty($entry['user_first_name'])) {

                Yii::info("new method");
                if ($user = User::find()->where([ 'id' => $entry['user_id'] ])->one())
                {
                    $userFirstName = WflSimpleCryptography::decryptData($user->firstname, $user->cryptographic_key);
                    $userLastName = WflSimpleCryptography::decryptData($user->lastname, $user->cryptographic_key);
                    $userRole = $user->getFirstRoleAsString();
                
                    if ( strcmp($userRole,'admin') === 0)
                       {
                        $userLastName = $userLastName . " -  " .$userRole. " -  ";
                       } 
                } else {
                    $userFirstName = "-user_id: ".$entry['user_id'];
                    $userLastName = " User Deleted - ";

                }

                //$role = $user->getFirstRole();
                //$userLastName = $userLastName . " - user role: ".$role[0]." - user id: ".$user->id;


            }else {
                Yii::info("old method");
                $userFirstName = WflSimpleCryptography::decryptData($entry['user_first_name'], $entry['cryptographic_key_user_first_name']); 
                $userLastName = WflSimpleCryptography::decryptData($entry['user_last_name'], $entry['cryptographic_key_user_last_name']); 
                
                
            }

            $answerValue = WflSimpleCryptography::decryptData($entry['answer_value'], $entry['cryptographic_key_answer_value']); 
            $questionTitle = $entry['question_title'];

            /*
            if (is_array($fields) && !empty($fields)) {
                foreach ($fields as $field) {
                    $key = $field['field_name'];
                    $value = $field['field_value'];

                    // Decrypt value
                    if (!empty($field['cryptographic_key'])) {
                        $value = WflSimpleCryptography::decryptData($value, $field['cryptographic_key']);
                    }

                    // Place text
                    $template = str_replace("{{{$key}}}", $value, $template);
                }
            
            
           }
           */

           $template = 'entry id: '.$entry['id'].' - '.$userFirstName.' '.$userLastName.' hat '.$questionTitle.' beantwortet mit: <span class="history-record-answer">'.$answerValue.'</span>';

            // Use date and time for associative array
            $parsedProtocol[] = [
                'content' => $template,
                'date' => Yii::$app->formatter->asDate($entry['created_at']),
                'time' => Yii::$app->formatter->asTime($entry['created_at'])
            ];
        }

        return $parsedProtocol;
    }



    /**
     * @param int $answerId
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function createAnswerProtocol(int $answerId) : bool
    {
        
        
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            return false;
        }
        

        // Load answer

        Yii::info("tempActivityProtocol - createAnswerProtocol!");
        $answer = Answer::find()->where([ 'id' => $answerId ])
                                ->with(['questionnaire', 'answerField.answerGroup.question'])
                                ->asArray()
                                ->one();

        // Couldn't find answer
        if (!$answer) {
            Yii::warning("Could not write answer protocol. Answer with ID {$answerId} not found.");
            return false;
        }

        // Separate answer field, group, question and questionnaire
        $answerField = ArrayHelper::getValue($answer, 'answerField');
        $answerGroup = ArrayHelper::getValue($answerField, 'answerGroup');
        $question = ArrayHelper::getValue($answerGroup, 'question');
        $questionnaire = ArrayHelper::getValue($answer, 'questionnaire');

        // Prepare answer value for protocol
        switch (ArrayHelper::getValue($answerGroup, 'answer_type')) {
            case AnswerGroup::ANSWER_TYPE_TEXT:
                $answerValue = ArrayHelper::getValue($answer, 'value');
                break;

            case AnswerGroup::ANSWER_TYPE_DROPDOWN:
            case AnswerGroup::ANSWER_TYPE_RADIO:
            case AnswerGroup::ANSWER_TYPE_CHECKBOX:
                $answerValue = ArrayHelper::getValue($answerField, 'title');
                break;

            default:
                return false;
        }

        // Create protocol entry

        /*
        return self::saveProtocolFields([
            'questionnaire_id'    => [ ArrayHelper::getValue($questionnaire, 'id') ],
            'questionnaire_title' => [ ArrayHelper::getValue($questionnaire, 'title') ],
            'question_id'         => [ ArrayHelper::getValue($question, 'id') ],
            'question_title'     =>  [ ArrayHelper::getValue($question, 'title') ],
            'answer_id'     =>       [ $answerId ],
            'answer_value'     =>    [ $answerValue ],
            'user_first_name'     => [ $user->getDecryptedFirstname()],
            'user_last_name'     =>  [ $user->getDecryptedLastname()]
        ]);
      */

      $protocolFields = ([
            'questionnaire_id'    => [ ArrayHelper::getValue($questionnaire, 'id') ],
            'questionnaire_title' => [ ArrayHelper::getValue($questionnaire, 'title') ],
            'question_id'         => [ ArrayHelper::getValue($question, 'id') ],
            'question_title'     =>  [ ArrayHelper::getValue($question, 'title') ],
            'answer_id'     =>       [ $answerId ],
            'answer_value'     =>    [ $answerValue ],
            'user_first_name'     => [ $user->getDecryptedFirstname()],
            'user_last_name'     =>  [ $user->getDecryptedLastname()]
        ]);

        Yii::info("ready for save tempActivityProtocol - createAnswerProtocol!");

        try {

    
            $tempActivityProtocol = new self();
            $tempActivityProtocol->user_id = Yii::$app->user->id;
            $tempActivityProtocol->questionnaire_id = $questionnaire['id'];
            $tempActivityProtocol->questionnaire_title = $questionnaire['title'];
            $tempActivityProtocol->question_id = $question['id'];
            $tempActivityProtocol->question_title = $question['title'];
            $tempActivityProtocol->answer_id = $answerId;

            // Encrypt value
            
            //$tempActivityProtocol->answer_value = $protocolFields['answer_value']; 

            $answer_value = $protocolFields['answer_value'];

            //VarDumper::dump($answer_value );
            //Yii::info(VarDumper::export($answer_value ));
            $tempActivityProtocol->cryptographic_key_answer_value = WflSimpleCryptography::generateRandomString();
            $tempActivityProtocol->answer_value = WflSimpleCryptography::encryptData( $answerValue , $tempActivityProtocol->cryptographic_key_answer_value);
            
            //$tempActivityProtocol->user_first_name = $protocolFields['user_first_name'];
            //$answer_value = $protocolFields['user_first_name'];
            //$tempActivityProtocol->cryptographic_key_user_first_name = WflSimpleCryptography::generateRandomString();
            //$tempActivityProtocol->user_first_name = WflSimpleCryptography::encryptData($user->getDecryptedFirstname() , $tempActivityProtocol->cryptographic_key_user_first_name);
            $tempActivityProtocol->cryptographic_key_user_first_name = "";
            $tempActivityProtocol->user_first_name = "";


            //$tempActivityProtocol->user_last_name = $protocolFields['user_last_name'];
            //$answer_value = $protocolFields['user_last_name'];        
            //$tempActivityProtocol->cryptographic_key_user_last_name = WflSimpleCryptography::generateRandomString();
            //$tempActivityProtocol->user_last_name = WflSimpleCryptography::encryptData($user->getDecryptedLastname() , $tempActivityProtocol->cryptographic_key_user_last_name);
            $tempActivityProtocol->cryptographic_key_user_last_name = "";
            $tempActivityProtocol->user_last_name = "";

            $tempActivityProtocol->save(false);
         
        } catch (\Exception $e) {
            // Log
            Yii::error($e->getMessage());
        }    

        Yii::info("saved tempActivityProtocol - createAnswerProtocol!");
        return 1;


    }


     /**
     * Save protocol entry
     *
     * @param int $activityType
     * @param int $templateId
     * @param array $protocolFields
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    private static function saveProtocolFields( array $protocolFields) : bool
    {
        // Start with a transaction

        //VarDumper::dump($protocolFields);
        //Yii::info(VarDumper::export($protocolFields));
        //$transaction = Yii::$app->db->beginTransaction();

        // Create new protocol entry
      
        $tempActivityProtocol = new self();
        $tempActivityProtocol->user_id = Yii::$app->user->id;
        $tempActivityProtocol->questionnaire_id = $protocolFields['questionnaire_id'];
        $tempActivityProtocol->questionnaire_title = $protocolFields['questionnaire_title'];
        $tempActivityProtocol->question_id = $protocolFields['question_id'];
        $tempActivityProtocol->question_title = $protocolFields['question_title'];
        $tempActivityProtocol->answer_id = $protocolFields['answer_id'];

        // Encrypt value
        
        //$tempActivityProtocol->answer_value = $protocolFields['answer_value']; 

        $answer_value = $protocolFields['answer_value'];

        //VarDumper::dump($answer_value );
        //Yii::info(VarDumper::export($answer_value ));
        $tempActivityProtocol->cryptographic_key_answer_value = WflSimpleCryptography::generateRandomString();
        $tempActivityProtocol->answer_value = WflSimpleCryptography::encryptData($answer_value[0] , $tempActivityProtocol->cryptographic_key_answer_value);
        
        //$tempActivityProtocol->user_first_name = $protocolFields['user_first_name'];
        $answer_value = $protocolFields['user_first_name'];
        $tempActivityProtocol->cryptographic_key_user_first_name = WflSimpleCryptography::generateRandomString();
        $tempActivityProtocol->user_first_name = WflSimpleCryptography::encryptData($answer_value[0] , $tempActivityProtocol->cryptographic_key_user_first_name);

        //$tempActivityProtocol->user_last_name = $protocolFields['user_last_name'];
        $answer_value = $protocolFields['user_last_name'];        
        $tempActivityProtocol->cryptographic_key_user_last_name = WflSimpleCryptography::generateRandomString();
        $tempActivityProtocol->user_last_name = WflSimpleCryptography::encryptData($answer_value[0] , $tempActivityProtocol->cryptographic_key_user_last_name);

        $tempActivityProtocol->save();
        //$tempActivityProtocol->activity_type = $activityType;
        //$tempActivityProtocol->template_id = $templateId;

        // Catch exceptions
        try {
            // Try to save the entry
                    //VarDumper::dump($protocolFields);
        //Yii::info(VarDumper::export($protocolFields));
        //$transaction = Yii::$app->db->beginTransaction();

            // Create new protocol entry
            $tempActivityProtocol = new self();
            $tempActivityProtocol->user_id = Yii::$app->user->id;
            $tempActivityProtocol->questionnaire_id = $protocolFields['questionnaire_id'];
            $tempActivityProtocol->questionnaire_title = $protocolFields['questionnaire_title'];
            $tempActivityProtocol->question_id = $protocolFields['question_id'];
            $tempActivityProtocol->question_title = $protocolFields['question_title'];
            $tempActivityProtocol->answer_id = $protocolFields['answer_id'];

            // Encrypt value
            
            //$tempActivityProtocol->answer_value = $protocolFields['answer_value']; 

            $answer_value = $protocolFields['answer_value'];

            //VarDumper::dump($answer_value );
            //Yii::info(VarDumper::export($answer_value ));
            $tempActivityProtocol->cryptographic_key_answer_value = WflSimpleCryptography::generateRandomString();
            $tempActivityProtocol->answer_value = WflSimpleCryptography::encryptData($answer_value[0] , $tempActivityProtocol->cryptographic_key_answer_value);
            
            //$tempActivityProtocol->user_first_name = $protocolFields['user_first_name'];
            $answer_value = $protocolFields['user_first_name'];
            $tempActivityProtocol->cryptographic_key_user_first_name = WflSimpleCryptography::generateRandomString();
            $tempActivityProtocol->user_first_name = WflSimpleCryptography::encryptData($answer_value[0] , $tempActivityProtocol->cryptographic_key_user_first_name);

            //$tempActivityProtocol->user_last_name = $protocolFields['user_last_name'];
            $answer_value = $protocolFields['user_last_name'];        
            $tempActivityProtocol->cryptographic_key_user_last_name = WflSimpleCryptography::generateRandomString();
            $tempActivityProtocol->user_last_name = WflSimpleCryptography::encryptData($answer_value[0] , $tempActivityProtocol->cryptographic_key_user_last_name);

            $tempActivityProtocol->save();
            //$tempActivityProtocol->activity_type = $activityType;
            //$tempActivityProtocol->template_id = $templateId;

            // Everything went right
            //Yii::info("saved temp protocol");
           // $transaction->commit();
            return true;
        } catch (\Exception $e) {
            // Log
            Yii::error($e->getMessage());

            // Revert
            $transaction->rollBack();
        }

        // Seems like saving went wrong
        return false;
    }



     /**
     * Delete protocol entry array
     *
     * @param array $protocolFields
     *
     * @return bool
     * @throws \yii\db\Exception
     */

    private static function deleteProtocolFieldsByAnswerId( array $protocolFields) : bool
    {
        // Catch exceptions
        try {
            

            foreach ( $protocolFields as $protocolEntry) 
            {
                $tempActivityProtocol = new self(); 
                $tempActivityProtocol->delete( 'answer_id' -> $protocolFields['answer_id'];
                $tempActivityProtocol->save();
            }
           

            // Everything went right
            return true;
        } catch (\Exception $e) {
            // Log
            Yii::error($e->getMessage());

            // Revert
            $transaction->rollBack();
        }

        // Seems like saving went wrong
        return false;
    }    


}
