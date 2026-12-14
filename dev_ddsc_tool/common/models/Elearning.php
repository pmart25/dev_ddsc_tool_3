<?php

namespace common\models;

use common\models\gii\ElearningCompany;
use frontend\controllers\ElearningController;
use frontend\models\ElearningAssignmentForm;
use Yii;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

use common\models\gii\CompaniesHasUsers;
use common\models\gii\ElearningsHasUsers;
use common\components\EmailUniqueValidation;
use common\components\MailHelper;
use common\modules\WflSimpleCryptography\behaviors\CryptographicKeyBehavior;
use common\modules\WflSimpleCryptography\WflSimpleCryptography;
use common\models\gii\Elearnings as giiElearnings;

/**
 * User model
 */
class Elearning extends giiElearnings
{
    /** @var int ASSIGNMENT_TYPE_CREATOR The farther of the Elearning */
    const ASSIGNMENT_TYPE_CREATOR = 1;

    /** @var int ASSIGNMENT_TYPE_MODERATOR The stupid uncle, who assigned the E-learning */
    const ASSIGNMENT_TYPE_MODERATOR = 2;

    /** @var int ASSIGNMENT_TYPE_EDITOR The poor boy, who has to learn and give answers in this Elearning */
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

    /** @var int|null $statusCached Returned by getStatus() if once has been picked for current E-learning */
    public $statusCached = null;

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'title' => Yii::t('app', 'Titel'),
            'elearning_category_id' => Yii::t('app', 'Kategorie'),
            'created_at' => Yii::t('app', 'Erstellt am'),
            'updated_at' => Yii::t('app', 'Bearbeitet am'),
            'introduction' => Yii::t('app', 'Einleitungstext'),
            'details' => Yii::t('app', 'Detailtext'),
            'finished' => Yii::t('app', 'Gl&uuml;ckwunschtext'),
            'email_text' => Yii::t('app', 'Gl&uuml;ckwunscht E-Mail text'),
            'status' => Yii::t('app', 'Status')
        ]);
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return array_merge(parent::scenarios(), [
            self::SCENARIO_DEFAULT => ['title', 'elearning_category_id', 'introduction', 'status', 'details', 'finished', 'email_text'],
        ]);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            [['title', 'status'], 'required'],
            [['introduction'], 'string', 'max' => 5000000000],
            [['details'], 'string', 'max' => 100000000000],
            [['finished'], 'string', 'max' => 100000000000],
            [['email_text'], 'string', 'max' => 100000000000],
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
            // Save the elearning
            if (!parent::save($runValidation, $attributeNames)) {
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
     * Check if elearning id exists
     *
     * @param int $elearningId
     *
     * @return bool
     */
    public static function validateById($elearningId) : bool
    {
        // Status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftElearning')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        return self::find()->where(['id' => $elearningId, 'status' => $status])->exists();
    }

    /**
     * Check if the given user is assigned to the given elearning
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return bool
     */
    public static function isUserAssigned(int $elearningId, int $userId) : bool
    {
        return ElearningsHasUsers::find()
            ->where([
                'elearnings_id' => $elearningId,
                'users_id' => $userId
            ])
            ->exists();
    }
    
    /**
     * Check if the given user is assigned to the given elearning
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return bool
     */
    public static function getUserAssigned(int $elearningId, int $userId)
    {
        return ElearningsHasUsers::find()
        ->where([
            'elearnings_id' => $elearningId,
            'users_id' => $userId
        ])
        ->asArray()
        ->limit(1)
        ->one();
    }

    /**
     * Get elearning by id
     *
     * @param int $elearningId
     * @param bool $includeArchived
     *
     * @return Elearning|\yii\db\ActiveRecord
     */
    public static function findById(int $elearningId, bool $includeArchived = false)
    {
        // Prepare status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftElearning')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        // Filter archived answer fields
        if ($includeArchived) {
            $status[] = self::PUB_STATUS_ARCHIVED;
        }

        // Begin with query
        return self::find()
            ->alias('e')
            ->where([
                'AND',
                [ '=', 'e.id', $elearningId ],
                [ 'IN', 'e.status', $status ]
            ])
            ->limit(1)
            ->one();
    }

    /**
     * Find elearning assignments for a given company users
     *
     * @param int $elearningId
     * @param int $companyId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findElearningAssignmentByCompanyId(int $elearningId, int $companyId)
    {
         return ElearningsHasUsers::find()
             ->alias('eu')
             ->joinWith([ 'users u' ], true, 'INNER JOIN')
             ->innerJoin(
                 CompaniesHasUsers::tableName() . ' cu',
                 'cu.user_id = eu.users_id'
             )
             ->where([
                 'AND',
                 [ '=', 'eu.relation_type', self::ASSIGNMENT_TYPE_EDITOR ],
                 [ '=', 'eu.elearnings_id', $elearningId ],
                 [ '=', 'cu.company_id', $companyId ]
             ])
             ->limit(1)
             ->one();
    }
    /**
     * Find All elearning assignments for a given company users
     *
     * @param int $elearningId
     * @param int $companyId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findElearningAllAssignmentByCompanyId(int $elearningId, int $companyId)
    {
        return ElearningsHasUsers::find()
        ->alias('eu')
        ->joinWith([ 'users u' ], true, 'INNER JOIN')
        ->innerJoin(
            CompaniesHasUsers::tableName() . ' cu',
            'cu.user_id = eu.users_id'
            )
            ->where([
                'AND',
                [ '=', 'eu.elearnings_id', $elearningId ],
                [ '=', 'cu.company_id', $companyId ]
            ])
            ->asArray()->all();
    }
    /**
     * Find elearning assignments for a given company user ID
     *
     * @param int $elearningId
     * @param int $userId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findElearningAssignmentByUserId(int $elearningId, int $userId)
    {
        return ElearningsHasUsers::find()
        ->alias('eu')
        ->where([
            'AND',
            [ '=', 'eu.elearnings_id', $elearningId ],
            [ '=', 'eu.users_id', $userId ]
        ])
        ->limit(1)
        ->one();
            
    }
	
	    /**
     * Find elearning assignments for a given company user ID
     *
     * @param int $userId
     *
     * @return null|\yii\db\ActiveRecord|ElearningsHasUsers
     */
    public static function findAllElearningsAssignedByUserId(int $userId)
    {
        return ElearningsHasUsers::find()
        ->alias('eu')

        ->where([
            'eu.users_id' => $userId,
        ])
        ->asArray()
        ->all();
        
    }

    public function assignUsers(ElearningAssignmentForm $assignmentForm): void
    {
        $alreadyAssignedUserIds = ElearningsHasUsers::find()->where(['AND', ['elearnings_id' => $this->id], ['IN', 'users_id', $assignmentForm->selectedUsers]])->select('users_id')->column();

        foreach ($assignmentForm->selectedUsers as $userId)
        {
            if (\in_array($userId, $alreadyAssignedUserIds, true))
            {
                continue;
            }

            $assignment = new ElearningsHasUsers();
            $assignment->elearnings_id = $this->id;
            $assignment->users_id = $userId;
            $assignment->due_date = Yii::$app->formatter->asDate($assignmentForm->dueDate, 'php:Y-m-d');
            $assignment->repeat_training = $assignmentForm->interval === '0' ? 0 : 1;
            $assignment->repeat_interval = $assignmentForm->interval === '0' ? null : $assignmentForm->interval;
            $assignment->relation_type = self::ASSIGNMENT_TYPE_EDITOR;


            if (!$assignment->save())
            {
                Yii::error(implode(' ', $assignment->getErrorSummary(true)));
                continue;
            }

            self::sendAssignMail($assignment, $this);

            ElearningStatistics::createNewStatistic($this->id, $userId);
        }
    }

    /**
     * Get available statuses for elearning form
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
     * Archive elearnings with their questions, answer groups and answer fields matching the condition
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
            $elearnings = self::findAll($condition);

            // Update depending data
            foreach ($elearnings as $elearning) {
                // Archive questions
                Question::archiveAll(['elearning_id' => $elearning->id], false);

                // Archive answer group
                $elearning->status = self::PUB_STATUS_ARCHIVED;
                $elearning->save();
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
     * Get user assigned to current elearning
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
                       ElearningsHasUsers::tableName(),
                       ElearningsHasUsers::tableName() . '.users_id = ' . User::tableName() . '.id'
                   )
                   ->where([
                       'AND',
                       ['=', User::tableName() . '.status', User::STATUS_ACTIVE],
                       ['=', CompaniesHasUsers::tableName() . '.company_id', $companyId],
                       ['=', ElearningsHasUsers::tableName() . '.elearnings_id', $this->id],
                       ['=', ElearningsHasUsers::tableName() . '.relation_type', self::ASSIGNMENT_TYPE_EDITOR]
                   ])
                   ->select([
                       User::tableName() . '.*',
                       ElearningsHasUsers::tableName() . '.created_at as assigned_at',
                       ElearningsHasUsers::tableName() . '.due_date',
                   ])
                   ->limit(1)
                   ->one();
    }

    /**
     * Get last changed question of current elearning, check including answer groups and answer fields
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
            ->leftJoin(
                Question::tableName() . ' qe',
                'qe.questionnaire_id = q.id'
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
     * Get the last answer for current elearning by given company id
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
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = a.user_id'
            )
            ->where([
                'AND',
                [ '=', 'qs.questionnaire_id', $this->id ],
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
     * Get global status of current elearning based on logged in users role
     *
     * @return int
     */
    public function getStatus() : int
    {
        if (Yii::$app->session->get('companyId')) {
            //return $this->getAnsweredStatus();
        } elseif (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')) {
            return $this->getPublishedStatus();
        }
        return 0;
    }

    /**
     * Get published status of current elearning
     *
     * @return int
     */
    public function getPublishedStatus() : int
    {
        return $this->status;
    }

    /**
     * Get answering status on current elearning by the logged in users company
     *
     * @return int
     */
    public function getAnsweredStatus() : int
    {
        // Get company id by from current user
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return 0;
        }

        // Return previously fetched status
        if ($this->statusCached !== null) {
            return $this->statusCached;
        }

        /** @var Question[] $questions */
        $questions = Question::find()
            ->alias('qe')
            ->select([
                'qe.*',
                new Expression('IF(COUNT(`a`.`id`) > 0, 1, 0) as `count_answers`'),
                new Expression('IF(COUNT(`a_2`.`id`) > 0, 1, 0) as `count_default_answers`')
                //new Expression('IFNULL(MAX(`af_2`.`user_upload_enabled`), MAX(`af_3`.`user_upload_enabled`)) as `user_upload_enabled`'),
                //new Expression('MAX(`quf`.`file_id`) as `has_user_file_id`')
            ])
            ->join(
                'CROSS JOIN',
                CompaniesHasUsers::tableName() . ' cu',
                'cu.company_id = :companyId'
            )
            ->leftJoin(
                AnswerGroup::tableName() . ' ag',
                'ag.question_id = qe.id AND ag.archived = 0'
            )
            ->leftJoin(
                AnswerField::tableName() . ' af',
                'af.answer_group_id = ag.id AND af.archived = 0'
            )
            ->leftJoin(
                Answer::tableName() . ' a',
                'a.answer_field_id = af.id AND a.is_answered = 1 AND a.user_id = cu.user_id'
            )
            ->leftJoin(
                Answer::tableName() . ' a_2',
                'a_2.answer_field_id = af.id AND a_2.is_default = 1'
            )/* 
            ->leftJoin(
                AnswerField::tableName() . ' af_2',
                'af_2.id = a.answer_field_id AND af_2.archived = 0'
            )
            ->leftJoin(
                AnswerField::tableName() . ' af_3',
                'af_3.id = a_2.answer_field_id AND af_3.archived = 0'
            ) 
            ->leftJoin(
                QuestionsHasUserFiles::tableName() . ' quf',
                'quf.question_id = qe.id AND quf.company_id = :companyId'
            ) 
            ->where([
                'OR',
                [ '=', 'qe.elearning_id', $this->id ]
            ])*/
            ->andWhere([
                'qe.archived' => false
            ])
            ->orderBy([
                'count_answers' => SORT_DESC,
                'count_default_answers' => SORT_DESC
            ])
            ->groupBy([
                'qe.id'
            ])
            ->params([
                ':companyId' => (int)Yii::$app->session->get('companyId')
            ])
            ->all();

        // Check if we found something
        if (!count((array)$questions)) {
            $this->statusCached = 0;
            return 0;
        }

        // Remove questions, that are hidden by rule from status check
        foreach ($questions as $index => $question) {
            if (!$question->isVisibleByRule()) {
                unset($questions[$index]);
            }
        }

        // Re-index array
        $questions = array_values($questions);

        // Prepare
        $questionsCount = count((array)$questions);
        $inProgress = false;
        $finished = false;
        $missingFile = false;

        // Check all questions
        foreach ($questions as $key => $question) {
            // Check if there is any by user given answer
            if ((bool)$question->count_answers) {
                $inProgress = true;
            }

            // Check if this is the last element and according to sort the last answered/defaulted element marks this
            // as answered
            if ($key+1 === $questionsCount && ($question->count_answers || $question->count_default_answers)) {
                $finished = true;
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
     * @param $elearningId
     *
     * @return array
     */
    public static function getOthersElearningsAsArray($elearningId)
    {
        // Prepare status filter
        $status = [self::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftElearning')) {
            $status[] = self::PUB_STATUS_DRAFT;
        }

        return ArrayHelper::map(
            self::find()
                ->where([
                    'AND',
                    [ '<>', 'id', $elearningId ],
                    [ 'IN', 'status', $status ],
                    [ 'IS', 'company_id', null ]
                ])
                ->orderBy([
                    'title' => SORT_ASC
                ])
                ->asArray()
                ->all(),
            'id',
            'title'
        );
    }


    /**
     * Fetches all elearning ids which are assigned to users of given company.
     * Ids are distinct.
     *
     * @param $companyId
     * @return array
     */
    public static function getAssignedElearningIdsForCompany($companyId) : array
    {
        $elearningIds = [];

        $questionnaireAssignments = ElearningsHasUsers::find()
            ->innerJoin(CompaniesHasUsers::tableName(), ElearningsHasUsers::tableName().'.users_id = '
                .CompaniesHasUsers::tableName().'.user_id')
            ->where(['company_id' => $companyId])
            ->asArray()
            ->all();

        if (count((array)$questionnaireAssignments) > 0) {
            $elearningIds = ArrayHelper::map($questionnaireAssignments, 'elearnings_id', 'users_id');
            $elearningIds = array_keys($elearningIds);
        }

        return $elearningIds;
    }
    
    /**
     * Send Schulung Finished success mail to current user
     *
     * @param int get schulung ID
     * @return bool
     */
    public static function sendSuccessMail($elearningModel) : bool
    {
        // Check if token is persistent
        if (!$elearningModel) {
            return false;
        }
        $emailText = ($elearningModel->email_text != '')? $elearningModel->email_text : 'no';
        // Send mail
        // Check if this user is exit
       

        $companyId= (int)Yii::$app->session->get('companyId');
        $company = Company::find()->where([ 'id' => $companyId])->one();
        $companyName = $company->name;
        



        $sendMail = MailHelper::sendSchulungSuccessMail([
            'email' => Yii::$app->user->identity->getDecryptedEmail(),
            'salutation' => Yii::$app->user->identity->salutation,
            'firstname' => Yii::$app->user->identity->getDecryptedFirstname(),
            'lastname' => Yii::$app->user->identity->getDecryptedLastname(),
            'companyName' => (isset($companyName)) ? $company->name : '',
            'elearningModel' => $elearningModel
            ]);
        
        
        // Check if mail sent successfully
        return $sendMail;
    }
    
    
    /*
     * When schulung finiched then also update its Due date in user assigned table for this user
     *
    * @param int get user ID
    * @param int get schulung ID
    * @return bool
    */
    public static function updateAssignedUserDate(int $userId, int $elearningId) : bool
    {
        $assignedUsers = ElearningsHasUsers::find()
        ->where([ 'elearnings_id' => $elearningId, 'users_id' =>  $userId])
        ->one();
        
        
        if (!$assignedUsers) {
            Yii::warning("Could not Add Users Statistics. User with Elearning ID {$elearningId} not found.");
            return false;
        }
        
        $time = new \DateTime('now');
        $today = $time->format('Y-m-d');
        
        
        if(isset($assignedUsers->due_date) && $assignedUsers->due_date != '')
        {
            if($assignedUsers->repeat_training == 1 && $assignedUsers->repeat_interval != '')
            {
                $repeatInterval = $assignedUsers->repeat_interval;
                $repeatInterval = '+'.$repeatInterval.' months';
                
            }elseif($assignedUsers->repeat_training == 1 && $assignedUsers->repeat_interval == '')
            {
                $repeatInterval = '+1 month';
            }else{
                $repeatInterval = $repeatInterval = '+1 month';
            }
  
        }elseif($assignedUsers->repeat_interval != ''){
            
            $repeatInterval = $assignedUsers->repeat_interval;
            $repeatInterval = '+'.$repeatInterval.' months';
            
        }else {
            $repeatInterval = '+1 month';
        }
        
        $newDate =  date('Y-m-d', strtotime($repeatInterval, strtotime($today)));
        
        // Start with a transaction
        $transaction = Yii::$app->db->beginTransaction();
        
        // update due date entry
        $assignedUsers->due_date  = $newDate;
        $assignedUsers->system_assigned  = 1;
        
        // Catch exceptions
        try {
            // Try to save the entry
            if (!$assignedUsers->save()) {
                $transaction->rollBack();
                
                return false;
            }
            
            // Everything went right
            $transaction->commit();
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
     * Send elearning Assign mail to user
     *
     * @param $assignmentModel
     * @param $elearningModel
     * @return bool
     */
    public static function sendAssignMail($assignmentModel, $elearningModel) : bool
    {
        // Check if both models comming
        if (!$assignmentModel || !$elearningModel) {
            return false;
        }
        // Check if this user is exit
        if (!$User = User::findIdentity($assignmentModel->users_id)) {
            return false;
        }
        
        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
        $companyName = $company->name;

        $sendMail = MailHelper::sendElearningAssignMail([
            'email' => $User->getDecryptedEmail(),
            'salutation' => $User->salutation,
            'firstname' => $User->getDecryptedFirstname(),
            'lastname' => $User->getDecryptedLastname(),
            'bySalutation' => Yii::$app->user->identity->salutation,
            'byFirstname' => Yii::$app->user->identity->getDecryptedFirstname(),
            'byLastname' => Yii::$app->user->identity->getDecryptedLastname(),
            'companyName' => (isset($companyName)) ? $company->name : '',
            'assignmentModel' => $assignmentModel,
            'elearningModel' => $elearningModel
        ]);
        
        // Check if mail sent successfully
        return $sendMail;
    }
	
	    /**
     * get all the users from the Elearning assigned list table between dates
     *
     *
     * @return array
     */
    public static function getUsersAssignedList() : array
    {
        $time = new \DateTime('now');
        $today = $time->format('Y-m-d');
        $endDate =  date('Y-m-d', strtotime('+1 month', strtotime($today)));
        
        return ElearningsHasUsers::find()
        ->andWhere(['=', 'repeat_training', 1])
        ->andWhere(['=', 'due_date', $endDate])
        ->asArray()
        ->all();
    }
	
	/**
     * Send Schulung Repeat mail to user
     *
     * @return bool
     */
    public static function sendSchulungRepeatMail() 
    {
        // get all the users assignments
       $Usersassignments =  self::getUsersAssignedList();
       

       if(count($Usersassignments) > 0) 
       {
           foreach ($Usersassignments as $assignment)
           {
               // Check if this user is exit
               $User = User::findIdentity($assignment['users_id']);
               $elearningModel = Elearning::findById($assignment['elearnings_id']);
               //if ($User = User::findIdentity($assignment['users_id']) && $elearningModel = Elearning::findById($assignment['elearnings_id'])) 
               //if(1)
               //{
			   $statistics = ElearningStatistics::findLastStatisticsByElearningIdAndUserID($elearningModel->id, $User->id);

                   if ($statistics && $statistics['result'] == 1)
                   {
                       $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                       $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                       $companyName = $company->name;

					   $sendMail = MailHelper::sendSchulungAgainMail([
						   'email' => $User->getDecryptedEmail(),
						   'salutation' => $User->salutation,
						   'firstname' => $User->getDecryptedFirstname(),
						   'lastname' => $User->getDecryptedLastname(),
                           'companyName' => (isset($companyName)) ? $company->name : '',
						   'assignmentModel' => $assignment,
						   'elearningModel' => $elearningModel
					   ]);
					}
              // }
           } 
           
       }
       // Check if mail sent successfully
       return true;
    }

    /**
     * #####################Special Reminder####################
     */
    /**
     * get all the users from the Elearning assigned list table between dates
     *
     *
     * @return array
     */
    public static function getUsersAssignedListReminder() : array
    {
        $time = new \DateTime('now');
        $today = $time->format('Y-m-d');
        $endDate =  date('Y-m-d', strtotime('+1 month', strtotime($today)));

        return ElearningsHasUsers::find()
            ->where([
                'AND',
                [ '=', 'repeat_training', 1 ],
                [ '<=', 'due_date', $endDate ]
            ])
            ->asArray()
            ->all();
    }

    /**
     * Send Schulung Repeat mail to user
     *
     * @return bool
     */
    public function sendSchulungRepeatMailReminder() : bool
    {
        // get all the users assignments
        $Usersassignments =  self::getUsersAssignedListReminder();

        if(count($Usersassignments) > 0)
        {

            foreach ($Usersassignments as $assignment)
            {
                // Check if this user is exit
                if ($User = User::findIdentity($assignment['users_id']) && $elearningModel = Elearning::findById($assignment['elearnings_id']))
                {

                    $statistics = ElearningStatistics::findLastStatisticsByElearningIdAndUserID($assignment['elearnings_id'], $assignment['users_id']);

                    if ($statistics && $statistics['result'] == 1)
                    {

                        $User = User::findIdentity($assignment['users_id']);
                        $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                        $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                        $companyName = $company->name;
 

                        $sendMail = MailHelper::sendSchulungAgainMailReminder([
                            'email' => $User->getDecryptedEmail(),
                            'salutation' => $User->salutation,
                            'firstname' => $User->getDecryptedFirstname(),
                            'lastname' => $User->getDecryptedLastname(),
                            'companyName' => (isset($companyName)) ? $company->name : '',
                            'assignmentModel' => $assignment,
                            'elearningModel' => $elearningModel
                        ]);

                    }
                }
            }

        }
        // Check if mail sent successfully
        return true;
    }

    public function updateCompanies(mixed $companyIds): void
    {
        ElearningCompany::deleteAll(['elearning_id' => $this->id]);

        if (is_array($companyIds))
        {
            foreach ($companyIds as $companyId)
            {
                $elearningCompany = new ElearningCompany();
                $elearningCompany->elearning_id = $this->id;
                $elearningCompany->company_id = $companyId;
                $elearningCompany->save();
            }
        }
    }


       /**
     * Send true is it is valid
     *
     * @return bool
     */

    public static function getElearningStatus($elearningId) 
    {
        return self::find()
        ->where([ 'id' => $elearningId, 'status' =>  '1'])
        ->one();
    }    
}
