<?php
declare(strict_types=1);

namespace frontend\controllers;

use common\models\Folder;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\Response;

class FoldersController extends Controller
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
                        'roles' => ['superadmin','admin'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @throws BadRequestHttpException
     */
    public function actionCreate(int $parent): Response
    {
        $folder = new Folder();
        $folder->parent_id = $parent;
        $folder->belongs_company_id = '0';

        if (!$folder->load(\Yii::$app->request->post()) || !$folder->validate() || !$folder->save())
       //if (!$folder->load(\Yii::$app->request->post()) || !$folder->save())
        {
            throw new BadRequestHttpException(implode('\n', $folder->getErrorSummary(true)));
        }

        return $this->redirect(['documents/index#', 'id' => $folder->id]);
    }

       /**
     * @throws BadRequestHttpException
     */
    public function actionCompanyfolder(int $parent, int $companyId): Response
    {
        $folder = new Folder();
        $folder->parent_id = $parent;
        $folder->belongs_company_id = $companyId;

        if (!$folder->load(\Yii::$app->request->post()) || !$folder->validate() || !$folder->save())
       //if (!$folder->load(\Yii::$app->request->post()) || !$folder->save()) 
       {
            throw new BadRequestHttpException(implode('\n', $folder->getErrorSummary(true)));
        }

        return $this->redirect(['documents/index#', 'id' => $folder->id]);
    }

    /**
     * @throws BadRequestHttpException
     */
    public function actionUpdate(int $id): Response|string
    {
        $folder = Folder::findOne($id);

        if (!$folder)
        {
            throw new BadRequestHttpException();
        }

        if (\Yii::$app->request->isGet)
        {
            return $this->render('update', ['folder' => $folder]);
        }

        if (!$folder->load(\Yii::$app->request->post()) || !$folder->validate() || !$folder->save())
        {
            throw new BadRequestHttpException(implode('\n', $folder->getErrorSummary(true)));
        }

        return $this->redirect(['documents/index', 'id' => $folder->parent_id]);
    }

    /**
     * @throws \Throwable
     * @throws StaleObjectException
     * @throws BadRequestHttpException
     */
    public function actionDelete(int $id): Response|string
    {
        $folder = Folder::findOne($id);

        if (!$folder)
        {
            throw new BadRequestHttpException();
        }

        $folder->delete();

        return $this->redirect(['documents/index', 'id' => $folder->parent_id]);
    }
}
