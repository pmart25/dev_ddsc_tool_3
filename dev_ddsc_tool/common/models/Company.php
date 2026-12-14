<?php
declare(strict_types=1);

namespace common\models;


use common\components\MailHelper;
use common\models\gii\AuthAssignment;
use common\models\gii\CompaniesHasUsers;
use common\models\gii\CompaniesQuestionnairesFinish;
use common\models\gii\Industries;
use common\models\gii\UsersHasCompanies;
use common\models\gii\Companies as giiCompanies;
use Yii;
use yii\helpers\ArrayHelper;


/**
 * Class Company
 * @package common\models
 *
 * @property-read Document[] $documents
 */
class Company extends giiCompanies
{
    public const FIELD_ID = 'id';

    public const RELATION_NAME = 'companies';

    public const DOCUMENTS_RELATION_NAME = 'documents';
 
    /** @var int STATUS_INVITED */
    const STATUS_INVITED = 1;

    /** @var int STATUS_ACTIVE */
    const STATUS_ACTIVE = 2;

    /** @var User|null $contact */
    private $contact;

    /** @var User|null $moderatorActive */
    private $moderatorActive;
    
    /** @var User|null $moderatorInactive */
    private $elearning;
	
	/** @var int INTERNAL_STATUS_ACTIVE */
    const INTERNAL_STATUS_ACTIVE = 0;
    
