<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use common\models\Questionnaire;
use common\models\Question;
use common\models\File;
use frontend\models\AjaxCalls;

/**
 * CRUD for question files
 */
class FilesController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs'  => [
                'class'   => VerbFilter::class,
                'actions' => [
                    'create' => ['POST'],
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow'   => true,
                        'actions' => ['view', 'create', 'delete'],
                        'roles'   => ['@'],
                    ]
                ],
            ],
        ];
    }

    /**
     * Downloads a file with the given id
     *
     * @param string $token
     * @throws NotFoundHttpException
     */
    public function actionView(string $token)
    {
        // Get id from token
        if (!$fileId = File::getIdFromToken($token)) {
            throw new NotFoundHttpException(Yii::t(
                'app',
                'Ihre Session ist möglich abgelaufen. Bitte Laden Sie die Seite neu.'
            ));
        }

        // Get file
        if (!$fileModel = File::findOne([ 'id' => $fileId ])) {
            throw new NotFoundHttpException(Yii::t('app', 'Die angeforderte Datei wurde nicht gefunden.'));
        }

        // Deliver file
        $fileModel->deliverFile();
    }

    /**
     * File upload
     *
     * @param string $token
     * @return string|array
     */
    public function actionCreate(string $token)
    {
        // Ensure request is ajax
        if (!Yii::$app->request->isAjax) {
            return '';
        }

        // Get yii file object
        if (!$file = UploadedFile::getInstanceByName('file')) {
            return AjaxCalls::returnError(sprintf(
                Yii::t(
                    'error',
                    'Die Datei konnte nicht hochgeladen werden. Bitte beachten Sie die maximale Dateigröße von %s.'
                ),
                Yii::$app->formatter->asShortSize($this->fileUploadMaxSize(), 1)
            ));
        }

        // Check if upload failed
        if ($file->hasError) {
            return AjaxCalls::returnError($file->error);
        }

        // Begin with file
        $fileModel = new File([ 'uploadedFile' => $file ]);

        // Do regular validation
        if (!$fileModel->validate()) {
            return AjaxCalls::returnError($fileModel->getErrorSummary(true));
        }

        $errors = [];
        // Do file validation
        if (!$fileModel->validateUploadByToken($token, $errors)) {
            return AjaxCalls::returnError($errors);
        }

        // Store the file
        if (!$fileModel->storeFile($errors)) {
            return AjaxCalls::returnError($errors);
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return [ 'id' => $fileModel->id ];
    }
    
    /**
     * Delete uploaded file
     *
     * @param string $token
     *
     * @return string
     * @throws NotFoundHttpException
     * @throws \Throwable
     */
    public function actionDelete(string $token)
    {
        // Ensure request is ajax
        if (!Yii::$app->request->isAjax) {
            return '';
        }

        // Get id from token
        if (!$fileId = File::getIdFromToken($token)) {
            throw new NotFoundHttpException(Yii::t(
                'app',
                'Ihre Session ist möglich abgelaufen. Bitte Laden Sie die Seite neu.'
            ));
        }

        // Get file
        if (!$fileModel = File::findOne([ 'id' => $fileId ])) {
            throw new NotFoundHttpException(Yii::t('app', 'Die angeforderte Datei wurde nicht gefunden.'));
        }

        // Try to delete the file
        if (!$fileModel->deleteFile()) {
            throw new NotFoundHttpException(Yii::t('app', 'Die Datei konnte nicht gelöscht werden.'));
        }

        // Yay
        return AjaxCalls::RESPONSE_SUCCESS;
    }

    /**
     * Returns a file size limit in bytes based on the PHP upload_max_filesize and post_max_size
     *
     * @return float|int
     *
     * @copyright Drupal/meustrus (https://stackoverflow.com/questions/13076480/php-get-actual-maximum-upload-size)
     * @license GPLv2
     */
    private function fileUploadMaxSize()
    {
        static $max_size = -1;

        if ($max_size < 0) {
            // Start with post_max_size.
            $post_max_size = $this->parseSize(ini_get('post_max_size'));
            if ($post_max_size > 0) {
                $max_size = $post_max_size;
            }

            // If upload_max_size is less, then reduce. Except if upload_max_size is
            // zero, which indicates no limit.
            $upload_max = $this->parseSize(ini_get('upload_max_filesize'));
            if ($upload_max > 0 && $upload_max < $max_size) {
                $max_size = $upload_max;
            }
        }
        return $max_size;
    }

    /**
     * Parse file size string from PHP config
     *
     * @param $size
     *
     * @return float
     *
     * @copyright Drupal/meustrus (https://stackoverflow.com/questions/13076480/php-get-actual-maximum-upload-size)
     * @license GPLv2
     */
    private function parseSize($size)
    {
        // Remove the non-unit characters from the size.
        $unit = preg_replace('/[^bkmgtpezy]/i', '', $size);

        // Remove the non-numeric characters from the size.
        $size = preg_replace('/[^0-9\.]/', '', $size);

        if ($unit) {
            // Find the position of the unit in the ordered string which is the power of
            // magnitude to multiply a kilobyte by.
            return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
        } else {
            return round($size);
        }
    }
}
