<?php

namespace frontend\controllers;


use common\models\Elearning;
use common\models\ElearningStatistics;
use common\models\User;
use frontend\components\PdfFile;
use frontend\models\AjaxCalls;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use common\models\ElearningQuestion;
use common\models\ElearningAnswerGroup;


/**
 * CompaniesController implements the CRUD actions for Company model.
 */
class StatisticsController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'view' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['view','view1', 'download', 'downloadOld'],
                        'roles' => ['viewAnswer'],
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action) {
        
        if (Yii::$app->user->id){
            Yii::$app->language =  User::getLanguage(Yii::$app->user->id);
        } else {
            //or you may want to set lang session, this is just a sample
            
            Yii::$app->language = 'de';
        }
        return parent::beforeAction($action);
    }

    /**
     * @param $id
     *
     * @return bool|string
     * @throws \yii\base\InvalidConfigException
     */
    public function actionView($id)
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        // Get questionnaire
        if (!$elearning = Elearning::findById($id)) {
            return AjaxCalls::returnError(Yii::t('app', 'Fragebogen nicht gefunden'));
        }

        // Get company from user
        if (!$companyId = intval(Yii::$app->session->get('companyId'))) {
            return AjaxCalls::returnError(Yii::t('app', 'Benutzer nicht gefunden'));
        }

        // Load Statistics entries
       
        
        // Check if there are any entries
        if (!$assignmentUsers = Elearning::findElearningAllAssignmentByCompanyId($id, $companyId)) {
            return AjaxCalls::returnError(Yii::t('app', 'Keine Benutzer zugewiesen'));
        }
                
        return $this->renderAjax("_statistic", [
            'elearning' => $elearning,
            'statistics' => ElearningStatistics::findStatisticsByElearningIdExtended($id),

        ]);
    }
    


   /**
     * Exports the statistics as PDF
     * @param integer $id
     * @return mixed bla
     */
    public function actionDownload(int $id)
    {
        $this->layout = false;
        
        // Get elearning
        if (!$elearning = Elearning::findById($id)) {
            return $this->goHome();
        }
        
        // Get company from user
        if (!$companyId = intval(Yii::$app->session->get('companyId'))) {
            return $this->goHome();
        }
      
        $questions = ElearningQuestion::findMainQuestionsByQuestionnaireId($elearning->id, $elearning->id);
        $questionsSub = ElearningQuestion::findSubQuestionsByQuestionnaireId($elearning->id, $elearning->id );
        
        
        $view = $this->renderPartial('viewPdf', [
            'elearning' => $elearning,
            'questions' => $questions,
            'questionsSub' => $questionsSub,
            'statistics' => ElearningStatistics::findStatisticsByElearningIdExtended($id, $companyId)
        ]);

        $elearningTitle = Yii::t("app_db", $elearning->title);

        $pdf = new PdfFile();
        $pdf->setPageOrientation('L');
        $pdf->SetTitle($elearningTitle);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT, true);
        $pdf->setHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->setFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->startPage();
        $pdf->writeHTML($view);
        $pdf->endPage();

        $pdf->Output($elearningTitle . '.pdf');
        
        exit;
    }


/**
     * Exports the statistics as PDF
     * @param integer $id
     * @return mixed bla
     */
    public function actionView1(int $id)
    {
       // $this->layout = false;
        
        // Get elearning
        if (!$elearning = Elearning::findById($id)) {
            return $this->goHome();
        }
        
        // Get company from user
        if (!$companyId = intval(Yii::$app->session->get('companyId'))) {
            return $this->goHome();
        }
      
        $questions = ElearningQuestion::findMainQuestionsByQuestionnaireId($elearning->id, $elearning->id);
        $questionsSub = ElearningQuestion::findSubQuestionsByQuestionnaireId($elearning->id, $elearning->id );
        
        
        $view = $this->render('viewPdf', [
            'elearning' => $elearning,
            'questions' => $questions,
            'questionsSub' => $questionsSub,
            'statistics' => ElearningStatistics::findStatisticsByElearningIdExtended($id, $companyId)
        ]);


    }







}