    /** @var int INTERNAL_STATUS_INACTIVE */
    const INTERNAL_STATUS_INACTIVE = 1;
    
    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return [
            self::SCENARIO_DEFAULT => [
                'id',
                'name',
                'street',
                'street_number',
                'city',
                'zip_code',
                'phone',
                'fax',
                'url',
                'industry_id'
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
		// Status field
            ['status', 'default', 'value' => self::INTERNAL_STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::INTERNAL_STATUS_ACTIVE, self::INTERNAL_STATUS_INACTIVE]],
            // Zip
            [['zip_code'], 'string', 'max' => 5]
        ]);
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'name' => Yii::t('app', 'Firmenname'),
            'street' => Yii::t('app', 'Straße'),
            'street_number' => Yii::t('app', 'Hausnummer'),
            'city' => Yii::t('app', 'Ort'),
            'zip_code' => Yii::t('app', 'PLZ'),
            'country' => Yii::t('app', 'Land'),
            'phone' => Yii::t('app', 'Telefon'),
            'fax' => Yii::t('app', 'Telefax'),
            'url' => Yii::t('app', 'Internet'),
            'created_at' => Yii::t('app', 'Erstellt am'),
            'updated_at' => Yii::t('app', 'Aktualisiert am'),
			'status' => Yii::t('app', 'Status'),
            'industry_id' => Yii::t('app', 'Branche'),
        ]);
    }

    /**
     * @return array|null|\yii\db\ActiveRecord
     */
    public function getModerator()
    {
        return $this->getUsers()
            ->innerJoin('auth_assignment', 'users.id=auth_assignment.user_id')
            ->where(['auth_assignment.item_name' => User::ROLE_MODERATOR, 'status' => User::STATUS_ACTIVE])
            ->limit(1)
            ->one();
    }

    /**
     * Find company by id
     *
     * @param int $id
     *
     * @return array|null|\yii\db\ActiveRecord|Company
     */
    public static function findIdentity(int $id)
    {
        return self::find()->where([ 'id' => $id ])->limit(1)->one();
    }

    /**
     * Get companies with their industry by user
     *
     * @param int $userId
     *
     * @return array|\yii\db\ActiveRecord[]
     */
    public static function findCompaniesByUserId(int $userId)
    {
        return self::find()
            ->innerJoin(
                CompaniesHasUsers::tableName(),
                CompaniesHasUsers::tableName().'.company_id = '.Company::tableName().'.id'
            )
            ->where([
                'AND',
                [ '=', CompaniesHasUsers::tableName().'.user_id', $userId ]
            ])
            ->with('industry')
            ->all();
    }

    /**
     * Gets the available industries
     *
     * @return array
     */
    public static function getIndustries(): array
    {
        return Industries::find()->orderBy('name')->asArray()->all();
    }
    /**
     * Gets the companies which are send Email for their questionnaires finished.
     *
     * @return array
     */
    public static function getQuestionnairesFinish(): array
    {
        return CompaniesQuestionnairesFinish::find()->orderBy('company_id')->asArray()->all();
    }

    /**
     * Gets the companies of this user assigned
     *
     * @param int $id user id
     *
     * @return array
     */
    public static function getUsertoCompanies($id): array
    {
        return UsersHasCompanies::find()
        ->where([
            'user_id' => $id
        ])
        ->asArray()
        ->all();
    }
    /**
     * Get primary (first) contact of role moderator
     *
     * @return array|null|\yii\db\ActiveRecord|User
     */
    public function getContact()
    {
        // Check if contact person has already been fetched for current company
        if ($this->contact !== null) {
            return $this->contact;
        }

        // Fetch user
        $this->contact = User::find()
            ->innerJoin(
                CompaniesHasUsers::tableName(),
                CompaniesHasUsers::tableName().'.user_id = '.User::tableName().'.id'
            )
            ->innerJoin(
                AuthAssignment::tableName(),
                AuthAssignment::tableName().'.user_id = '.User::tableName().'.id'
            )
            ->where([
                'AND',
                [ '=', CompaniesHasUsers::tableName().'.company_id', $this->id ],
                [ '=', AuthAssignment::tableName().'.item_name',     User::ROLE_MODERATOR ]
            ])
            ->limit(1)
            ->one();

        return $this->contact;
    }

    /**
     * Get Users (Moderators and Users)
     *
     * @return array|null|\yii\db\ActiveRecord|User
     */
    public function getModerators()
    {
        // Check if users has already been fetched for current company
        if ($this->moderatorActive !== null) {
            return $this->moderatorActive;
        }
        $userList = 'Moderatoren: ';
        // Fetch user
        $moderators = User::find()
        ->innerJoin(
            CompaniesHasUsers::tableName(),
            CompaniesHasUsers::tableName().'.user_id = '.User::tableName().'.id'
            )
            ->innerJoin(
                AuthAssignment::tableName(),
                AuthAssignment::tableName().'.user_id = '.User::tableName().'.id'
                )
                ->where([
                    'AND',
                    [ '=', CompaniesHasUsers::tableName().'.company_id', $this->id ],
                    [ '=', AuthAssignment::tableName().'.item_name',     User::ROLE_MODERATOR ]
                ])
                ->asArray()
                ->all();
                
                if (count((array)$moderators)) {
                    
                    $total = 0;
                    foreach ($moderators as $moderator){
                        if ($moderator['status'] == User::STATUS_ACTIVE && $moderator['password_hash'] != NULL)
                            $total++;
                    }
                    $userList .= $total.'('.count((array)$moderators).')';
                    
                }
                
                
                $users = User::find()
                ->innerJoin(
                    CompaniesHasUsers::tableName(),
                    CompaniesHasUsers::tableName().'.user_id = '.User::tableName().'.id'
                    )
                    ->innerJoin(
                        AuthAssignment::tableName(),
                        AuthAssignment::tableName().'.user_id = '.User::tableName().'.id'
                        )
                        ->where([
                            'AND',
                            [ '=', CompaniesHasUsers::tableName().'.company_id', $this->id ],
                            [ '=', AuthAssignment::tableName().'.item_name',     User::ROLE_USER ]
                        ])
                        ->asArray()
                        ->all();
                        
                        $userList .= '<br>Benutzer: ';
                        if (count((array)$users)) {
                            
                            $totaluser = 0;
                            foreach ($users as $user){
                                if ($user['status'] == User::STATUS_ACTIVE && $user['password_hash'] != NULL)
                                    $totaluser++;
                            }
                            $userList .= $totaluser.'('.count((array)$users).')';
                            
                        }
                        
                        $this->moderatorActive = $userList;
                        return $this->moderatorActive;
    }
    
    /**
     * �bersicht for the Elearning
     *
     * @return string
     */
    public function getElearningsInfo()
    {
        // Check if users has already been fetched for current company
        if ($this->elearning !== null) {
            return $this->elearning;
        }
        
        $assignedUsers = 0;
        $completed  = 0;
        
        // Get current users company
        // Find a company total users
        if ($this->id && $users = User::findUsersByCompanyId($this->id))
        {
            foreach ($users as $user)
            {
                $userElearnings = Elearning::findAllElearningsAssignedByUserId($user->id);

                if (\count((array)$userElearnings) > 0)
                {
                    $assignedUsers++;

                    foreach ($userElearnings as $userElearning)
                    {
                        $elearning_id = \intval($userElearning['elearnings_id']);

                        $statistics = ElearningStatistics::findLastStatisticsByElearningIdAndUserID($elearning_id, $user->id);

                        if ($statistics && $statistics['result'] == 1)
                        {
                            $completed++;
                        }
                    }
                }
            }
        }
        
        $this->elearning = 'Abgeschlossen:<br>' . $completed . ' / '. $assignedUsers;
        return $this->elearning;
    }
    
    /**
     * Get the users from the company by the user id
     *
     * @param int $userId
     *
     * @return array|\yii\db\ActiveRecord[]
     */
    public static function getCompanyUsersByUserId(int $userId)
    {
        //Get the company Id from the user
        $user = User::find()->where(['id' => $userId])->with('companies')->asArray()->one();
        
        $companyUsers = User::find()
            ->innerJoin(
                CompaniesHasUsers::tableName(),
                CompaniesHasUsers::tableName().'.user_id = '.User::tableName().'.id'
            )
            ->where([
                'AND',
                [ '=', CompaniesHasUsers::tableName().'.company_id', Yii::$app->session->get('companyId') ]
            ])
            ->asArray()
            ->all();

        return $companyUsers;
    }
	
	    /**
     * Add entry if this moderator click on the button to finish questionnnaires Erfassung 
     * @param $companyId
     * @return bool
     */
    public static function companyQuestionnairesFinish()
    {
        try {
            //now save the connection user to company who Finished questionnaires
            $companyFinish = new CompaniesQuestionnairesFinish();
            $companyFinish->company_id = Yii::$app->session->get('companyId');
            $companyFinish->user_id = Yii::$app->user->id;
            
            if($companyFinish->save())
            {
                self::sendfinishMail();
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if the given user company has finished questionnaire
     *
     *
     * @return bool
     */
    public static function isQuestionnairesFinish() : bool
    {
        return CompaniesQuestionnairesFinish::find()
        ->where([
            'company_id' => Yii::$app->session->get('companyId')
        ])
        ->exists();
    }
    
    /**
     * Send User questionnaires Finished Email to administrator
     *
     * @return bool
     */
    public static function sendfinishMail() : bool
    {

        // Check if this user is exit
        if (!$User = User::findIdentity(Yii::$app->user->id)) {
            return false;
        }
        // Check if this user company exit
        if (!$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            return false;
        }

        //$userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $this->id])->one();
        //$company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
        $companyName = $company->name;     

        $sendMail = MailHelper::sendQuestionnaireFinishMail([
            'email' => $User->getDecryptedEmail(),
            'salutation' => Yii::$app->user->identity->salutation,
            'firstname' => Yii::$app->user->identity->getDecryptedFirstname(),
            'lastname' => Yii::$app->user->identity->getDecryptedLastname(),
            'companyName' => (isset($companyName)) ? $company->name : '',
            'company' => $company
            
        ]);
        
        // Check if mail sent successfully
        return $sendMail;
    }
    
    /**
     * next tailnehmen date
     *
     * @return ActiveQuery
     */
    /**
     * next tailnehmen date
     *
     */
    private function elearningnextTeilnehmen($elearningId, int $userId)
    {
        $time = new \DateTime('now');
        $today = $time->format('Y-m-d H:i:s');
        
        // get ElearninghasUser data for this user
        $assignUser = Elearning::findElearningAssignmentByUserId($elearningId, $userId);
        
        if (!$assignUser)
        {
            Yii::warning("Could not Add Users Statistics. User with Elearning ID {$elearningId} not found.");
            return  date('Y-m-d', strtotime($today));
        }
        
        
        if ($assignUser['due_date'] != '')
            return  date('Y-m-d', strtotime($assignUser['due_date']));
            else
                return  date('Y-m-d', strtotime($today));
                
    }

    /**
     * Company PDF file exist.
     * @return bool
     */
    public static function AVcontractexist()
    {
        // Get user
        if (!Yii::$app->session->get('companyId') || !$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            return false;
        }
        $file = '../../uploads/companies-pdf/users-uploads/'.$company->id.'.pdf';
        
        if(file_exists($file))
            return True;
       else
           return false;
    }
    
    /**
     * Send Company PDF mail to Administrator when Moderator upload file
     *
     * @return bool
     */
    public function sendCompanyPdfMail() : bool
    {
        // Get user
        if (!$user = User::findIdentity(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
            return $this->goHome();
        }
        
        
        // Get user
        if (!Yii::$app->session->get('companyId') || !$company = Company::findIdentity((int)Yii::$app->session->get('companyId'))) {
            Yii::$app->session->setFlash('error', Yii::t('app', 'Der Benutzer wurde nicht gefunden.'));
            return $this->goHome();
        }
        $file = '../../uploads/companies-pdf/users-uploads/'.$company->id.'.pdf';
        
        if (!file_exists($file))
             $file = '';
                
                $userCompany = CompaniesHasUsers::find()->where([ 'user_id' => $User->id])->one();
                $company = Company::find()->where([ 'id' => $userCompany->company_id])->one();
                $companyName = $company->name;

                // Send mail
                $sendMail = MailHelper::sendCompanyPdfUploadMail([
                    'email' => $user->getDecryptedEmail(),
                    'salutation' => $user->salutation,
                    'firstname' => $user->getDecryptedFirstname(),
                    'lastname' => $user->getDecryptedLastname(),
                    'company' => (isset($company)) ? $company: '',
                    'companyName' => (isset($companyName)) ? $company->name : '',
                    'file' => (file_exists($file)) ? $file: ''
                    
                ]);
                
                // Check if mail sent successfully
                return $sendMail;
    }
}
