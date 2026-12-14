<?php

namespace frontend\components;

use common\models\gii\ElearningCompany;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Elearning;
use common\models\ElearningStatistics;
use common\models\gii\ElearningsHasUsers;
use common\models\gii\Elearnings;
use common\models\ActivityProtocol;
use frontend\models\SourceMessage;


class ElearningsTable extends Elearnings
{
    /** @var string $companyName Company name search field */
    public $companyName;

    /**
     * Search field rules
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['title', 'companyName'], 'string'],
            [['title', 'companyName'], 'safe']
        ];
    }

    /**
     * Create active data provider with filtered view from search model
     *
     * @param $params
     * @param $category
     * @return ActiveDataProvider
     */
    public function search($params, $category)
    {
        // Build query based on user role
        $query = self::beginQuery();

        if (Yii::$app->user->can('moderator') || ((Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')))) {
            $query = self::addModeratorQuery($query);
        } elseif (Yii::$app->user->can('user')) {
            $query = self::addUserQuery($query);
        }
        
        // Filter by category
        if ($category > 0) {
            $query->andWhere([
                    'AND',
                    [ '=', 'q.elearning_category_id', $category ]
                ]);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10
            ]
        ]);

        return $dataProvider;
    }

    /**
     * Content for Column
     * Returns icon for templates, published status or answered status based on Elearning settings and user
     * permission
     *
     * @param Elearning $model
     * @return string
     */
    public function contentStatus(Elearning $model) : string
    {

        if (Yii::$app->session->get('companyId')) {
            //return $this->contentAnswerStatus($model);
        }
        
        if (Yii::$app->user->can('updateQuestionnaire')) {
            return $this->contentPublishedStatus($model);
        }
        
        return '';

    }

    /**
     * Content for Column
     * Published status icon (Published or Draft)
     *
     * @param Elearning $model
     * @return string
     */
    public function contentPublishedStatus(Elearning $model) : string
    {
        switch ($model->getPublishedStatus()) {
            case Elearning::PUB_STATUS_DRAFT:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clock'
                ]);

                break;

