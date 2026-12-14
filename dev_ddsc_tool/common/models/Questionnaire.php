<?php

namespace common\models;

use common\models\gii\QuestionnairesHasQuestions;
use Yii;
use yii\db\conditions\ExistsCondition;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use common\models\gii\QuestionnairesHasFiles;
use common\models\gii\QuestionsHasFiles;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\QuestionnairesHasUsers;
use common\models\gii\QuestionnaireVideos; 
use common\models\gii\QuestionsHasUserFiles;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\gii\QuestionnairesHasStatus;
use common\components\MailHelper;
use common\models\gii\Questionnaires as giiQuestionnaires;
use common\models\gii\QuestionnairesHasQuestions as giiQHQ;
use common\models\QuestionVisibilityRule;
use common\models\AnswerFieldHasQuestionnaire;
use common\models\AnswerGroup;
use common\models\Answer;
use yii\helpers\VarDumper;

/**
 * User model
 */
class Questionnaire extends giiQuestionnaires
{
    /** @var string SCENARIO_CREATE_FROM_TEMPLATE */
    const SCENARIO_FROM_TEMPLATE = 'createFromTemplate';

    /** @var int ASSIGNMENT_TYPE_CREATOR The farther of the questionnaire */
    const ASSIGNMENT_TYPE_CREATOR = 1;

    /** @var int ASSIGNMENT_TYPE_MODERATOR The bad uncle, who assigned the questionnaire */
    const ASSIGNMENT_TYPE_MODERATOR = 2;

    /** @var int ASSIGNMENT_TYPE_EDITOR The poor dude, who has the work and give answers in this questionnaire */
    const ASSIGNMENT_TYPE_EDITOR = 3;

    /** @var int STATUS_OUTSTANDING Answered status */
    const STATUS_OUTSTANDING = 1;

    /** @var int STATUS_IN_WORK Answered status */
    const STATUS_IN_WORK = 2;

    /** @var int STATUS_FINISHED Answered status */
    const STATUS_FINISHED = 3;

    /** @var int PUB_STATUS_PUBLISHED Published status */
    const PUB_STATUS_PUBLISHED = 1;

    /** @var int PUB_STATUS_DRAFT Published status */
    const PUB_STATUS_DRAFT = 2;

    /** @var int PUB_STATUS_ARCHIVED Published status */
    const PUB_STATUS_ARCHIVED = 3;

    /** @var string VIDEO_PROVIDER_VIMEO */
    const VIDEO_PROVIDER_VIMEO = 'vimeo';

    /** @var int|null $statusCached Returned by getStatus() if once has been picked for current questionnaire */
    public $statusCached = null;

    /** @var array $saveVideos Videos to be updated */
    public $saveVideos = [];

    /** @var array $saveFiles Uploaded files */
    public $saveFiles = [];
    
