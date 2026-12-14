<?php

namespace frontend\controllers;

use common\models\Questionnaire;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\filters\VerbFilter;
use common\models\ActivityProtocol;
use common\models\TempActivityProtocol;
use frontend\models\AjaxCalls;
use yii\web\Controller;

/**
 * CompaniesController implements the CRUD actions for Company model.
 */
class ProtocolsController extends Controller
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
                        'actions' => ['view', 'new-view'],
                        'roles' => ['viewAnswer'],
                    ],
                ],
            ],
        ];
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
        if (!$questionnaire = Questionnaire::findById($id)) {
            return AjaxCalls::returnError(Yii::t('app', 'Fragebogen nicht gefunden'));
        }

        // Get company from user
        if (!$companyId = intval(Yii::$app->session->get('companyId'))) {
            return AjaxCalls::returnError(Yii::t('app', 'Benutzer nicht gefunden'));
        }

        return $this->renderAjax("_protocol", [
            'questionnaire' => $questionnaire,
            'protocol' => ActivityProtocol::findQuestionnaireProtocolByCompany($id, $companyId)
        ]);
    }


        /**
     * @param $id
     *
     * @return bool|string
     * @throws \yii\base\InvalidConfigException
     */
    public function actionNewView($id)
    {
        if (!Yii::$app->request->isAjax) {
            return false;
        }

        // Get questionnaire
        if (!$questionnaire = Questionnaire::findById($id)) {
            return AjaxCalls::returnError(Yii::t('app', 'Fragebogen nicht gefunden'));
        }

        // Get company from user
        if (!$companyId = intval(Yii::$app->session->get('companyId'))) {
            return AjaxCalls::returnError(Yii::t('app', 'Benutzer nicht gefunden'));
        }

        return $this->renderAjax("_protocol_new", [
            'questionnaire' => $questionnaire,
            'protocol' => TempActivityProtocol::findQuestionnaireProtocolByCompany($id, $companyId)
        ]);
    }
}
