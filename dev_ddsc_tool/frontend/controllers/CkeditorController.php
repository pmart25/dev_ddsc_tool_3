<?php

namespace frontend\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;
use frontend\models\AjaxCalls;

/**
 * CRUD for question files
 */
class CkeditorController extends Controller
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

        $file = time()."_".$uploadedFile->name;
        $url = Yii::$app->urlManager->createAbsoluteUrl('/uploads/ckeditor/'.$file); 
        $uploadPath = Yii::getAlias('@webroot').'/uploads/ckeditor/'.$file; 
        //extensive suitability check before doing anything with the file� 
        if ($uploadedFile==null) 
        { $message = "No file uploaded."; } 
        else if ($uploadedFile->size == 0) 
        { $message = "The file is of zero length."; } 
        else if ($mime!="image/jpeg" && $mime!="image/png") 
        { $message = "The image must be in either JPG or PNG format. Please upload a JPG or PNG instead."; } 
        else if ($uploadedFile->tempName==null) 
        { $message = "You may be attempting to hack our server. We're on to you; expect a knock on the door sometime soon."; } 
        else { $message = ""; 
                $move = $uploadedFile->saveAs($uploadPath); 
                    if(!$move) { 
                        $message = "Error moving uploaded file. Check the script is granted Read/Write/Modify permissions."; 
                    } 
        } $funcNum = $_GET['CKEditorFuncNum'] ; 
        echo "<script type='text/javascript'>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '$message');
        </script>";

        // Deliver file
        $fileModel->deliverFile();
    }

    /**
     * File upload
     *
     * @param string $token
     * @return string|array
     */
    public function actionCreate()
    {
        $funcNum = $_REQUEST['CKEditorFuncNum'];
        
        if($_FILES['upload']) {
            
            if (($_FILES['upload'] == "none") OR (empty($_FILES['upload']['name']))) {
                $message = Yii::t('app', "Please Upload an image.");
            }
            
            else if ($_FILES['upload']["size"] == 0 OR $_FILES['upload']["size"] > 5*1024*1024)
            {
                $message = Yii::t('app', "The image should not exceed 5MB.");
            }
            
            else if ( ($_FILES['upload']["type"] != "image/jpg")
                AND ($_FILES['upload']["type"] != "image/jpeg")
                AND ($_FILES['upload']["type"] != "image/png"))
            {
                $message = Yii::t('app', "The image type should be JPG , JPEG Or PNG.");
            }
            
            else if (!is_uploaded_file($_FILES['upload']["tmp_name"])){
                
                $message = Yii::t('app', "Upload Error, Please try again.");
            }
            
            else {
                //you need this (use yii\db\Expression;) for RAND() method
                $random = rand(123456789, 9876543210);
                
                $extension = pathinfo($_FILES['upload']['name'], PATHINFO_EXTENSION);
                
                //Rename the image here the way you want
                $name = date("m-d-Y-h-i-s", time())."-".$random.'.'.$extension;
                
                // Here is the folder where you will save the images
                $folder = 'uploads/elearnings/';
                
                $url = Yii::$app->urlManager->createAbsoluteUrl($folder.$name);
                
                move_uploaded_file( $_FILES['upload']['tmp_name'], $folder.$name );
                
            }
            
            echo '<script type="text/javascript">window.parent.CKEDITOR.tools.callFunction("'
                .$funcNum.'", "'.$url.'", "'.$message.'" );</script>';
                
        }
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
        /* if (!$fileId = File::getIdFromToken($token)) {
            throw new NotFoundHttpException(Yii::t(
                'app',
                'Ihre Session ist möglich abgelaufen. Bitte Laden Sie die Seite neu.'
            ));
        } */

        // Get file
        /* if (!$fileModel = File::findOne([ 'id' => $fileId ])) {
            throw new NotFoundHttpException(Yii::t('app', 'Die angeforderte Datei wurde nicht gefunden.'));
        } */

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