    /** @var array $saveIndustries to be updated */
    public $saveIndustries = [];

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'title' => Yii::t('app', 'Titel'),
            'questionnaire_category_id' => Yii::t('app', 'Kategorie'),
            'created_at' => Yii::t('app', 'Erstellt am'),
            'updated_at' => Yii::t('app', 'Bearbeitet am'),
            'introduction' => Yii::t('app', 'Einleitungstext'),
            'status' => Yii::t('app', 'Status'),
            'complete_email' => Yii::t('app', 'Fertige E-Mail senden'),
            'videos' => Yii::t('app', 'Erklärvideos'),
            'files' => Yii::t('app', 'Dateien'),
            'industries' => Yii::t('app', 'Industries'),
            'is_template' => Yii::t('app', 'Vorlage'),
            'sort' => Yii::t('app', 'Priorität')
        ]);
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return array_merge(parent::scenarios(), [
            self::SCENARIO_DEFAULT => ['title', 'questionnaire_category_id', 'introduction', 'status', 'videos',
                'files','industries', 'is_template', 'complete_email', 'sort'],

            self::SCENARIO_FROM_TEMPLATE => ['title']
        ]);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            [['title', 'status'], 'required'],
            [['introduction'], 'string', 'max' => 5000],
            [['status'], 'in', 'range' => [self::PUB_STATUS_PUBLISHED, self::PUB_STATUS_DRAFT,
                self::PUB_STATUS_ARCHIVED]],
        ]);
    }

    /**
     * @inheritdoc
     * @throws \yii\db\Exception
     */
    public function save($runValidation = true, $attributeNames = null) : bool
    {

        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Save the questionnaire
            if (!parent::save($runValidation, $attributeNames)) {
                $transaction->rollBack();
                return false;
            }

            // Update linked videos
            if (!$this->handleVideosUpdate($this->saveVideos)) {
                $transaction->rollBack();
                return false;
            }

            // Add files
            if (is_array($this->saveFiles) && count((array)$this->saveFiles)) {
                if (!$this->handleFilesUpdate($this->saveFiles)) {
                    $transaction->rollBack();
                    return false;
                }
            }
            
            // Update linked industries
            if (!$this->handleIndustriesUpdate($this->saveIndustries)) {
                $transaction->rollBack();
                return false;
            }
        } catch (\Throwable $t) {
            Yii::error($t->getMessage());
            $transaction->rollBack();
            return false;
        }

        $transaction->commit();
        return true;
    }

    /**
     * Check if questionnaire id exists
     *
     * @param int $questionnaireId
     *
     * @return bool
     */
    public static function validateById($questionnaireId) : bool
    {
        // Status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftQuestionnaire')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        return self::find()->where(['id' => $questionnaireId, 'status' => $status])->exists();
    }

    /**
     * Check if the given user is assigned to the given questionnaire
     *
     * @param int $questionnaireId
     * @param int $userId
     *
     * @return bool
     */
    public static function isUserAssigned(int $questionnaireId, int $userId) : bool
    {
        return QuestionnairesHasUsers::find()
            ->where([
                'questionnaires_id' => $questionnaireId,
                'users_id' => $userId
            ])
            ->exists();
    }

     /**
     * Check if questionnaire has visibility rules given by the admin in the table (answer_field_has_questionnaire)
     *  and show the questions and answers
     *
     * @return bool
     */
    public function answersVisibilityRules() 
    {

     

    $answersFieldsHasQuestionnaires =  AnswerFieldHasQuestionnaire::find()->where([  "questionnaire_id" => $this->id ])->all();
     
    foreach ($answersFieldsHasQuestionnaires as $key => $answersField)
      {
               $answersField = AnswerField::find()->where([ "id" =>  $answersField->answer_field_id ])->one();       
               $answerGroup = AnswerGroup::find()->where([  "id" => $answersField->answer_group_id ])->one();
               $question = Question::find()->where([ "id" =>  $answerGroup->question_id ])->one();
               echo "<p> Frage id:  ".$question->id." - Frage:   ".$question->title." </p>";
               echo "<p> Antwortoption: ". $answersField->title." </p>";
              
      }

   
    }    


    /**
     * Check if questionnaire has visibility rules by given users and validate found rules
     * (answer_field_has_questionnaire)
     *
     * @return bool
     */
    public function isAvailableByAnswers() : bool
    {

        //Yii::info("calling function isAvailableByAnswers");
        // Prepare status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftQuestionnaire')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        return self::find()
            ->alias('q')
            ->leftJoin(
                AnswerFieldHasQuestionnaire::tableName() . ' afq',
                'afq.questionnaire_id = q.id'
            )
            // Here we have changed View table (ViewAnswersByCompany) to speed up the software
            ->leftJoin(
                ViewAnswerByCompany::tableName() . ' v_a',
                'v_a.answer_field_id = afq.answer_field_id'
            )
            ->where([
                'AND',
                [ 'IN', 'q.status', $status],
                [ '=', 'q.id', $this->id ]
            ])
            // Filter by answer_field_has_questionnaires answers
            ->andWhere([
                'OR',
                [
                    'AND',
                    [ 'IS', 'afq.id', null ]
                ],
                [
                    'AND',
                    [ 'IS NOT', 'v_a.is_answered', null ],
                    [ '=', 'v_a.company_id', Yii::$app->session->get('companyId') ]
                ]
            ])
            ->exists();
    }

    
    /**
     * Check if questionnaire has visibility rules by given users and validate found rules
     * (answer_field_has_questionnaire)
     *
     * @return bool
     */
    public function isAvailableByAnswers2() : bool
    {

        //Yii::info("calling function isAvailableByAnswers2");
        // Prepare status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftQuestionnaire')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        return self::find()
            ->alias('q')
            ->leftJoin(
                AnswerFieldHasQuestionnaire::tableName() . ' afq',
                'afq.questionnaire_id = q.id'
            )
            // Here we have changed View table (ViewAnswersByCompany) to speed up the software
            ->leftJoin(
                Answer::tableName() . ' a',
                'a.answer_field_id = afq.answer_field_id'
            )
            ->where([
                'AND',
                [ 'IN', 'q.status', $status],
                [ '=', 'q.id', $this->id ]
            ])
            // Filter by answer_field_has_questionnaires answers
            ->andWhere([
                'OR',
                [
                    'AND',
                    [ 'IS', 'afq.id', null ]
                ],
                [
                    'AND',
                    [ 'IS NOT', 'a.is_answered', null ],
                    [ '=', 'a.company_id', Yii::$app->session->get('companyId') ]
                ]
            ])
            ->exists();
    }

    /**
     * Get questionnaire by id
     *
     * @param int $questionnaireId
     * @param bool $includeArchived
     *
     * @return Questionnaire|\yii\db\ActiveRecord
     */
    public static function findById(int $questionnaireId, bool $includeArchived = false)
    {
        // Prepare status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftQuestionnaire')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        // Filter archived answer fields
        if ($includeArchived) {
            $status[] = self::PUB_STATUS_ARCHIVED;
        }

        // Begin with query
        return self::find()
            ->alias('q')
            ->joinWith([
                'questionnaireVideos qv',
                'files f'
            ])
            ->where([
                'AND',
                [ '=', 'q.id', $questionnaireId ],
                [ 'IN', 'q.status', $status ]
            ])
            ->limit(1)
            ->one();
    }

    /**
     * Get template by id
     *
     * @param int $questionnaireId
     * @return array|null|\yii\db\ActiveRecord|Questionnaire
     */
    public static function findTemplateById(int $questionnaireId)
    {
        // Prepare status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftQuestionnaire')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        // Filter by status
        return self::find()
            ->where([
                'id' => $questionnaireId,
                'is_template' => true,
                'status' => $status
            ])
            ->limit(1)
            ->one();
    }
    
    /**
     * Check if this Questionnaire id is or from template
     *
     * @param int $questionnaireId
     * @return bool
     */
    public static function findIsFromTemplateById(int $questionnaireId) : bool
    {
        // Filter by status
        return self::find()
        ->where([
            'id' => $questionnaireId
        ])
        ->andwhere([
            'OR',
            [ '=', 'is_template', 1 ],
            [ '>', 'template_id', 0 ]
        ])
        ->exists();
    }

    /**
     * Find questionnaire assignments for a given company users
     *
     * @param int $questionnaireId
     * @param int $companyId
     *
     * @return null|\yii\db\ActiveRecord|QuestionnairesHasUsers
     */
    public static function findQuestionnaireAssignmentByCompanyId(int $questionnaireId, int $companyId)
    {
         return QuestionnairesHasUsers::find()
             ->alias('qu')
             ->joinWith([ 'users u' ], true, 'INNER JOIN')
             ->innerJoin(
                 CompaniesHasUsers::tableName() . ' cu',
                 'cu.user_id = qu.users_id'
             )
             ->where([
                 'AND',
                 [ '=', 'qu.relation_type', self::ASSIGNMENT_TYPE_EDITOR ],
                 [ '=', 'qu.questionnaires_id', $questionnaireId ],
                 [ '=', 'cu.company_id', $companyId ]
             ])
             ->limit(1)
             ->one();
    }

    /**
     * Delete all assignments of given company for questionnaire
     *
     * @param int $questionnaireId
     * @param int $companyId
     * @param bool $systemAssignedOnly
     * @return int
     */
    public static function deleteQuestionnaireAssignments(
        int $questionnaireId,
        int $companyId,
        bool $systemAssignedOnly = false
    ) : int {
        // Find assignments
        $assignments = QuestionnairesHasUsers::find()
            ->alias('qu')
            ->innerJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = qu.users_id'
            )
            ->where([
                'qu.questionnaires_id' => $questionnaireId,
                'cu.company_id' => $companyId
            ]);

        // Add system assigned filter
        if ($systemAssignedOnly) {
            $assignments->andWhere([
                'system_assigned' => true
            ]);
        }

        // Finish query
        $assignments = $assignments->asArray()->all();

        if (count((array)$assignments)) {
            // Get user ids
            $userIds = ArrayHelper::getColumn($assignments, 'users_id');

            // Delete
            $countDeleted = QuestionnairesHasUsers::deleteAll([
                'questionnaires_id' => $questionnaireId,
                'users_id' => $userIds
            ]);

            // Log and return
            //Yii::info("[DELETE] Removed {$countDeleted} entries from QuestionnairesHasUsers for Questionnaire "
            //   ."{$questionnaireId}. Removed users ".json_encode($userIds));

            return $countDeleted;
        }

        return 0;
    }

    /**
     * Delete all assignments for given answer field id and company
     *
     * @param int|array $answerFieldIds
     * @param int $companyId
     * @param bool $systemAssignedOnly
     * @return int
     */
    public static function deleteQuestionnaireAssignmentsByAnswerField(
        $answerFieldIds,
        int $companyId,
        bool $systemAssignedOnly = false
    ) : int {
        // Find questionnaires for given answer field
        $linkedQuestionnaires = AnswerFieldHasQuestionnaire::find()
            ->where([
                'answer_field_id' => $answerFieldIds,
            ])
            ->asArray()
            ->all();

        if (!count((array)$linkedQuestionnaires)) {
            return 0;
        }

        // Find assignments
        $assignments = QuestionnairesHasUsers::find()
            ->alias('qu')
            ->innerJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = qu.users_id'
            )
            ->where([
                'qu.questionnaires_id' => ArrayHelper::getColumn($linkedQuestionnaires, 'questionnaire_id'),
                'cu.company_id' => $companyId
            ]);

        // Add system assigned filter
        if ($systemAssignedOnly) {
            $assignments->andWhere([
                'system_assigned' => true
            ]);
        }

        // Finish assignments request query
        $assignments = $assignments->asArray()->all();

        // Check if there are any assignments
        if (!count((array)$assignments)) {
            return 0;
        }

        // Delete assignments
        $deleteCondition = [
            'questionnaires_id' => ArrayHelper::getColumn($assignments, 'questionnaires_id'),
            'users_id' => ArrayHelper::getColumn($assignments, 'users_id')
        ];
        if ($systemAssignedOnly) {
            $deleteCondition['system_assigned'] = true;
        }

        $countDeleted = QuestionnairesHasUsers::deleteAll($deleteCondition);



        return $countDeleted;
    }

    /**
     * Get available statuses for questionnaire form
     *
     * @return array
     */
    public static function getAvailablePublishedStatuses() : array
    {
        return [
            self::PUB_STATUS_DRAFT => Yii::t('app', 'Entwurf'),
            self::PUB_STATUS_PUBLISHED => Yii::t('app', 'Veröffentlicht')
        ];
    }

    /**
     * Archive questionnaires with their questions, answer groups and answer fields matching the condition
     *
     * @param $condition
     * @param bool $startTransaction
     *
     * @return bool
     * @throws \yii\db\Exception
     */
    public static function archiveAll($condition) : bool
    {
        // Handle updates inside a transaction if case something failes
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            // Get all answer groups matching the condition
            $questionnaires = self::findAll($condition);

            // Update depending data
            foreach ($questionnaires as $questionnaire) {
                // Archive questions
                Question::archiveAll(['questionnaire_id' => $questionnaire->id], false);

                // Archive answer group
                $questionnaire->status = self::PUB_STATUS_ARCHIVED;
                $questionnaire->save();
            }

            // Submit transaction
            $transaction->commit();

            return true;
        } catch (\Throwable $t) {
            Yii::error("Error during questions archiving with message {$t->getMessage()}");

            // Perform rollback if transaction started here
            $transaction->rollBack();

            return false;
        }
    }

    /**
     * Get user assigned to current questionnaire
     *
     * @return array|null|\yii\db\ActiveRecord|User
     */
    public function getAssignee()
    {
        // Get current users company
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return null;
        }

        // Get assigned user for company
        return User::find()
                   ->innerJoin(
                       CompaniesHasUsers::tableName(),
                       CompaniesHasUsers::tableName() . '.user_id = ' . User::tableName() . '.id'
                   )
                   ->innerJoin(
                       QuestionnairesHasUsers::tableName(),
                       QuestionnairesHasUsers::tableName() . '.users_id = ' . User::tableName() . '.id'
                   )
                   ->where([
                       'AND',
                       ['=', User::tableName() . '.status', User::STATUS_ACTIVE],
                       ['=', CompaniesHasUsers::tableName() . '.company_id', $companyId],
                       ['=', QuestionnairesHasUsers::tableName() . '.questionnaires_id', $this->id],
                       ['=', QuestionnairesHasUsers::tableName() . '.relation_type', self::ASSIGNMENT_TYPE_EDITOR]
                   ])
                   ->select([
                       User::tableName() . '.*',
                       QuestionnairesHasUsers::tableName() . '.created_at as assigned_at',
                       QuestionnairesHasUsers::tableName() . '.due_date',
                   ])
                   ->limit(1)
                   ->one();
    }

    /**
     * Get last changed question of current questionnaire, check including answer groups and answer fields
     *
     * @return mixed|string
     */
    public function getLastChange()
    {
        // Get last changes on connected data
        $updates = self::find()
            ->alias('q')
            ->select([
                'q.updated_at as q_updated',
                'qe.updated_at as qe_updated',
                'ag.updated_at as ag_updated',
                'af.updated_at as af_updated',
                'a.updated_at as a_updated',
                'qvr.updated_at as qvr_updated',
                'afq.created_at as afq_updated'
            ])
			->innerJoin(
                giiQHQ::tableName() . ' qhq',
                'qhq.questionnaire_id = q.id'
            )
            ->leftJoin(
                Question::tableName() . ' qe',
                'qe.id = qhq.question_id'
            )
            ->leftJoin(
                AnswerGroup::tableName() . ' ag',
                'ag.question_id = qe.id'
            )
            ->leftJoin(
                AnswerField::tableName() . ' af',
                'af.answer_group_id = ag.id'
            )
            ->leftJoin(
                Answer::tableName() . ' a',
                'a.answer_field_id = af.id AND a.is_default = 1'
            )
            ->leftJoin(
                QuestionVisibilityRule::tableName() . ' qvr',
                'qvr.question_id = qe.id'
            )
            ->leftJoin(
                AnswerFieldHasQuestionnaire::tableName() . ' afq',
                'afq.answer_field_id = af.id'
            )
            ->where([
                'q.id' => $this->id,
				'qhq.questionnaire_id' => $this->id,
                'q.status' => [self::PUB_STATUS_PUBLISHED, self::PUB_STATUS_DRAFT],
                'qe.archived' => false,
                'ag.archived' => false,
                'af.archived' => false
            ])
            ->asArray()
            ->all();

        // Get last update
        $lastUpdate = null;
        array_walk_recursive($updates, function ($item, $key) use (&$lastUpdate) {
            if ($item !== null && $item > $lastUpdate) {
                $lastUpdate = $item;
            }
        });

        // Return that smooth date
        return $lastUpdate;
    }

    /**
     * Get the last answer for current questionnaire by given company id
     *
     * @param int $companyId
     * @return array|null|\yii\db\ActiveRecord
     */
    public function getLastAnswer(int $companyId)
    {
        return Answer::find()
            ->alias('a')
            ->innerJoin(
                AnswerField::tableName() . ' af',
                'af.id = a.answer_field_id'
            )
            ->innerJoin(
                AnswerGroup::tableName() . ' ag',
                'ag.id = af.answer_group_id'
            )
            ->innerJoin(
                Question::tableName() . ' qs',
                'qs.id = ag.question_id'
            )
			->innerJoin(
                giiQHQ::tableName() . ' qhq',
                'qhq.question_id = qs.id'
            )
            ->innerJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = a.user_id'
            )
            ->where([
                'AND',
                //[ '=', 'qs.questionnaire_id', $this->id ],
				[ '=', 'qhq.questionnaire_id', $this->id ],
                [ '=', 'cu.company_id', $companyId ]
            ])
            ->orderBy([
                'a.created_at' => SORT_DESC
            ])
            ->limit(1)
            ->asArray()
            ->one();
    }

    /**
     * Get global status of current questionnaire based on logged in users role
     *
     * @return int
     */
    public function getStatus() : int
    {
        if (Yii::$app->session->get('companyId')) {
            return $this->getAnsweredStatusTable();
        } elseif (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')) {
            return $this->getPublishedStatus();
        }
        return 0;
    }

    /**
     * Get published status of current questionnaire
     *
     * @return int
     */
    public function getPublishedStatus() : int
    {
        return $this->status;
    }




        /**
     * Get answering status on current questionnaire by the logged in users company
     *
     * @return int
     */
    public function getAnsweredStatusTable() : int
    {


      
        // Disable answered status for customer
        if ($this->is_template) {
                    return 0;
        }
        
        // Get company id by from current user
        if (!$companyId = Yii::$app->session->get('companyId')) {
                    return 0;
        }
        
        if ($questionnaireStatus = QuestionnairesHasStatus::find()->where([ 'questionnaire_id' => $this->id ,'company_id' => Yii::$app->session->get('companyId') ])->one())
        {
            return $questionnaireStatus->status;
        } else {

            return $this->getAnsweredStatus();
        }
           
      
        
      
        

    }   


    /**
     * Get answering status on current questionnaire by the logged in users company
     *
     * @return int
     */
    public function getAnsweredStatus() : int
    {


       
        // Disable answered status for customer
        if ($this->is_template) {
            return 0;
        }

        // Get company id by from current user
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return 0;
        }

        // Return previously fetched status
        if ($this->statusCached !== null) {
            return $this->statusCached;
        }
        
        $questionnaireTemplate = Questionnaire::findIsFromTemplateById($this->id);

        /** @var Question[] $questions */
        $questions = Question::find()->alias('q')->select(
            [
                'q.*',
                'count_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a.id', null], $this, $companyId)),
                'count_default_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a_2.id', null], $this, $companyId)),
                'user_upload_enabled' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['OR', ['af_2.user_upload_enabled' => 2], ['af_3.user_upload_enabled' => 2]], $this, $companyId)),
                'has_user_file_id' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['AND',['IS NOT', 'quf.file_id', null], ['quf.questionnaire_id' => $this->id]], $this, $companyId))
            ]
        )->leftJoin(
            giiQHQ::tableName() . ' qhq',
            'qhq.question_id = q.id'
        )->where(
            [
                'OR',
                ['=', 'qhq.questionnaire_id', $this->id],
                ['=', 'qhq.questionnaire_id', $this->template_id]
            ]
        )->andWhere(
            [
                'q.archived' => false
            ]
        )->orderBy(
            [
                'count_answers' => SORT_DESC,
                'count_default_answers' => SORT_DESC
            ]
        )->groupBy(
            [
                'q.id'
            ]
        )->params(
            [
                ':companyId' => $companyId
            ]
        )->all();

        $questions2 = Question::find()->alias('q')->select(
            [
                'q.*',
                'count_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a.id', null], $this, $companyId)),
                'count_default_answers' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['IS NOT', 'a_2.id', null], $this, $companyId)),
                'user_upload_enabled' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['OR', ['af_2.user_upload_enabled' => 2], ['af_3.user_upload_enabled' => 2]], $this, $companyId)),
                'has_user_file_id' => new ExistsCondition('EXISTS', self::getSubQueryForAnsweredStatus(['AND',['IS NOT', 'quf.file_id', null], ['quf.questionnaire_id' => $this->id]], $this, $companyId))
            ]
        )->leftJoin(
            giiQHQ::tableName() . ' qhq',
            'qhq.question_id = q.id'
        )->where(
            [
                'OR',
                ['=', 'qhq.questionnaire_id', $this->id],
                ['=', 'qhq.questionnaire_id', $this->template_id]
            ]
        )->andWhere(
            [
                'q.archived' => false
            ]
        )->orderBy(
            [
                'count_answers' => SORT_DESC,
                'count_default_answers' => SORT_DESC
            ]
        )->groupBy(
            [
                'q.id'
            ]
        )->params(
            [
                ':companyId' => $companyId
            ]
            );
         //Yii::info ($questions2->createCommand()->getRawSql());

        // Check if we found something
        if (!count((array)$questions)) {
            $this->statusCached = 0;
            return 0;
        }

        // Remove questions, that are hidden by rule from status check
        foreach ($questions as $index => $question) {
            if (!$question->isVisibleByRule($this)) {
                unset($questions[$index]);
            }
        }

        // Re-index array
        $questions = array_values($questions);

        // Prepare
        $questionsCount = count((array)$questions);
        $answerscount   = 0;
        $inProgress = false;
        $finished = false;
        $missingFile = false;

        // Check all questions
        foreach ($questions as $key => $question) {
            // Check if there is any by user given answer
            if ( ((bool)$question->count_answers) && ($question->user_upload_enabled == 0) && ($question->has_user_file_id == 0)  || //with no has_user_file requierd
                 ((bool)$question->count_answers) && ($question->user_upload_enabled == 1) && ($question->has_user_file_id == 1) )  //with  has_user_file requierd
            {
                $inProgress = true;
                $answerscount++;
            }else{ 
                if ( $question->isAnswered($this->id)){
                    
                    $question->count_answers = true;
                    $inProgress = true;
                    $answerscount++;
                }
            }

            // Check if this is the last element and according to sort the last answered/defaulted element marks this
            // as answered

            //echo ("<p> key:".$key." questionId: ".$question->id." questionAnswer: ".$question->isAnswered($this->id)." - user_upload_enabled: ".$question->user_upload_enabled." has_user_file_id: ".$question->has_user_file_id." -  questionCount: ".$questionsCount." answerscount: ".$answerscount." questions-countanswers: ".$question->count_answers." question-count_default: ". $question->count_default_answers."</p>");
            if ($key+1 === $questionsCount && 
                $answerscount === $questionsCount &&
                ($question->count_answers || $question->count_default_answers)) {
                $finished = true;
            }

            // Check if required upload field is handled
            if ((int)$question->user_upload_enabled === AnswerField::UPLOAD_REQUIRED &&
                $question->has_user_file_id === null
            ) {
				if (!$questionnaireTemplate && $this->isQuestionAnswered($question->id)){
                    
                }else
					$missingFile = true;
            }
        }

        // Handle status
        if ($finished && !$missingFile) {
            $this->statusCached = self::STATUS_FINISHED;
        } elseif ($inProgress) {
            $this->statusCached = self::STATUS_IN_WORK;
        } else {
            $this->statusCached = self::STATUS_OUTSTANDING;
        }

        return $this->statusCached;
    }

	
	    /**
     * @param $questionId
     *
     * @return array
     */
    public function isQuestionAnswered($questionId)
    {
        // Get company ids
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return false;
        }
        
        $answer = Answer::find()
        ->alias('a')
        ->select([
            'a.id',
            'af.user_upload_enabled',
            'quf.file_id'
        ])
        ->innerJoin(
            CompaniesHasUsers::tableName() . ' cu',
            "cu.company_id = {$companyId}"
            )
        ->innerJoin(
            AnswerField::tableName() . ' af',
            'af.id = a.answer_field_id AND af.archived = 0'
            )
        ->innerJoin(
            AnswerGroup::tableName() . ' ag',
            "ag.id = af.answer_group_id AND ag.archived = 0 AND ag.question_id = {$questionId}"
            )
        ->leftJoin(
            QuestionsHasUserFiles::tableName() . ' quf',
            "quf.question_id = {$questionId} AND ".
            "quf.company_id = {$companyId}"
            )
            ->where([
                'a.is_answered' => 1
            ])
            ->andWhere(new Expression('a.user_id = cu.user_id'))
            ->orderBy([
                'af.user_upload_enabled' => SORT_DESC,
                'quf.file_id' => SORT_DESC,
            ])
            ->limit(1)
            ->asArray()
            ->one();
            
            // Check if there are any answers
            if (!count((array)$answer)) {
                return false;
            }
            
            // Check required upload
            if ((int)$answer['user_upload_enabled'] !== AnswerField::UPLOAD_REQUIRED || $answer['file_id'] > 0) {
                return true;
            }
            
            return false;
    }

    /**
     * @param $questionnaireId
     *
     * @return array
     */
    public static function getOthersQuestionnairesAsArray($questionnaireId)
    {
        // Prepare status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftQuestionnaire')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        return ArrayHelper::map(
            self::find()
                ->where([
                    'AND',
                    [ '<>', 'id', $questionnaireId ],
                    [ 'IN', 'status', $status ],
                    [ 'IS', 'company_id', null ]
                ])
                ->orderBy([
                    'is_template' => SORT_DESC,
                    'title' => SORT_ASC
                ])
                ->asArray()
                ->all(),
            'id',
            'title'
        );
    }


    /**
     * Fetches all questionnare ids which are assigned to users of given company.
     * Ids are distinct.
     *
     * @param $companyId
     * @return array
     */
    public static function getAssignedQuestionnaireIdsForCompany($companyId) : array
    {
        $questionnaireIds = [];

        $questionnaireAssignments = QuestionnairesHasUsers::find()
            ->innerJoin(CompaniesHasUsers::tableName(), QuestionnairesHasUsers::tableName().'.users_id = '
                .CompaniesHasUsers::tableName().'.user_id')
            ->where(['company_id' => $companyId])
            ->asArray()
            ->all();

        if (count((array)$questionnaireAssignments) > 0) {
            $questionnaireIds = ArrayHelper::map($questionnaireAssignments, 'questionnaires_id', 'users_id');
            $questionnaireIds = array_keys($questionnaireIds);
        }

        return $questionnaireIds;
    }

    /**
     * @return Questionnaire|null
     * @throws \yii\db\Exception
     */
    public function duplicate()
    {
        // Begin transaction
        $transaction = Yii::$app->db->beginTransaction();

        try {
            // Create duplicate from current object
            $questionnaireDuplicate = new self($this->getAttributes());
            $questionnaireDuplicate->source_id = $this->id;
            $questionnaireDuplicate->id = null;
            $questionnaireDuplicate->isNewRecord = true;
            $questionnaireDuplicate->title = Yii::t('app', 'Kopie von') . ' ' . $this->title;

            // Save duplicate
            if (!$questionnaireDuplicate->save()) {
                $transaction->rollBack();
                return null;
            }

            // Get all questions
            $questionIds = QuestionnairesHasQuestions::find()
                ->joinWith('question')
                ->where([
                    'questionnaire_id' => $questionnaireDuplicate->source_id,
                    'questions.archived' => false
                ])
                ->select('question_id')
                ->column();

            Yii::$app->db->createCommand()
                ->batchInsert(
                    QuestionnairesHasQuestions::tableName(),
                    ['questionnaire_id', 'question_id'],
                    array_map(fn($questionId) => [$questionnaireDuplicate->id, $questionId], $questionIds)
                )
                ->execute();

            // Get all questionnaire files
            $questionnaireFiles = QuestionnairesHasFiles::findAll([
                'questionnaire_id' => $questionnaireDuplicate->source_id
            ]);

            // Get all questionnaire videos
            $questionnaireVideos = QuestionnaireVideos::findAll([
                'questionnaire_id' => $questionnaireDuplicate->source_id
            ]);

            // Copy all questionnaire files
            foreach ($questionnaireFiles as $questionnaireFile) {
                $file = File::findOne([ 'id' => $questionnaireFile->file_id ]);
                $fileDuplicate = new File($file->getAttributes());

                $fileDuplicate->id = null;
                $fileDuplicate->isNewRecord = true;
                $fileDuplicate->store_path = uniqid(true);
                $fileDuplicate->user_id = Yii::$app->user->id;

                if (!$fileDuplicate->save()) {
                    $transaction->rollBack();
                    Yii::error("[QUESTIONNAIRE COPY] Tried to copy questionnaire file {$file->id}. ".
                        "Validation Error: ".json_encode($fileDuplicate->getErrorSummary(true)));

                    return null;
                }

                if (!mkdir($fileDuplicate->getFullDirectoryPath())) {
                    $transaction->rollBack();
                    Yii::error("[QUESTIONNAIRE COPY] Failed to create uploads file folder ".
                        $fileDuplicate->getFullDirectoryPath());

                    return null;
                }

                if (!copy($file->getFullFilePath(), $fileDuplicate->getFullFilePath())) {
                    $transaction->rollBack();
                    Yii::error("[QUESTIONNAIRE COPY] Failed to copy file ".$file->getFullFilePath().
                        " to ".$file->getFullFilePath());

                    return null;
                }

                $questionnaireFileDuplicate = new QuestionnairesHasFiles([
                    'questionnaire_id' => $questionnaireDuplicate->id,
                    'file_id' => $fileDuplicate->id
                ]);
                if (!$questionnaireFileDuplicate->save()) {
                    $transaction->rollBack();
                    Yii::error("[QUESTIONNAIRE COPY] Tried to save questionnaire file {$fileDuplicate->id}. ".
                        "Validation Error: ".json_encode($questionnaireFileDuplicate->getErrorSummary(true)));

                    return null;
                }
            }

            // Copy all questionnaire videos
            foreach ($questionnaireVideos as $questionnaireVideo) {
                $questionnaireVideoDuplicate = new QuestionnaireVideos($questionnaireVideo->getAttributes());
                $questionnaireVideoDuplicate->source_id = $questionnaireVideoDuplicate->id;
                $questionnaireVideoDuplicate->questionnaire_id = $questionnaireDuplicate->id;
                $questionnaireVideoDuplicate->id = null;
                $questionnaireVideoDuplicate->isNewRecord = true;

                if (!$questionnaireVideoDuplicate->save()) {
                    $transaction->rollBack();
                    Yii::error("[QUESTIONNAIRE COPY] Tried to copy questionnaire video {$questionnaireVideo->id}. ".
                        "Validation Error: ".json_encode($questionnaireVideoDuplicate->getErrorSummary(true)));

                    return null;
                }
            }

            // Save changes
            $transaction->commit();

            return $questionnaireDuplicate;
        } catch (\Exception $e) {
            Yii::error($e->getMessage());

            // Undo changes
            $transaction->rollBack();

            return null;
        }
    }

    /**
     * Link new videos urls or remove in array missing video links from questionnaire
     *
     * @param array $videos
     * @return bool
     */
    public function handleVideosUpdate(array $videos) : bool
    {
        if (!$this->id) {
            $this->addError('videos', Yii::t('app', 'Der Fragebogen wurde nicht gefunden.'));
            return false;
        }

        try {
            // Trim videos
            $videos = array_map('trim', $videos);

            // Delete videos not contained in array
            QuestionnaireVideos::deleteAll([
                'AND',
                [ 'NOT IN', 'video_url', $videos ],
                [ '=', 'questionnaire_id', $this->id ]
            ]);

            // Add remaining videos
            foreach ($videos as $video) {
                // Is there a video?
                if (empty($video)) {
                    continue;
                }

                // Check if video is already linked
                if (!QuestionnaireVideos::findOne([ 'video_url' => $video, 'questionnaire_id' => $this->id ])) {
                    // Link video to questionnaire
                    $videoModel = new QuestionnaireVideos();
                    $videoModel->questionnaire_id = $this->id;
                    $videoModel->video_provider = self::VIDEO_PROVIDER_VIMEO;
                    $videoModel->video_url = $video;

                    // Try to save the video
                    if (!$videoModel->save()) {
                        // Get errors from video
                        if ($errors = $videoModel->getErrorSummary(true)) {
                            foreach ($errors as $error) {
                                $this->addError('videos', $error);
                            }
                        }

                        return false;
                    }
                }
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            $this->addError('videos', Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.'));
            return false;
        }

        // If no error occurred, well..
        return true;
    }

    /**
     * Handle files update
     *
     * @param array $uploadedFiles Expects array with filenames
     * @return bool
     */
    public function handleFilesUpdate($uploadedFiles) : bool
    {
        if (!$this->id) {
            $this->addError('title', Yii::t('app', 'Der Fragebogen wurde nicht gefunden.'));
            return false;
        }

        if (count((array)$uploadedFiles)) {
            foreach ($uploadedFiles as $fileId) {
                // Check id
                if (empty($fileId) || (int)$fileId <= 0) {
                    continue;
                }
                // Get file
                $fileModel = File::find()->where([ 'id' => $fileId ])->one();
                if (!$fileModel) {
                    $this->addError(
                        'title',
                        Yii::t('app', 'Bitte laden Sie die Datei hoch, bevor Sie die Datei speichern.')
                    );
                    return false;
                }

                // Check user
                if ($fileModel->user_id !== Yii::$app->user->id) {
                    $this->addError(
                        'title',
                        Yii::t('app', 'Sie haben nicht die Berechtigung, diese Datei zu speichern.')
                    );
                    return false;
                }

                // Save file link
                $questionFile = new QuestionnairesHasFiles([
                    'questionnaire_id' => $this->id,
                    'file_id' => $fileModel->id
                ]);
                
                if (!$questionFile->save()) {
                    foreach ($questionFile->getErrorSummary(true) as $errorMessage) {
                        $this->addError('title', $errorMessage);
                    }
                    return false;
                }
            }
        }

        return true;
    }
    
    /**
     * Link new Industries or remove in array missing Industries from questionnaire
     *
     * @param array $industries
     * @return bool
     */
    public function handleIndustriesUpdate(array $industries) : bool
    {
        if (!$this->id) {
            $this->addError('industries', Yii::t('app', 'Der Fragebogen wurde nicht gefunden.'));
            return false;
        }
        
        try {
            // Trim Industries
           $industries = array_map('trim', $industries);

            // Delete Industries not contained in array
            QuestionnairesHasIndustries::deleteAll([
                'AND',
                [ 'NOT IN', 'industry_id', $industries ],
                [ '=', 'questionnaire_id', $this->id ]
            ]);
            
            // Add remaining Industries
            foreach ($industries as $industry) {
                // Is there a industry?
                if (empty($industry)) {
                    continue;
                }

                // Check if Industries is already linked
                if (!QuestionnairesHasIndustries::findOne([ 'industry_id' => $industry, 'questionnaire_id' => $this->id ])) {
                    // Link Industries to questionnaire
                    $industryModel = new QuestionnairesHasIndustries();
                    $industryModel->questionnaire_id = $this->id;
                    $industryModel->industry_id = $industry;
                    
                    
                    // Try to save the industry
                    if (!$industryModel->save()) {
                        // Get errors from industry
                        if ($errors = $industryModel->getErrorSummary(true)) {
                            foreach ($errors as $error) {
                                $this->addError('industries', $error);
                            }
                        }
                        
                        return false;
                    }
                }
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            $this->addError('industries', Yii::t('app', 'Es ist ein Speicherfehler aufgetreten.'));
            return false;
        }
        
        // If no error occurred, well..
        return true;
    }
	/**
     * Send questionnaire Assign mail to user
     *
     * @param $assignmentModel
     * @param $questionnaireModel
     * @return bool
     */
    public static function sendAssignMail($assignmentModel, $questionnaireModel) : bool
    {
        // Check if both models comming
        if (!$assignmentModel || !$questionnaireModel) {
            return false;
        }
        // Check if this user is exit
        if (!$User = User::findIdentity($assignmentModel->users_id)) {
            return false;
        }

        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
        $companyName = $company->name;
       
        $sendMail = MailHelper::sendQuestionnaireAssignMail([
            'email' => $User->getDecryptedEmail(),
            'salutation' => $User->salutation,
            'firstname' => $User->getDecryptedFirstname(),
            'lastname' => $User->getDecryptedLastname(),
            'bySalutation' => Yii::$app->user->identity->salutation,
            'byFirstname' => Yii::$app->user->identity->getDecryptedFirstname(),
            'byLastname' => Yii::$app->user->identity->getDecryptedLastname(),
            'companyName' => (isset($companyName)) ? $company->name : '',
            'assignmentModel' => $assignmentModel,
            'questionnaireModel' => $questionnaireModel
        ]);
        
        // Check if mail sent successfully
        return $sendMail;
    }
	
	    /**
     * Send User Help Email to administrator
     *
     * @param $helpText
	 * @param $helpphone
     * @param $questionnaireModel
     * @return bool
     */
    public static function sendhelpMail($questionnaireModel, $helpText, $helpphone=NULL) : bool
    {
        // Check if both models comming
        if (!$questionnaireModel) {
            return false;
        }
        // Check if this user is exit
        if (!$User = User::findIdentity(Yii::$app->user->id)) {
            return false;
        }
        // Check if this user company exit
        if (!$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            return false;
        }

        $companyId = (int)Yii::$app->session->get('companyId');
        $company = Company::find()->where([ 'id' => $companyId])->one();
        $companyName = $company->name;

   
        
        $sendMail = MailHelper::sendQuestionnaireHelpMail([
            'email' => $User->getDecryptedEmail(),
            'salutation' => Yii::$app->user->identity->salutation,
            'firstname' => Yii::$app->user->identity->getDecryptedFirstname(),
            'lastname' => Yii::$app->user->identity->getDecryptedLastname(),
            'questionnaireModel' => $questionnaireModel,
            'companyName' => (isset($companyName)) ? $companyName : '',
            'helpText' => $helpText,
            'helpphone' => $helpphone
            
        ]);
        
        // Check if mail sent successfully
        return $sendMail;
    }
    
    
    /**
     * Send One questionnaire Complete mail to Admin
     *
     * @param $questionnaireModel
     * @return bool
     */
    public static function sendCompleteMail($questionnaireModel) : bool
    {
        // Check if $questionnaireModel set
        if (!$questionnaireModel) {
            return false;
        }
        
        // Check if this user is exit
        if (!$User = User::findIdentity(Yii::$app->user->id)) {
            return false;
        }
        
        // Check if this user company exit
        if (!$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            return false;
        }

        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
        $companyName = $company->name;
        
        $sendMail = MailHelper::sendQuestionnaireCompleteMail([
            'email' => $User->getDecryptedEmail(),
            'salutation' => Yii::$app->user->identity->salutation,
            'firstname' => Yii::$app->user->identity->getDecryptedFirstname(),
            'lastname' => Yii::$app->user->identity->getDecryptedLastname(),
            'company' => $company,
            'companyName' => (isset($companyName)) ? $company->name : '',
            'questionnaireModel' => $questionnaireModel,
            
        ]);
        
        // Check if mail sent successfully
        return $sendMail;
    }

    private function getSubQueryForAnsweredStatus(array $condition): \yii\db\ActiveQuery
    {
        
          /*
       return Question::find()->alias('qe')->join(
                'CROSS JOIN',
                CompaniesHasUsers::tableName() . ' cu',
                'cu.company_id = :companyId'
            )->leftJoin(
                AnswerGroup::tableName() . ' ag',
                'ag.question_id = qe.id AND ag.archived = 0'
            )->leftJoin(
                AnswerField::tableName() . ' af',
                'af.answer_group_id = ag.id AND af.archived = 0'
            )->leftJoin(
                Answer::tableName() . ' a',
                'a.answer_field_id = af.id AND a.is_answered = 1 AND a.user_id = cu.user_id AND a.questionnaire_id = ' . $this->id
            )->leftJoin(
                Answer::tableName() . ' a_2',
                'a_2.answer_field_id = af.id AND a_2.is_default = 1'
            )->leftJoin(
                AnswerField::tableName() . ' af_2',
                'af_2.id = a.answer_field_id AND af_2.archived = 0'
            )->leftJoin(
                AnswerField::tableName() . ' af_3',
                'af_3.id = a_2.answer_field_id AND af_3.archived = 0'
            )->leftJoin(
                QuestionsHasUserFiles::tableName() . ' quf',
                'quf.question_id = qe.id AND quf.company_id = :companyId'
            )->leftJoin(
                giiQHQ::tableName() . ' qhq',
                'qhq.question_id = qe.id'
            )->where(
                [
                    'OR',
                    ['=', 'qhq.questionnaire_id', $this->id],
                    ['=', 'qhq.questionnaire_id', $this->template_id]
                ]
            )->andWhere(
                [
                    'qe.archived' => false
                ]
            )->andWhere(new Expression("qe.id = q.id"))
            ->andWhere($condition)
            ->params(
                [
                    ':companyId' => (int)Yii::$app->session->get('companyId')
                ]
            ); */
             
            // there is the update!

            return Question::find()->alias('qe')->leftJoin(
                AnswerGroup::tableName() . ' ag',
                'ag.question_id = qe.id AND ag.archived = 0'
            )->leftJoin(
                AnswerField::tableName() . ' af',
                'af.answer_group_id = ag.id AND af.archived = 0'
            )->leftJoin(
                Answer::tableName() . ' a',
                'a.answer_field_id = af.id AND a.is_answered = 1 AND a.company_id = '.(int)Yii::$app->session->get('companyId').' AND a.questionnaire_id = ' . $this->id
            )->leftJoin(
                Answer::tableName() . ' a_2',
                'a_2.answer_field_id = af.id AND a_2.is_default = 1'
            )->leftJoin(
                AnswerField::tableName() . ' af_2',
                'af_2.id = a.answer_field_id AND af_2.archived = 0'
            )->leftJoin(
                AnswerField::tableName() . ' af_3',
                'af_3.id = a_2.answer_field_id AND af_3.archived = 0'
            )->leftJoin(
                QuestionsHasUserFiles::tableName() . ' quf',
                'quf.question_id = qe.id AND quf.company_id = :companyId'
            )->leftJoin(
                giiQHQ::tableName() . ' qhq',
                'qhq.question_id = qe.id'
            )->where(
                [
                    'OR',
                    ['=', 'qhq.questionnaire_id', $this->id],
                    ['=', 'qhq.questionnaire_id', $this->template_id]
                ]
            )->andWhere(
                [
                    'qe.archived' => false
                ]
            )->andWhere(new Expression("qe.id = q.id"))
            ->andWhere($condition)
            ->params(
                [
                    ':companyId' => (int)Yii::$app->session->get('companyId')
                ]
            ); 

           
            
    }


 /**
     * Content for Column in dataBreach
     * Returns icon for templates, published status or answered status based on questionnaire settings and user
     * permission
     *
     * @param Questionnaire $model
     * @return string
     */
    public function dataBreachStatus() : string
    {
        if ($this->is_template) {
            return '';
        }

        if (Yii::$app->session->get('companyId')) {
            return $this->dataBreachAnswerStatus();
        }

        if (Yii::$app->user->can('updateQuestionnaire')) {
            return $this->contentPublishedStatus($model);
        }
        
        return '';
    }

        /**
     * Content for column
     * data Breach Answering status
     *
     * @param Questionnaire $model
     * @return string
     */
    public function dataBreachAnswerStatus() : string
    {


        //date

        /*
        Abgeschlossen (Grün): wenn alle Fragen “grün” sind UND alle obligatorischen Uploads gemacht wurden.
        Überfällig (Rot): wenn die in Frage 5521 angegebene Zeit länger als 72 Stunden zurück liegt und die Frage 5544 (Frage 25 in Fragebogen 892) noch nicht beantwortet ist.
        In Bearbeitung (Gelb): wenn mindestens eine Frage des Fragebogens 892 noch unbeantwortet ist oder obligatorische Uploads noch fehlen.
        */


        $answerStatus = $this->getAnsweredStatus();
        
        $dueDate = strtotime($this->dataBreachDueDate());
        $time = $this->getDataBreachAt();
        $time = strtotime($time);
        $time = time();
 
        if ((time() >  $dueDate) &&  
             (!empty($dueDate))  &&   
             ($answerStatus !==  Questionnaire::STATUS_FINISHED)  
             ) //Überfallig
        {

              $answerStatus =  Questionnaire::STATUS_OUTSTANDING;
              
        }

        if ( empty($dueDate)) 
        {
            $answerStatus =  Questionnaire::STATUS_IN_WORK;
        }

          

        
        switch ($answerStatus) {
            case Questionnaire::STATUS_OUTSTANDING:
                return  Questionnaire::STATUS_OUTSTANDING;
                break;
            case Questionnaire::STATUS_IN_WORK:
                return Questionnaire::STATUS_IN_WORK;
                break;
            case Questionnaire::STATUS_FINISHED:
                return Questionnaire::STATUS_FINISHED;
                break;
        }

        return '';
    }

     /**
     * Content for column get time of occurence from DataBreach
     *
     * @param Questionnaire $model
     * @return string
     * @throws \yii\base\InvalidConfigException
     */
    public function getDataBreachAt()
    {



        if ($answers = Answer::find()->where([ 'questionnaire_id' => $this->id])->all())

        {
            $date = "";
            
            //$answerFields = AnswerField::find()->where([ 'id' => $answers->answer_field_id])->all();

            foreach ($answers as $answer)
            {

                $answerFieldId = $answer->answer_field_id;
                $answerField = AnswerField::find()->where([ 'id' => $answerFieldId])->one();
                if ($answerGroups = AnswerGroup::find()->where( ['id' => $answerField->answer_group_id])->one())
                    {
                  
                      $question = Question::find()->where([ 'id' => $answerGroups->question_id])->one();
                      if ($question->id == 5521)
                         {
                            //question 5521 is answered
                            $date = $answer->value;
                         }
                    }

            }
          


        } else {
            $date = "";

        }

        return $date;
    }



        /**
     * dataBreachDueDate
     * Due date for give a communiction to authority about Data breach
     *
     * @param Questionnaire $model
     * @return string
     */
    public function dataBreachDueDate() : string
    {
        try {
            if ($this&& $this->is_template === 0 ) {
               
                $time = $this->getDataBreachAt();
                $time = strtotime($time);

                if (!empty($time))
                 {
                    // Let's calculate the value by adding the value of 2 days (in seconds)
                    $newTime = $time + 3 * 60 * 60 * 24;
                    // Let's convert back to your desired format (like: 29-Nov-16)
                    $newDate = date('d.m.Y H:i', $newTime);

                 } else {

                    $newDate = "";
                 }
            
                return $newDate;
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return '';
    }


            /**
     * Content for column get time of occurence from DataBreach
     *
     * @param Questionnaire $model
     * @return string
     * @throws \yii\base\InvalidConfigException
     */
    
    public function getDataBreachUpdateAt()
    {


        
        $int_date = 0;
        $int_date = strtotime($int_date);

        if ($answers = Answer::find()->where([ 'questionnaire_id' => $this->id])->all())

        {
            
            //$answerFields = AnswerField::find()->where([ 'id' => $answers->answer_field_id])->all();
            foreach ($answers as $answer)
            {

                     //question 5521 is answered
                              
               $time = strtotime($answer->updated_at);
               $date = date('d.m.Y H:i', $time);

               if ($time > $int_date) {  //get the newest value of all anwers to know which value was last udpated
                   $int_date = $time;
               }

            }

        } else {
            $int_date = "";

        }


        return $int_date;
    }
   
}
