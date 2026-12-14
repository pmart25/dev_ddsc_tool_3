<?php

namespace frontend\components;

use common\models\Answer;
use common\models\AnswerField;
use common\models\AnswerGroup;
use common\models\gii\CompaniesHasUsers;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Company;
use common\models\Questionnaire;
use common\models\Question;
use common\models\AnswerFieldHasQuestionnaire;
use common\models\gii\QuestionnairesHasUsers;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\ViewAnswersByCompany;
use common\models\ViewAnswerByCompany;
use common\models\gii\Questionnaires;

class QuestionnairesTable extends Questionnaires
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
        $query = null;
        if ((Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')  || Yii::$app->user->can('restrictedadmin'))
            && !(( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId')))) {
            $query = self::listQueryAdmin();
        } elseif (Yii::$app->user->can('moderator') || ( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))) {
            $query = self::listQueryModerator();
        } elseif (Yii::$app->user->can('user')) {
            $query = self::listQueryUser();
        }

        // Filter by category


        if ($category > 0) {
            $query->leftJoin(
                Questionnaire::tableName() . ' q_cat',
                'q_cat.id = q.template_id'
            )->andWhere([
                'OR',
                [ '=', 'q.questionnaire_category_id', $category ],
                [ '=', 'q_cat.questionnaire_category_id', $category ]
            ]);
            
        }

     


        // Make templates appear at the top of the list
        $query->joinWith([ 'company c' ])
            ->orderBy([ 'q.is_template' => SORT_DESC ]);



        // Load search params
        if (!Yii::$app->session->get('companyId')) {
            
            if ($this->load($params) && $this->validate()) {
                // Apply filters from search form
                $query->andFilterWhere(['like', 'q.title', $this->title])
                    ->andFilterWhere(['like', 'c.name', $this->companyName]);
            }

            // Filter company specific questionnaires from list by default
            if (empty($this->companyName)) {
                $query->andWhere(['IS', 'c.name', null]);
            }
        }
  
      /*
        if (Yii::$app->user->can('moderator')) //moderator shall not see the Category = 13 ; in Datenerfassung
        {
           $query->andFilterWhere([ '!=', 'q.questionnaire_category_id', 13 ]);

        } 
      */

      $query->andFilterWhere(['OR', ['!=', 'q.template_id', '892'], [ '!=', 'q.questionnaire_category_id', 13 ]]);
       

        // Create the data provider for the table
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            
            'pagination' => [
                'pageSize' => 10
          
            ],
            
            /*
            'sort' => [
            'defaultOrder' => ['sort' => SORT_ASC]  
            ],
            */
        ]);

        return $dataProvider;
    }



    /**
     * Create active data provider with filtered view from search model for DataProtection
     *
     * @param $params
     * @param $category
     * @return ActiveDataProvider
     */
    public function searchDataProtection($params, $category)
    {
        // Build query based on user role
        $query = null;
        if (Yii::$app->user->can('superadmin')  && !( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))  || 
        Yii::$app->user->can('admin') && !( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))  
        || Yii::$app->user->can('restrictedadmin')) {
            $query = self::listDataProtectionQueryAdmin();
        } elseif (Yii::$app->user->can('moderator') || 
        ( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))) {
            $query = self::listQueryModerator();
        } elseif (Yii::$app->user->can('user')) {
            $query = self::listQueryUser();
        }

        // Filter by category
        if ($category > 0) {
            $query->leftJoin(
                Questionnaire::tableName() . ' q_cat',
                'q_cat.id = q.template_id'
            )->andWhere([
                'OR',
                [ '=', 'q.questionnaire_category_id', $category ],
                [ '=', 'q_cat.questionnaire_category_id', $category ]
            ]);
        }


        // Make templates appear at the top of the list
        $query->joinWith([ 'company c' ])
            ->orderBy([ 'q.is_template' => SORT_DESC ]);


        $query->andFilterWhere(['OR', ['=', 'q.template_id', '892'], [ '=', 'q.questionnaire_category_id', 13 ]]);

        // Create the data provider for the table
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10
            ]
        ]);

        return $dataProvider;
    }

   /**
     * Create active data provider with filtered view for search model of Dashboard
     *
     * @param $params
     * @param $category
     * @return ActiveDataProvider
     */
    public function searchDashboard($params, $category)
    {
        // Build query based on user role
        $query = null;
        if (Yii::$app->user->can('superadmin')  && !( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))  || 
        Yii::$app->user->can('admin') && !( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))  
        || Yii::$app->user->can('restrictedadmin')) {
            $query = self::listDataProtectionQueryAdmin();
        } elseif (Yii::$app->user->can('moderator') || 
        ( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId'))) {
            $query = self::listQueryModerator();
        } elseif (Yii::$app->user->can('user')) {
            $query = self::listQueryUser();
        }

        // Filter by category
        if ($category > 0) {
            $query->leftJoin(
                Questionnaire::tableName() . ' q_cat',
                'q_cat.id = q.template_id'
            )->andWhere([
                
                ['=', 'q.template_id', '892'],
                [ '=', 'q_cat.questionnaire_category_id', 13 ]
            ]);
        }


        // Make templates appear at the top of the list
        $query->joinWith([ 'company c' ])
            ->orderBy([ 'q.is_template' => SORT_DESC ]);


        //$query->andFilterWhere(['OR', ['=', 'q.template_id', '892'], [ '=', 'q.questionnaire_category_id', 13 ]]);

        // Create the data provider for the table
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
     * Returns icon for templates, published status or answered status based on questionnaire settings and user
     * permission
     *
     * @param Questionnaire $model
     * @return string
     */
    public function contentStatus(Questionnaire $model) : string
    {
        if ($model->is_template) {
            return Html::tag('span', '', [
                'class' => 'row-status fas fa-plus-square'
            ]);
        }

        if (Yii::$app->session->get('companyId')) {
            return $this->contentAnswerStatus($model);
        }

        if (Yii::$app->user->can('updateQuestionnaire')) {
            return $this->contentPublishedStatus($model);
        }
        
        return '';
    }

    


    /**
     * Content for Column in dataBreach
     * Returns icon for templates, published status or answered status based on questionnaire settings and user
     * permission
     *
     * @param Questionnaire $model
     * @return string
     */
    public function dataBreachStatusFormat(Questionnaire $model) : string
    {
        if ($model->is_template) {
            return Html::tag('span', '', [
                'class' => 'row-status fas fa-plus-square'
            ]);
        }

        if (Yii::$app->session->get('companyId')) {
            return $this->dataBreachAnswerStatusFormat($model);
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
     * @param Questionnaire $model
     * @return string
     */
    public function contentPublishedStatus(Questionnaire $model) : string
    {
        switch ($model->getPublishedStatus()) {
            case Questionnaire::PUB_STATUS_DRAFT:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clock'
                ]);

                break;

            case Questionnaire::PUB_STATUS_PUBLISHED:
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
     * @param Questionnaire $model
     * @return string
     */
    public function contentAnswerStatus(Questionnaire $model) : string
    {
        switch ($model->getAnsweredStatusTable()) {
            case Questionnaire::STATUS_OUTSTANDING:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-minus-square'
                ]);

                break;

            case Questionnaire::STATUS_IN_WORK:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clock'
                ]);

            case Questionnaire::STATUS_FINISHED:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clipboard-check'
                ]);

                break;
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
    public function dataBreachAnswerStatusFormat($model) : string
    {


        //date

        /*
        Abgeschlossen (Grün): wenn alle Fragen “grün” sind UND alle obligatorischen Uploads gemacht wurden.
        Überfällig (Rot): wenn die in Frage 5521 angegebene Zeit länger als 72 Stunden zurück liegt und die Frage 5544 (Frage 25 in Fragebogen 892) noch nicht beantwortet ist.
        In Bearbeitung (Gelb): wenn mindestens eine Frage des Fragebogens 892 noch unbeantwortet ist oder obligatorische Uploads noch fehlen.

        */


        $answerStatus = $model->getAnsweredStatus();
                     
        $dueDate = strtotime($model->dataBreachDueDate());
        $time = $model->getDataBreachAt();
        $time = strtotime($time);
        $model_id = $model->id;
      
               
        if ( (time() >  $dueDate) &&  
             (!empty($dueDate))  &&   
             ( $answerStatus !==  Questionnaire::STATUS_FINISHED)  
             ) //Überfallig
        {
              // getDataBreachAt --> time of data breach
              // dataBreachDueDate --> dataBreachAt + 72 H
            
              $answerStatus = Questionnaire::STATUS_OUTSTANDING;
          

        }

  
        if (empty($dueDate)) 
        {
            $answerStatus = Questionnaire::STATUS_IN_WORK;
        }

  
        switch ($answerStatus) {
            case Questionnaire::STATUS_OUTSTANDING:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-exclamation-circle'
                ]);
                break;
            case Questionnaire::STATUS_IN_WORK:
                return Html::tag('span', '', [
                    'class' => 'row-status fas fa-clock'
                ]);
                break;
            case Questionnaire::STATUS_FINISHED:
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
     * @param Questionnaire $model
     * @return string
     */
    public function contentTitle(Questionnaire $model) : string
    {
        $title = $model->title;
        $title = Yii::t('app_db', $title);
        // Modal link for templates
        if ($model->is_template) {
            
            $title .= ' '.Yii::t('app', '(Vorlage)');

            return Html::a(
                $title,
                '#',
                [
                    'class' => 'questionnaire-template-create',
                    'role' => 'button',
                    'title' => Yii::t('app', 'Fragebogen aus Vorlage erstellen'),
                    'aria-label' => Yii::t('app', 'Fragebogen aus Vorlage erstellen'),
                    'data' => [
                        'pjax' => '0',
                        'form-target' => Url::to(['questionnaires/from-template', 'tid' => $model->id]),
                        'toggle' => 'modal',
                        'target' => '#modal-create--questionnaire--from-template'
                    ],
                ]
            );
        }

        return Html::a($title, Url::to(['view', 'id' => $model->id]), [
            'data' => [
                'pjax' => '0',
            ]
        ]);
    }

    /**
     * Content for column
     * Title with link to update page (admin view)
     *
     * @param Questionnaire $model
     * @return string
     */
    public function contentTitleUpdate(Questionnaire $model) : string
    {
        $title = $model->title;
        $title = Yii::t('app_db', $title);
        if ($model->is_template) {
            $title .= ' '.Yii::t('app', '(Vorlage)');
        }

        return Html::a($title, Url::to(['update', 'id' => $model->id]), [
            'data' => [
                'pjax' => '0',
            ]
        ]);
    }

    /**
     * Content for column
     * Assigned user and icon for modal with user assignment form
     *
     * @param Questionnaire $model
     * @return string
     */
    public function contentAssignee(Questionnaire $model) : string
    {
        $content = '';

        // Check if questionnaire is template
        if ($model->is_template) {
            return '';
        }

        // The assign button
        if (Yii::$app->user->can('assignQuestionnaire')) {
            $content .= Html::a(
                '<span class="row-user fas fa-arrow-up"></span>',
                '#',
                [
                    'class' => 'questionnaire-assign-user',
                    'role' => 'button',
                    'title' => Yii::t('app', 'Mitarbeiter zuweisen'),
                    'aria-label' => Yii::t('app', 'Mitarbeiter zuweisen'),
                    'data' => [
                        'id' => $model->id,
                        'toggle' => 'modal',
                        'target' => '#questionnaireAssignModal'
                    ]
                ]
            );
        }

        // Show name of assignee
        if ($assignee = $model->getAssignee()) {
            $content .= " {$assignee->getDecryptedFirstname()}";
            $content .= " {$assignee->getDecryptedLastname()}";
        }

        return $content;
    }

    /**
     * Content for column
     * Assigned at date
     *
     * @param Questionnaire $model
     * @return string
     * @throws \yii\base\InvalidConfigException
     */
    public function contentAssignedAt(Questionnaire $model)
    {
        if ($assignee = $model->getAssignee()) {
            return Yii::$app->formatter->asDate($assignee->assigned_at);
        }

        return '';
    }


     /**
     * Content for column
     * time of occurence
     *
     * @param Questionnaire $model
     * @return string
     * @throws \yii\base\InvalidConfigException
     */
    public function dataBreachAtFormat(Questionnaire $model)
    {
        if ($model) {
              $date = $model->getDataBreachAt();
            }

        return $date;
    }





    /**
     * Content for column
     * Last update based on last answer for view as user or moderator
     *
     * @param Questionnaire $model
     * @return string
     */
    public function contentLastAnswer(Questionnaire $model) : string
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
     * @param Questionnaire $model
     * @return string
     */
    public function contentLastChange(Questionnaire $model) : string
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
     * dataBreachLastChangeFormat
     * Due date for give a communiction to authority about Data breach
     *
     * @param Questionnaire $model
     * @return string
     */
    public function dataBreachLastChangeFormat(Questionnaire $model) : string
    {
        try {
            if ($model) {
               
                $time = $model->getDataBreachUpdateAt();
               
                if ($time)
                 {
                    // Let's calculate the value by adding the value of 3 days (in seconds)
                    //$newTime = $time + 3 * 60 * 60 * 24;
                    // Let's convert back to your desired format (like: 29-Nov-16)
                    
                    $newDate = date('d.m.Y H:i', intval($model->getDataBreachUpdateAt()));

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
     * Content for column
     * Due date for assignment
     *
     * @param Questionnaire $model
     * @return string
     */
    public function contentDueDate(Questionnaire $model) : string
    {
        try {
            if ($assignee = $model->getAssignee()) {
                return Yii::$app->formatter->asDatetime($assignee->due_date);
            }
        } catch (\Exception $e) {
            Yii::error($e->getMessage());
        }

        return '';
    }


     /**
     * dataBreachDueDate
     * Due date for give a communiction to authority about Data breach
     *
     * @param Questionnaire $model
     * @return string
     */
    public function dataBreachDueDateFormat(Questionnaire $model) : string
    {
        try {
            if ($model && $model->is_template === 0 ) {
               
                $time = $model->getDataBreachAt();
                $time = strtotime($time);

                if (!empty($time))
                 {
                    // Let's calculate the value by adding the value of 3 days (in seconds)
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
     * Content for column
     * Company name for company specific questionnaires
     *
     * @param Questionnaire $model
     * @return string
     */
    public function contentCompany(Questionnaire $model) : string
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
     * @param Questionnaire $model
     * @param int $id
     * @return string
     */
    public function buttonProtocol(string $url, Questionnaire $model, int $id) : string
    {
        if (Yii::$app->user->can("restrictedadmin"))
            return '';
        
        if (Yii::$app->session->get('companyId') && !$model->is_template) {
            $title = Html::encode(Yii::t('app', 'Änderungshistorie'));


            $normal = Html::a(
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

            $titleNew = Html::encode(Yii::t('app', 'Änderungshistorie - New'));
            $debug = Html::a(
                '<span class="row-action fas fa-history"></span>',
                '#modal-company--history-new',
                [
                    'class' => 'modal-company--history--button',
                    'data' => [
                        'toggle' => 'modal',
                        'target' => '#modal-company--history',                    //format of the style.min.css
                        'url' => Url::to(['protocols/new-view', 'id' => $id])
                    ],
                    'title' => $titleNew,
                    'role' => 'button',
                    'aria-label' => $titleNew,
                ]
            );

            return $normal . $debug;
        }

        return '';
    }

    /**
     * Button for action column
     * Link to pdf download view
     *
     * @param string $url
     * @param Questionnaire $model
     * @param int $id
     * @return string
     */
    public function buttonDownload(string $url, Questionnaire $model, int $id) : string
    {
        if (Yii::$app->user->can("restrictedadmin"))
            return '';
        
        //if (!Yii::$app->session->get('companyId') || Yii::$app->user->can('updateQuestionnaire')) {
        if (!Yii::$app->session->get('companyId')) {
                return '';
        }

        if ($model->is_template) {
            return '';
        }

        return Html::a(
            '<span class="fas fa-download"></span>',
            $url,
            [
                'class' => 'row-action',
                'role' => 'button',
                'data' => [
                    'pjax' => '0'
                ],
            ]
        );
    }

    /**
     * Button for action column
     * Link to view or update page based on user permission
     *
     * @param string $url
     * @param Questionnaire $model
     * @param int $id
     * @return string
     */
    public function buttonUpdate(string $url, Questionnaire $model, int $id) : string
    {
        if (Yii::$app->user->can("restrictedadmin"))
            return '';
        
        if (!Yii::$app->session->get('companyId')) {
            $url = Url::to(['questionnaires/update', 'id' => $id ]);
            $title = Yii::t('app', "Bearbeiten");
        } else {
            $url = Url::to(['questionnaires/view', 'id' => $id ]);
            $title = Yii::t('app', "Ansehen");

            // Modal link for templates
            $formTarget = '';
            if ($model->is_template) {
                $formTarget = Url::to(['questionnaires/from-template', 'tid' => $model->id]);
            } elseif ($model->template_id) {
                $formTarget = Url::to(['questionnaires/from-template', 'id' => $model->id]);
            }

            if (!empty($formTarget)) {
                return Html::a(
                    '<span class="fas fa-pencil-alt"></span>',
                    '#',
                    [
                        'class' => 'questionnaire-template-create',
                        'role' => 'button',
                        'title' => Yii::t('app', 'Fragebogen aus Vorlage'),
                        'aria-label' => Yii::t('app', 'Fragebogen aus Vorlage'),
                        'data' => [
                            'pjax' => 0,
                            'form-target' => $formTarget,
                            'toggle' => 'modal',
                            'target' => '#modal-create--questionnaire--from-template'
                        ]
                    ]
                );
            }
        }

        // The button
        return Html::a(
            '<span class="fas fa-pencil-alt"></span>',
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
     * Link to view or update page based on user permission
     *
     * @param string $url
     * @param Questionnaire $model
     * @param int $id
     * @return string
     */
    public function buttonUpdateadmin(string $url, Questionnaire $model, int $id) : string
    {
        if (Yii::$app->user->can('createQuestionnaire') && !Yii::$app->session->get('companyId')) {
            
            
            $url = Url::to(['questionnaires/view', 'id' => $id ]);
            $title = Yii::t('app', "Ansehen");
            
            // Modal link for templates
            $formTarget = '';
            if ($model->is_template) {
                $formTarget = Url::to(['questionnaires/from-template', 'tid' => $model->id]);
            } elseif ($model->template_id) {
                $formTarget = Url::to(['questionnaires/from-template', 'id' => $model->id]);
            }
            
            if (!empty($formTarget)) {
                return Html::a(
                    '<span class="fas fa-plus-circle"></span>',
                    '#',
                    [
                        'class' => 'questionnaire-template-create',
                        'role' => 'button',
                        'title' => Yii::t('app', 'Fragebogen aus Vorlage'),
                        'aria-label' => Yii::t('app', 'Fragebogen aus Vorlage'),
                        'data' => [
                            'pjax' => 0,
                            'form-target' => $formTarget,
                            'toggle' => 'modal',
                            'target' => '#modal-create--questionnaire--from-template'
                        ]
                    ]
                    );
            }
            
            return '';
        }
        
        // The button
        return '';
    }
    
    /**
     * Button for action column
     * Link to questionnaire duplicate action
     *
     * @param string $url
     * @param Questionnaire $model
     * @param int $id
     * @return string
     */
    public function buttonDuplicate(string $url, Questionnaire $model, int $id)
    {
        if (!Yii::$app->user->can('createQuestionnaire') || Yii::$app->session->get('companyId')) {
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
     * Link to modal for questionnaire deletion
     *
     * @param string $url
     * @param Questionnaire $model
     * @param int $id
     * @return string
     */
    public function buttonDelete(string $url, Questionnaire $model, int $id) : string
    {
        if (!Yii::$app->user->can('deleteQuestionnaire') || ( Yii::$app->user->can('changeIdentity') && $companyId = (int)Yii::$app->session->get('companyId')) ) {
            return '';
        }

        // Check if is company owned questionnaire
        $companyId = Yii::$app->session->get('companyId');
        if (!Yii::$app->user->can('updateQuestionnaire') && $model->company_id !== $companyId) {
            return '';
        }

        // Tooltip
        $title = Yii::t('app', 'Löschen');

        // Confirm modal content
        $confirm = Yii::t(
            'questionnaires',
            'Datenerfassung <b>{title}</b> wirklich löschen?',
            [
                'title' => $model->title
            ]
        );

        // The button
        return Html::a(
            '<span class="fas fa-trash"></span>',
            $url,
            [
                'class' => 'row-action',
                'role'  => 'button',
                'data'  => [
                    'pjax' => '0',
                    'toggle' => 'modal',
                    'target' => '#deleteModal',
                    'label' => Yii::t('app', 'Datenerfassung wirklich löschen?'),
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
     * @param Questionnaire $model
     * @param int $id
     * @return string
     */
    public function buttonExpandMobileIcon(string $url, Questionnaire $model, int $id) : string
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
        $status = [Questionnaire::PUB_STATUS_PUBLISHED];

        // Allow draft status for permission
        if (Yii::$app->user->can('viewDraftQuestionnaire') && !Yii::$app->session->get('companyID')) {
            $status[] = Questionnaire::PUB_STATUS_DRAFT;
        }

        return Questionnaire::find()
            ->alias('q')
            ->where([ 'q.status' => $status ])
            ->orderBy([ 'q.sort' => SORT_ASC ]);
           
    }



        /**
     * Filters for admin role
     *
     * @return ActiveQuery
     */
    private static function listDataProtectionQueryAdmin()
    {
        //check if the company ID is set in the session for the admin user
        return Questionnaire::find()
        ->alias('q')
        ->where([ 'q.id' => 892 ]); 
        
    }

    /**
     * Filters for admin role
     *
     * @return ActiveQuery
     */
    private static function listQueryAdmin()
    {
        //check if the company ID is set in the session for the admin user
        if (Yii::$app->session->get('companyId'))
        {
            Yii::info("run if queryList as Admin");
            $industry = 0;
            if ($company = Company::findIdentity((int)Yii::$app->session->get('companyId')))
               $industry = $company->industry_id;
            
            return self::beginQuery()
            ->leftJoin(
                AnswerFieldHasQuestionnaire::tableName() . ' afq',
                'afq.questionnaire_id = q.id'
            )
            ->leftJoin(
                AnswerField::tableName() . ' af',
                'af.id = afq.answer_field_id AND af.archived = FALSE'
            )
            ->leftJoin(
                Answer::tableName() . ' a',
                'a.answer_field_id = af.id'
            )
            ->leftJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = a.user_id'
            )
            ->leftJoin(
                QuestionnairesHasIndustries::tableName() . ' qhi',
                'qhi.questionnaire_id = q.id'
            )
                    
                    // Only global or current companies specific questionnaires
            ->andWhere([
                'OR',
                [ '=', 'q.company_id', Yii::$app->session->get('companyId') ],
                [ '=', 'qhi.industry_id', $industry ]
                //[ 'IS', 'q.company_id', null ]
            ])
            
            // Filter by answer_field_has_questionnaires answers aka if the questionnaire is unlocked by answers
            ->andWhere([
                'OR',
                [
                    'AND',
                    [ 'IS', 'afq.id', null ]
                ],
                [
                    'AND',
                    [ 'IS NOT', 'a.is_answered', null ],
                    [ '=', 'cu.company_id', Yii::$app->session->get('companyId') ]
                ]
            ]);
            
        }else
            return self::beginQuery();
        
    }

    /**
     * Filters for moderator role
     *
     * @return ActiveQuery
     */
    private static function listQueryModerator()
    {
        $industry = 0;
        if ($company = Company::findIdentity((int)Yii::$app->session->get('companyId')))
        {

            Yii::info("run if queryList as Moderator");
            $industry = $company->industry_id;
        
            return self::beginQuery()
                ->leftJoin(
                    AnswerFieldHasQuestionnaire::tableName() . ' afq',
                    'afq.questionnaire_id = q.id'
                )
                ->leftJoin(
                    QuestionnairesHasIndustries::tableName() . ' qhi',
                    'qhi.questionnaire_id = q.id'
                )
                ->leftJoin(
                    AnswerField::tableName() . ' af',
                    'af.id = afq.answer_field_id AND af.archived = FALSE'
                )
                ->leftJoin(
                    Answer::tableName() . ' a',
                    'a.answer_field_id = af.id'
                )
                
                ->leftJoin(
                    CompaniesHasUsers::tableName() . ' cu',
                    'cu.company_id = a.company_id'
                )
                
                // Only global or current companies specific questionnaires
                ->andWhere([
                    'OR',
                    [ '=', 'q.company_id', Yii::$app->session->get('companyId') ],
                    [ '=', 'qhi.industry_id', $industry ]
                    //[ 'IS', 'q.company_id', null ]
                ])

                // Filter by answer_field_has_questionnaires answers aka if the questionnaire is unlocked by answers
                ->andWhere([
                    'OR',
                    [
                        'AND',
                        [ 'IS', 'afq.id', null ]
                    ],
                    [
                        'AND',
                        [ 'IS NOT', 'a.is_answered', null ],
                        [ '=', 'cu.company_id', Yii::$app->session->get('companyId') ]
                    ]
                ])
                ->distinct();
        } 
        else
        {

            Yii::info("run else queryList as Moderator");
            return self::beginQuery()
			->leftJoin(
			    AnswerFieldHasQuestionnaire::tableName() . ' afq',
			    'afq.questionnaire_id = q.id'
			    )
		    ->leftJoin(
		        QuestionnairesHasIndustries::tableName() . ' qhi',
		        'qhi.questionnaire_id = q.id'
		        )

			            
			            // Only global or current companies specific questionnaires
			->andWhere([
			    'OR',
			    [ '=', 'q.company_id', Yii::$app->session->get('companyId') ],
			    [ '=', 'qhi.industry_id', $industry ]
			    //[ 'IS', 'q.company_id', null ]
			])
			
			// Filter by answer_field_has_questionnaires answers aka if the questionnaire is unlocked by answers
			->andWhere([[ 'IS', 'afq.id', null ]
			])
            ->distinct();
        }
            
	
    }

    /**
     * Filters for user role
     *
     * @return ActiveQuery
     */
    private static function listQueryUser()
    {
        $industry = 0;
        if ($company = Company::findIdentity((int)Yii::$app->session->get('companyId')))
            $industry = $company->industry_id;
        
        return self::beginQuery()
            ->innerJoin(
                QuestionnairesHasUsers::tableName() . ' qhu',
                'qhu.questionnaires_id = q.id'
            )
            ->leftJoin(
                QuestionnairesHasIndustries::tableName() . ' qhi',
                'qhi.questionnaire_id = q.id'
            )
            ->leftJoin(
                AnswerFieldHasQuestionnaire::tableName() . ' afq',
                'afq.questionnaire_id = q.id'
            )
            ->leftJoin(
                AnswerField::tableName() . ' af',
                'af.id = afq.answer_field_id AND af.archived = FALSE'
            )
            ->leftJoin(
                Answer::tableName() . ' a',
                'a.answer_field_id = af.id'
            )
            ->leftJoin(
                CompaniesHasUsers::tableName() . ' cu',
                'cu.user_id = a.user_id'
            )

            // Only assigned to current user
            ->andWhere([
                'AND',
                [ '=', 'qhu.users_id', Yii::$app->user->id ],
                [ '=', 'qhu.relation_type', Questionnaire::ASSIGNMENT_TYPE_EDITOR ]
            ])

            // Only global or current companies specific questionnaires
            ->andWhere([
                'OR',
                [ '=', 'q.company_id', Yii::$app->session->get('companyId') ],
                [ '=', 'qhi.industry_id', $industry ]
                //[ 'IS', 'q.company_id', null ]
            ])

            // Filter by answer_field_has_questionnaires answers aka if the questionnaire is unlocked by answers
            ->andWhere([
                'OR',
                [
                    'AND',
                    [ 'IS', 'afq.id', null ]
                ],
                [
                    'AND',
                    [ 'IS NOT', 'a.is_answered', null ],
                    [ '=', 'cu.company_id', Yii::$app->session->get('companyId') ]
                ]
            ]);
    }
}
