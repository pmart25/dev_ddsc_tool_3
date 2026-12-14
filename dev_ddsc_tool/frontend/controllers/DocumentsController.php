<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Company;
use common\models\Document;
use common\models\DocumentForm;
use common\models\DocumentIndustry;
use common\models\Folder;
use common\models\gii\Industries;
use common\models\User;
use yii\base\InvalidConfigException;
use yii\data\ArrayDataProvider;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;

use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\RangeNotSatisfiableHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use common\models\Elearning;
use common\models\ElearningStatistics;
use common\models\gii\ElearningCompany;
use Yii;
use common\models\ElearningQuestion;
use frontend\components\PdfFile;
use yii\base\Model;

use common\models\Questionnaire;
use common\models\gii\QuestionnairesHasIndustries;
use common\models\gii\QuestionnaireCategories;
use common\models\gii\QuestionnairesHasUsers;
use common\models\QuestionnaireCategory;
use frontend\components\QuestionnairesTable;
use common\models\UploadCompanyPdf;



class DocumentsController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['POST'],
                ],                   
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['superadmin', 'admin'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', ' cv
                        ', 'report', 'yearreport', 'createfilecompany'],
                        'roles' => ['@'],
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

    public function actionIndex_(int $id = 1): Response|string
    {
        $folder = Folder::findOne($id);
        $companyId = \Yii::$app->session->get('companyId');
       

        if (!$folder)
        {
            return $this->redirect(['index']);
        }


       
   
        $documentsGeneral = Document::find()->where([  'belongs_company_id' => 0, 'folder_id' => $id ])->all();
        return $this->render('index', [
            'currentFolder' => $folder,
            'dataProvider' => new ArrayDataProvider([
                'allModels' => array_merge(
                    $folder->getChildren()->orderBy([Folder::FIELD_NAME => SORT_ASC])->all(),
                    $documentsGeneral, 
                ),
                'pagination' => false,
            ]),
            'companies' => Company::find()->orderBy('name')->all(),
            'folder_id' => $id,
           

        ]);
    }

    

    /**
     * @throws NotFoundHttpException
     * @throws ForbiddenHttpException
     * @throws RangeNotSatisfiableHttpException
     */
    public function actionView(int $id): Response
    {
        $document = Document::findOne($id);
        $companyId = (int) \Yii::$app->session->get('companyId');

        
        //$document = Document::find()->where([ 'id' => $id])->all();
        
        
        if (!$document)
        {
            throw new NotFoundHttpException(\Yii::t('app', 'Die angeforderte Datei wurde nicht gefunden.'));
        }

        if (!\Yii::$app->user->can('superadmin') && !\Yii::$app->user->can('admin'))
        {
            if (!$document->is_published)
            {
                throw new ForbiddenHttpException(\Yii::t('app', 'Zugriff verwehrt.'));
            }

            $company = Company::findIdentity((int) \Yii::$app->session->get('companyId'));

            if (!$company || (($document->belongs_company_id != $companyId) && ($document->belongs_company_id != 0)))
            //if (!$company) $document->belongs_company_id
            {
                
                throw new ForbiddenHttpException(\Yii::t('app', 'Zugriff verwehrt.'));
            }

        }

        if (\Yii::$app->user->can('user') && !$this->isUserAssignedToQuestionOfDocument($document))
        {
            throw new ForbiddenHttpException(\Yii::t('app', 'Zugriff verwehrt.'));
        }

        return \Yii::$app->response->sendContentAsFile($document->content, $document->name);
    }

    /**
     * @throws BadRequestHttpException|InvalidConfigException
     */
    public function actionCreate(int $folder): Response
    {
        $document = new Document();
        $document->folder_id = $folder;
    

    

    $postedData = \Yii::$app->request->post();

    $this->createDocument($document, $postedData);

    $this->updateIndustries($document, $postedData[$document->formName()]['industries'] ?? []);

    return $this->redirect(['documents/index', 'id' => $folder]);
}



public function actionCreatefilecompany(int $folder, int $company_id): Response
{
    $document = new Document();
    $document->folder_id = $folder;

     if (!$document->load(\Yii::$app->request->post()))
     {
         throw new BadRequestHttpException(implode('\n', $document->getErrorSummary(true)));
     }



    $document->belongs_company_id = (int)Yii::$app->session->get('companyId');
    $postedData = \Yii::$app->request->post();

    $this->createDocument($document, $postedData);



    return $this->redirect(['documents/index', 'id' => $folder]);
}

/**
 * @throws BadRequestHttpException
 */
public function actionCreateForCompany(int $company): Response
{
    $document = new Document();
    $document->company_id = $company;

    $this->createDocument($document, \Yii::$app->request->post());

    return $this->redirect(['documents/index', 'id' => $document->folder]);
}


    /**
     * @throws BadRequestHttpException
     */
    public function actionUpdate(int $id): Response|string
    {
        $document = Document::findOne($id);

        if (!$document)
        {
            throw new BadRequestHttpException();
        }

        if (\Yii::$app->request->isGet)
        {
            /** @var Folder[] $folders */
            $folders = Folder::find()->all();

            $folderSelection = [];

            foreach ($folders as $folder)
            {
                $path = [];

                $currentFolder = $folder;

                while ($currentFolder->parent)
                {
                    $currentFolder = $currentFolder->parent;
                    array_unshift($path, $currentFolder->name);
                }

                $folderSelection[$folder->id] = count($path) > 0 ? $folder->name . ' (' . implode('/', $path) . ')' : $folder->name;
            }

            return $this->render('update', ['document' => $document, 'folders' => $folderSelection]);
        }

        $currentContent = $document->content;

        $postedData = \Yii::$app->request->post();

        if (!$document->load($postedData))
        {
            throw new BadRequestHttpException(implode('\n', $document->getErrorSummary(true)));
        }

        $uploadedFile = UploadedFile::getInstance($document, Document::FIELD_CONTENT);

        if ($uploadedFile)
        {
            $fileStream = fopen($uploadedFile->tempName, 'rb');
            $document->content = fread($fileStream, filesize($uploadedFile->tempName));
            fclose($fileStream);
            $document->name = $uploadedFile->name;
        }
        else
        {
            $document->content = $currentContent;
        }

        $this->updateIndustries($document, $postedData[$document->formName()]['industries'] ?? []);


        if (!$document->validate() || !$document->save())
        {
            throw new BadRequestHttpException(implode('\n', $document->getErrorSummary(true)));
        }

        return $this->redirect(['documents/index', 'id' => $document->folder_id]);
    }

    /**
     * @throws \Throwable
     * @throws StaleObjectException
     * @throws BadRequestHttpException
     */
    public function actionDelete(int $id): Response|string
    {
        $document = Document::findOne($id);

        if (!$document)
        {
            throw new BadRequestHttpException();
        }

        $document->delete();

        return $this->redirect(['documents/index', 'id' => $document->folder_id]);
    }

    /**
     * @return Document[]
     * @throws ForbiddenHttpException
     */

    private function getDocuments(Folder $folder): array
    {
        $documentsQuery = $folder->getDocuments();

        if (!\Yii::$app->user->can('superadmin') && !\Yii::$app->user->can('admin'))
        {
            $documentsQuery->andWhere([Document::FIELD_IS_PUBLISHED => true]);
        }

        if (\Yii::$app->user->can('user'))
        {
            $documentIds = [];

            $user = User::findOne(\Yii::$app->user->id);

            foreach ($user->questionnaires as $questionnaire)
            {
                foreach ($questionnaire->questions as $question)
                {
                    foreach ($question->getDocuments()->column() as $documentId)
                    {
                        $documentIds[] = $documentId;
                    }
                }
            }

            $documentsQuery->andWhere(['id' => $documentIds]);
        }

        /** @var Document[] $documents */
        $documents = $documentsQuery->orderBy([Document::FIELD_NAME => SORT_ASC])->all();

        $company = Company::findIdentity((int) \Yii::$app->session->get('companyId'));

        if ($company)
        {
            return array_filter($documents, static fn($document) => $document->isAccessibleForCompany($company));
        }

       
        if (\Yii::$app->user->can('superadmin') || \Yii::$app->user->can('admin'))
        {
            return $documents;
        }

        throw new ForbiddenHttpException(\Yii::t('app', 'Zugriff verwehrt.'));
    }

    private function getDocumentsFromCompany(Folder $folder): array
    {
        $documentsQuery = $folder->getDocuments();

        if (!\Yii::$app->user->can('superadmin') && !\Yii::$app->user->can('admin'))
        {
            $documentsQuery->andWhere([Document::FIELD_IS_PUBLISHED => true]);
        }

        $documents = Document::find()->where([ 'belongs_company_id' => (int) \Yii::$app->session->get('companyId')])->all();

        /** @var Document[] $documents */

           
       
        if (\Yii::$app->user->can('superadmin') || \Yii::$app->user->can('admin'))
        {
            return $documents;
        }

        throw new ForbiddenHttpException(\Yii::t('app', 'Zugriff verwehrt.'));
    }

    private function isUserAssignedToQuestionOfDocument(Document $document): bool
    {
        foreach ($document->questions as $question)
        {
            foreach ($question->questionnaires as $questionnaire)
            {
                foreach ($questionnaire->users as $user)
                {
                    if ($user->id === \Yii::$app->user->id)
                    {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private function updateIndustries(Document $document, array $industryIds): void
    {
        DocumentIndustry::deleteAll(
            [
                'AND',
                ['NOT IN', DocumentIndustry::FIELD_INDUSTRY_ID, $industryIds],
                ['=', DocumentIndustry::FIELD_DOCUMENT_ID, $document->id],
            ]
        );

        $currentIndustryIds = ArrayHelper::getColumn($document->industries, Industries::FIELD_ID);

        foreach ($industryIds as $industryId)
        {
            if (\in_array($industryId, $currentIndustryIds, true))
            {
                continue;
            }

            $industryModel = new DocumentIndustry();
            $industryModel->document_id = $document->id;
            $industryModel->industry_id = $industryId;
            $industryModel->save();
        }
    }

    private function createDocument(Document $document, mixed $postedData): void
    {
        if (!$document->load($postedData))
        {
            throw new BadRequestHttpException(implode('\n', $document->getErrorSummary(true)));
        }

        $uploadedFile = UploadedFile::getInstance($document, Document::FIELD_CONTENT);

        $fileStream = fopen($uploadedFile->tempName, 'rb');
        $document->content = fread($fileStream, filesize($uploadedFile->tempName));
        fclose($fileStream);

        $document->name = $uploadedFile->name;

        if (!$document->validate() || !$document->save())
        {
            throw new BadRequestHttpException(implode('\n', $document->getErrorSummary(true)));
        }
    }





// add view of development, based on index.php

    public function actionIndex(int $id = 1): Response|string
    {

         //multilanguage support
         Yii::$app->language =  User::getLanguage(Yii::$app->user->id);

         
        $folder = Folder::findOne($id);
        $model = new DocumentForm;
        $companyId = (int)Yii::$app->session->get('companyId');


        if (  Yii::$app->user->can('moderator') ||
              Yii::$app->user->can('user'))
        { // case  Moderator, AdminAsModerator and Users 
           
        if (!$folder)
        {
            return $this->redirect(['index']);
        }


        // if folder does not belongs to company or folder does not belongs to 0
        if ( (intval($folder->belongs_company_id) === $companyId) || 
             (intval($folder->belongs_company_id) === 0) ) 
        {

            
        } else {

            throw new ForbiddenHttpException(\Yii::t('app', 'Zugriff verwehrt.'));

        }

        
        $userId = Yii::$app->user->id;
        $elearning = Elearning::findById($id);
        // Get current users company
        
        
        if (!$companyId = Yii::$app->session->get('companyId')) {
            Yii::warning(Yii::t('app', 'Wir konnten Ihr Unternehmen nicht finden.'));
            return [];
        }

        $assignmentUsers = User::findUsersByCompanyId($companyId);
        if (!$assignmentUsers = User::findUsersByCompanyId($companyId)) {
            Yii::warning(Yii::t('app', 'Wir konnten keine zuweisbaren Mitarbeiter finden.'));
            return [];
        }


        //documentsGeneral for Moderator 
        $documentsGeneral = Document::find()->where([  'belongs_company_id' => 0, 'is_published' => 1, 'folder_id' => $id ])->all();
        return $this->render('index', [
            'currentFolder' => $folder,
            'dataProvider' => new ArrayDataProvider([
                'allModels' => array_merge(
                    $folder->getChildren()->orderBy([Folder::FIELD_NAME => SORT_ASC])->all(),
                    $documentsGeneral, 
                ),
                'pagination' => false,
            ]),
            'elearning' => $elearning,
            'assignmentUsers' => $assignmentUsers,
            'folder_id' => $id,
            'model' => $model,
            'companies' => Company::find()->orderBy('name')->all(),
            'dataProviderFolderCompany' => new ArrayDataProvider([
                'allModels' => array_merge(
                    $folder->getChildren()->where(['belongs_company_id' => $companyId] )->orderBy([Folder::FIELD_NAME => SORT_ASC])->all(),
                    $documents = Document::find()->where(['belongs_company_id' => $companyId, 'is_published' => 1,   'folder_id' => $id  ])->all(),
                ),
                'pagination' => false,
            ]), 
       
            
        ]);

        } elseif ( (Yii::$app->user->can('superadmin') || Yii::$app->user->can('admin')))
        {
         //case superadmin and admin

            Yii::info("Inside case documents/Index - superadmin and admin");
            if (!$folder)
            {
                return $this->redirect(['index']);
            }
            
            $companyId = (int)Yii::$app->session->get('companyId');
            $elearning = Elearning::findById($id);
            $dataProviderFolderCompany = Folder::find()->where(['belongs_company_id' => $companyId,  'parent_id' => $folder])->all();
            

            
            $documentsGeneral = Document::find()->where([  'belongs_company_id' => 0, 'folder_id' => $id ])->all();
            return $this->render('index', [
                'currentFolder' => $folder,
                'dataProvider' => new ArrayDataProvider([
                    'allModels' => array_merge(
                       
                        $folder->getChildren()->orderBy([Folder::FIELD_NAME => SORT_ASC])->all(),
                        $documentsGeneral,                       
                        
                    ),
                    'pagination' => false,
                ]),
                'elearning' => $elearning,
                'folder_id' => $id,
                'model' => $model,
                'companies' => Company::find()->orderBy('name')->all(),
                'dataProviderFolderCompany' => new ArrayDataProvider([
                    'allModels' => array_merge(
                        $folder->getChildren()->where(['belongs_company_id' => $companyId] )->orderBy([Folder::FIELD_NAME => SORT_ASC])->all(),
                        $documents = Document::find()->where(['belongs_company_id' => $companyId,  'folder_id' => $id  ])->all(),
                    ),
                    'pagination' => false,
                ]), 
                
            ]);


        }
    }






   /**
     * Exports the statistics as PDF
     * @param integer $id
     * @return mixed bla
     */
    public function actionReport(): Response|string
    {
        
        
        $user_id = Yii::$app->request->post('DocumentForm')['user_id'];
        $this->layout = false;

        //create ElearningStatistics::getElearningsAvailableByUserId($userId) --> for get the statistics avialable by user

        $elearningsAvailableByUser = ElearningStatistics::getElearningsAvailableByUserId($user_id);

        //get unique values of array $elearningsAvailableByUser
        
        $AvailableElearningsIds = array_column($elearningsAvailableByUser, 'elearning_id');
        $AvailableElearningsIds = array_unique($AvailableElearningsIds);
        $NumberAvailableElearningsIds = count($AvailableElearningsIds);


        foreach ($AvailableElearningsIds as $AvailabeElearningId) {
            $elearning = Elearning::findById($AvailabeElearningId);
           
        }

        if (!$user_id) {
            return $this->goHome();
        }


        // Get company from user
        if (!$companyId = intval(Yii::$app->session->get('companyId'))) {
            return $this->goHome();
        }
      
        $questions = ElearningQuestion::findMainQuestionsByQuestionnaireId($elearning->id, $elearning->id);
        $questionsSub = ElearningQuestion::findSubQuestionsByQuestionnaireId($elearning->id, $elearning->id );
        
     
        $elearning_id = $elearning->id;

        $view = $this->renderPartial('report', [
            'elearning' => $elearning,
            'elearnings_by_user' => $AvailableElearningsIds,
            'number_elearnings_by_user' => $NumberAvailableElearningsIds,
            'questions' => $questions,
            'questionsSub' => $questionsSub,
            'user_id' => $user_id,
            'statistics' => ElearningStatistics::findStatisticsByElearningIdAndUserIDExtended( $elearning_id , intval($user_id))
        ]);

        $pdf = new PdfFile();
        $pdf->setPageOrientation('L');
        $pdf->SetTitle($elearning->title);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT, true);
        $pdf->setHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->setFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->startPage();
        $pdf->writeHTML($view);
        $pdf->endPage();

        $pdf->Output('Report_User.pdf');
        
        exit;
    }

      /**
     * Exports the statistics as PDF
     * @param integer $id
     * @return mixed bla
     */
    public function actionYearreport(): Response|string
    {
        
        
        $year_report = Yii::$app->request->post('DocumentForm')['year_report'];
        $this->layout = false;
        $companyId =  intval(Yii::$app->session->get('companyId'));
        //create ElearningStatistics::getElearningsAvailableByCompany($compnayId) --> for get the statistics avialabe by user

        $elearningsAvailableByCompany = ElearningCompany::getElearningAvailableByCompany($companyId);

        //get unique values of array $elearningsAvailableByUser
               
        $AvailableElearningsIds = array_column($elearningsAvailableByCompany, 'elearning_id');
        //add value of elearning 1 to beginning of the $AvailableElearningsIds array
        array_unshift($AvailableElearningsIds , 1);
        $AvailableElearningsIds = array_unique($AvailableElearningsIds);
        $NumberAvailableElearningsIds = count($AvailableElearningsIds);
       
       
        foreach ($AvailableElearningsIds as $AvailabeElearningId) {
          
                   $elearning = Elearning::findById($AvailabeElearningId);

       
        }
      

        $elearning = Elearning::findById(1);
        $questions = ElearningQuestion::findMainQuestionsByQuestionnaireId($elearning->id, $elearning->id);
        $questionsSub = ElearningQuestion::findSubQuestionsByQuestionnaireId($elearning->id, $elearning->id );
        
        $elearning = Elearning::findById(1);
        $elearning_id = $elearning->id;

        $yearStatistics = ElearningStatistics::findStatisticsByElearningIdAndCompanyIdAndYear( $elearning_id, intval($year_report));


        $currentYear = date("Y");


        $view = $this->renderPartial('year_report', [
            'elearning' => $elearning,
            'elearnings_by_company' => $AvailableElearningsIds,
            'number_elearnings_by_company' => $NumberAvailableElearningsIds,
            'questions' => $questions,
            'questionsSub' => $questionsSub,
            'year_report' => $year_report,
            'statistics' => $yearStatistics,
           
        ]);

        $pdf = new PdfFile();
        $pdf->setPageOrientation('L');
        $pdf->SetTitle($elearning->title);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT, true);
        $pdf->setHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->setFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->startPage();
        $pdf->writeHTML($view);
        $pdf->endPage();

        $pdf->Output($elearning->title . '.pdf');
        
        exit;
    }
    

}//end of class