            case Elearning::PUB_STATUS_PUBLISHED:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clipboard-check'
                ]);

                break;
        }

        return '';
    }

    /**
     * Content for column
     * Answering status
     *
     * @param Elearning $model
     * @return string
     */
    public function contentAnswerStatus(Elearning $model) : string
    {
        switch ($model->getAnsweredStatus()) {
            case Elearning::STATUS_OUTSTANDING:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-minus-square'
                ]);

                break;

            case Elearning::STATUS_IN_WORK:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clock'
                ]);

            case Elearning::STATUS_FINISHED:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clipboard-check'
                ]);

                break;
        }

        return '';
    }

    /**
     * Content for column
     * Title with link to view page (user/moderator view)
     *
     * @param Elearning $model
     * @return string
     */
    public function contentTitle(Elearning $model) : string
    {

        $translationCategoryTitle = SourceMessage::getTranslationCategory( $model->id, "elearning", "title" );
        $translationCategoryIntroduction = SourceMessage::getTranslationCategory( $model->id, "elearning", "introduction" );
        $translationCategoryDetails = SourceMessage::getTranslationCategory( $model->id, "elearning", "details" );
        $translationCategoryFinished = SourceMessage::getTranslationCategory( $model->id, "elearning", "finished" );
        $translationCategoryEmail_Text = SourceMessage::getTranslationCategory( $model->id, "elearning", "email_text" );
        


       


     

        $model->title = Yii::t($translationCategoryTitle, $model->title);
        $model->introduction = Yii::t($translationCategoryIntroduction, $model->introduction);
        $model->details = Yii::t($translationCategoryDetails, $model->details);
        $model->finished = Yii::t($translationCategoryFinished, $model->finished);
        $model->email_text = Yii::t($translationCategoryEmail_Text, $model->email_text);

        $title = $model->title;
        //$title = Yii::t('app_db', $title);
        $title = '<h3>'.$title.'</h3>';
        $introduction = $model->introduction;
        //$introduction = Yii::t('app_db', $introduction);
        
        $introduction =  Html::decode($introduction);
        

        $title = Html::a($title, Url::to(['view', 'id' => $model->id]), [
            'data' => [
                'pjax' => '0',
            ]
        ]);
        
     
        return $title. '<br>'.$introduction;
    }

    /**
     * Content for column
     * Title with link to update page (admin view)
     *
     * @param Elearning $model
     * @return string
     */
    public function contentTitleUpdate(Elearning $model) : string
    {

        
        $translationCategoryTitle = SourceMessage::getTranslationCategory( $model->id, "elearning", "title" );
        $translationCategoryIntroduction = SourceMessage::getTranslationCategory( $model->id, "elearning", "introduction" );
        $translationCategoryDetails = SourceMessage::getTranslationCategory( $model->id, "elearning", "details" );
        $translationCategoryFinished = SourceMessage::getTranslationCategory( $model->id, "elearning", "finished" );
        $translationCategoryEmail_Text = SourceMessage::getTranslationCategory( $model->id, "elearning", "email_text" );
        
  

        $model->title = Yii::t($translationCategoryTitle, $model->title);
        $model->introduction = Yii::t($translationCategoryIntroduction, $model->introduction);
        $model->details = Yii::t($translationCategoryDetails, $model->details);
        $model->finished = Yii::t($translationCategoryFinished, $model->finished);
        $model->email_text = Yii::t($translationCategoryEmail_Text, $model->email_text);

        
        $title = $model->title;
        $title = '<h3>'.$title.'</h3>';
        $introduction = $model->introduction;
        
        $introduction =  Html::decode($introduction);

        $title = Html::a($title, Url::to(['update', 'id' => $model->id]), [
            'data' => [
                'pjax' => '0',
            ]
        ]);
        
        return $title. '<br>'.$introduction;
    }

    /**
     * Content for column
     * Assigned user and icon for modal with user assignment form
     *
     * @param Elearning $model
     * @return string
     */
    public function contentAssignee(string $url, Elearning $model, int $id) : string
    {
        $content = '';
        $title = Yii::t('app', 'Mitarbeiter zuweisen');
        $class = 'btn elearning-update-button ';
        
        // check if already Elearning assigned to any User of this company
        if(Yii::$app->session->get('companyId'))
        {
            $companyId = Yii::$app->session->get('companyId');
            $ElearningIDList =  Elearning::getAssignedElearningIdsForCompany($companyId);
            if (is_array($ElearningIDList) && in_array($id, $ElearningIDList))
            {
                $class = $class.' assigne-users';
                
                $userId = Yii::$app->user->id;
                $userAssigned =  Elearning::getUserAssigned($id, $userId);
                if (!empty($userAssigned) && isset($userAssigned['due_date'])) {
                    $dueDate = $userAssigned['due_date'];
                    $time = new \DateTime('now');
                    $today = $time->format('Y-m-d');
                    if (strtotime($dueDate) < strtotime($today))
                        $class = $class.' due-date-old';
                }
            }
            
            
        }
        
        
        // The assign button
        if (Yii::$app->user->can('assignElearning') || ((Yii::$app->user->can('changeIdentity') && (int)Yii::$app->session->get('companyId'))) ) {
            $content .= Html::a(
                '<span class="'.$class.'">'.$title.'</span>',
                Url::to(['elearning/assign', 'id' => $model->id]),
                [
                    'class' => 'questionnaire-assign-user elearning-user-buttons',
                    'role' => 'button',
                    'title' => Yii::t('app', 'Mitarbeiter zuweisen'),
                    'aria-label' => Yii::t('app', 'Mitarbeiter zuweisen'),
                ]
            );
        }

        // Show name of assignee
        /* if ($assignee = $model->getAssignee()) {
            $content .= " {$assignee->getDecryptedFirstname()}";
            $content .= " {$assignee->getDecryptedLastname()}";
        } */

        return $content;
    }

    /**
     * Content for column
     * Assigned at date
     *
     * @param Elearning $model
     * @return string
     * @throws \yii\base\InvalidConfigException
     */
    public function contentAssignedAt(Elearning $model)
    {
        if ($assignee = $model->getAssignee()) {
            return Yii::$app->formatter->asDate($assignee->assigned_at);
        }

        return '';
    }

    /**
     * Content for column
     * Last update based on last answer for view as user or moderator
     *
     * @param Elearning $model
     * @return string
     */
    public function contentLastAnswer(Elearning $model) : string
    {
        // Get company by current user
        if (!$companyId = Yii::$app->session->get('companyId')) {
            return '';
        }

        // Get last answer
        $answerDate = ArrayHelper::getValue($model->getLastAnswer($companyId), 'updated_at');

        try {
            if (!empty($answerDate)) {
                return Yii::$app->formatter->asDate($answerDate);
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return '';
    }

    /**
     * Content for column
     * Last update based on last administrative change
     *
     * @param Elearning $model
     * @return string
     */
    public function contentLastChange(Elearning $model) : string
    {
        // Get last change
        $lastChange = $model->getLastChange();

        try {
            if (!empty($lastChange)) {
                return Yii::$app->formatter->asDate($lastChange);
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return '';
    }

    /**
     * Content for column
     * Due date for assignment
     *
     * @param Elearning $model
     * @return string
     */
    public function contentDueDate(Elearning $model) : string
    {
        try {
            if ($assignee = $model->getAssignee()) {
                return Yii::$app->formatter->asDate($assignee->due_date);
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return '';
    }

    /**
     * Content for column
     * Company name for company specific Elearnings
     *
     * @param Elearning $model
     * @return string
     */
    public function contentCompany(Elearning $model) : string
    {
        try {
            if ($model->company) {
                return $model->company->name;
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return '';
    }

    /**
     * Button for action column
     * Button to modal with activity protocol
     *
     * @param string $url
     * @param Elearning $model
     * @param int $id
     * @return string
     */
    public function buttonProtocol(string $url, Elearning $model, int $id) : string
    {
        if (Yii::$app->session->get('companyId') && Yii::$app->user->can('moderator')) {
            $title = Html::encode(Yii::t('app', 'Änderungshistorie'));

            return Html::a(
                '<span class="row-action fas fa-history"></span>',
                '#modal-company--history',
                [
                    'class' => 'modal-company--history--button',
                    'data' => [
                        'toggle' => 'modal',
                        'target' => '#modal-company--history',
                        'url' => Url::to(['protocols/view', 'id' => $id])
                    ],
                    'title' => $title,
                    'role' => 'button',
                    'aria-label' => $title,
                ]
            );
        }

        return '';
    }


    /**
     * Button for action column
     * Link to view or update page based on user permission
     *
     * @param string $url
     * @param Elearning $model
     * @param int $id
     * @return string
     */
    public function buttonUpdate(string $url, Elearning $model, int $id) : string
    {
        $return = '';
        if (  (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin'))  && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')))  
        {
            $url = Url::to(['elearning/update', 'id' => $id ]);
            $title = Yii::t('app', "Bearbeiten");
            $button = '<span class="fas fa-pencil-alt elearning-admin-buttons"></span>';
            $class = 'row-action ';
            
            // The button
            return Html::a(
                    $button,
                    $url,
                    [
                        'class' => $class,
                        'role'  => 'button',
                        'title' => $title,
                        'aria-label' => $title,
                        'data'  => [
                            'pjax' => '0'
                        ]
                    ]
                );
            
        } else {
            
            
            $url = Url::to(['elearning/view', 'id' => $id ]);
            $title = Yii::t('app', "Teilnehmen");
            $button = '<span class="btn elearning-update-button">'.$title.'</span>';
            $class = 'row-action elearning-user-buttons';
            
            // Get company from user and find last statistic
            if ( ($companyId = intval(Yii::$app->session->get('companyId'))) && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')))
            {
                // get currect user ID
                $user = Yii::$app->user->id;
                
                
                // check if this user is assigned elearning
                
                if(!Elearning::isUserAssigned($id, $user) && !(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')))
                 {
                     return false;
                 }

                 if(Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))
                 {
                    $return .= '';
                    $button = '<span class="btn elearning-update-button button-due-date-passed">' . $title . '</span>';
                    // The button
                    return $return . Html::a(
                        $button,
                        $url,
                        [
                            'class' => $class,
                            'role'  => 'button',
                            'title' => $title,
                            'aria-label' => $title,
                            'data'  => [
                                'pjax' => '0'
                            ]
                        ]
                        );
                                      
                }
  
                // get ElearninghasUser data for this user
                $assignUser = Elearning::findElearningAssignmentByUserId($id, $user);
                
                $usersLastStatistic = ElearningStatistics::findLastStatisticsByElearningIdAndUserID($id, Yii::$app->user->id);

                $today = time();
                $dueDate = self::nextTeilnehmen($id, Yii::$app->user->id);

                if ($assignUser['system_assigned'] == 0)
                {
                    if ($today < strtotime($dueDate))
                    {
                        $return .= '<p class="due-date-coming">'. Yii::t('elearning_index' , 'Die Teilnahme an diesem Training ist f&auml;llig bis zum ') . date("d-m-Y", strtotime($assignUser['due_date'])) . '</p>';
                        $button = '<span class="btn elearning-update-button">' . $title . '</span>';

                    }
                    elseif ($today > strtotime($dueDate))
                    {
                        $return .= '<p class="due-date-passed">'. Yii::t('elearning_index' , 'Die Teilnahme an diesem Training ist f&auml;llig bis zum ') . date("d-m-Y", strtotime($assignUser['due_date'])) . '</p>';
                        $button = '<span class="btn elearning-update-button button-due-date-passed">' . $title . '</span>';

                    }
                }

                if ($usersLastStatistic && $usersLastStatistic['result'] == 1 && $usersLastStatistic['status'] == 3)
                {
                    if ($assignUser['repeat_training'] == 0)
                    {
                        return '<p class="result-pass"><i class="fas fa-check-square correct-field"></i></p>';
                    }

                    $nextPendingDate = date('Y-m-d', strtotime('-1 month', strtotime($dueDate)));

                    // if there is not repeat training select then after completed once no need to take it again.
                    if ($today < strtotime($nextPendingDate))
                    {
                        return '<p class="result-pass"><i class="fas fa-check-square correct-field"></i>'.Yii::t('elearning_index', 'Sie k&ouml;nnen erneut ab dem')." ". $nextPendingDate .Yii::t('elearning_index',' teilnehmen').'</p>';
                    }

                    $return .= '<p class="due-date-coming">Die n&auml;chste Teilnahme an diesem Training ist f&auml;llig bis zum ' . date("d-m-Y", strtotime($assignUser['due_date'])) . '</p>';
                }
            }
            
            // The button
            return $return . Html::a(
                $button,
                $url,
                [
                    'class' => $class,
                    'role'  => 'button',
                    'title' => $title,
                    'aria-label' => $title,
                    'data'  => [
                        'pjax' => '0'
                    ]
                ]
                );
                        
        }
        
    }

    /**
     * Button for action column
     * Link to Elearning duplicate action
     *
     * @param string $url
     * @param Elearning $model
     * @param int $id
     * @return string
     */
    public function buttonDuplicate(string $url, Elearning $model, int $id)
    {
        if (!Yii::$app->user->can('createElearning') || Yii::$app->session->get('companyId')) {
            return '';
        }

        // Tooltip
        $title = Yii::t('app', "Duplizieren");

        // Target
        $url = Url::to(['duplicate', 'id' => $id]);

        // The button
        return Html::a(
            '<span class="fas fa-clone"></span>',
            $url,
            [
                'class' => 'row-action',
                'role'  => 'button',
                'title' => $title,
                'aria-label' => $title,
                'data'  => [
                    'pjax' => '0'
                ]
            ]
        );
    }

    /**
     * Button for action column
     * Link to modal for Elearning deletion
     *
     * @param string $url
     * @param Elearning $model
     * @param int $id
     * @return string
     */
    public function buttonDelete(string $url, Elearning $model, int $id) : string
    {
        if (!Yii::$app->user->can('deleteElearning')) {
            return '';
        }

        // Check if is company owned Elearning
        $companyId = Yii::$app->session->get('companyId');
        if (!Yii::$app->user->can('updateElearning') && $model->company_id !== $companyId) {
            return '';
        }

        if ( Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId')) {  //if Admin as Moderator then: not delete button available
            return '';
        }




        // Tooltip
        $title = Yii::t('app', 'Löschen');

        // Confirm modal content
        $confirm = Yii::t(
            'elearnings',
            'E-learning <b>{title}</b> wirklich löschen?',
            [
                'title' => $model->title
            ]
        );

        // The button
        return Html::a(
            '<span class="fas fa-trash elearning-admin-buttons"></span>',
            $url,
            [
                'class' => 'row-action',
                'role'  => 'button',
                'data'  => [
                    'pjax' => '0',
                    'toggle' => 'modal',
                    'target' => '#deleteModal',
                    'label' => Yii::t('app', 'E-learning wirklich löschen?'),
                    'content' => $confirm,
                    'delete-class' => 'questionnaire-delete',
                    'url' => $url,
                    'tooltip' => 'tooltip'
                ],
                'title' => $title
            ]
        );
    }

    /**
     * Button for action column
     * Icon for mobile swipe open
     *
     * @param string $url
     * @param Elearning $model
     * @param int $id
     * @return string
     */
    public function buttonExpandMobileIcon(string $url, Elearning $model, int $id) : string
    {
        return Html::a(
            '<span class="mobile-status fas fa-ellipsis-v" aria-hidden="true"></span>',
            null,
            [
                'class' => 'responsive-status',
                'role' => 'button',
            ]
        );
    }

    /**
     * Global settings for all table queries
     *
     * @return ActiveQuery
     */
    private static function beginQuery()
    {
        // Status filter
        $status = [Elearning::PUB_STATUS_PUBLISHED];
      
        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftElearning') && !((Yii::$app->user->can('changeIdentity') &&  (int)Yii::$app->session->get('companyId'))) ) {
            $status[] = Elearning::PUB_STATUS_DRAFT;
        }

        return Elearning::find()
            ->alias('q')
            ->where([ 'q.status' => $status ]);
    }

    /**
     * Filters for user role
     *
     * @return ActiveQuery
     */
    private static function addModeratorQuery($query)
    {
        
        return $query
            ->leftJoin(
                ElearningCompany::tableName() . ' ec',
                'ec.elearning_id = q.id'
            )

            // Only global or current companies specific Elearnings
            ->andWhere([
                'OR',
                [ '=', 'ec.company_id', Yii::$app->session->get('companyId') ],
                [ 'IS', 'ec.company_id', null ]
            ]);
            
    }

    /**
     * Filters for user role
     *
     * @return ActiveQuery
     */
    private static function addUserQuery($query)
    {

        return $query
            ->innerJoin(
                ElearningsHasUsers::tableName() . ' qhu',
                'qhu.elearnings_id = q.id'
            )

            // Only assigned to current user
            ->andWhere([
                'AND',
                [ '=', 'qhu.users_id', Yii::$app->user->id ],
                [ '=', 'qhu.relation_type', Elearning::ASSIGNMENT_TYPE_EDITOR ]
            ])

            ->leftJoin(
                ElearningCompany::tableName() . ' ec',
                'ec.elearning_id = q.id'
            )

            // Only global or current companies specific Elearnings
            ->andWhere([
                'OR',
                [ '=', 'ec.company_id', Yii::$app->session->get('companyId') ],
                [ 'IS', 'ec.company_id', null ]
            ]);

    }
    
    /**
     * next tailnehmen date
     *
     * @return ActiveQuery
     */
    /**
     * next tailnehmen date
     *
     * @return ActiveQuery
     */
    public static function nextTeilnehmen(int $elearningId, int $userId)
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
}
