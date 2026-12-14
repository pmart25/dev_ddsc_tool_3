<?php

namespace frontend\controllers;

use yii\web\Controller;
use common\models\Elearning;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\File;

/**
 * Class UnitTestController
 * @package frontend\controllers
 */
class UnitTestController extends Controller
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
                        'actions' => ['test', 'test2'],
                        
                    ],
                   
                ],
            ],
        ];
    }

    /*
        public function renderAjax($view, $data = null, $return = false)
        {

            $renderOutput = parent::renderAjax($view, $data, true);

            if (\Yii::$app->params['testing-env']) {
                return $renderOutput;
            } else {
                return $renderOutput;
            }
        }
    */

     /**
     * @param $id
     *
     * @return bool|string
     * @throws \yii\base\InvalidConfigException
     */
    public function actionTest()
    {
       
        $elearningModel = Elearning::find()->where([ 'id' => 1])->one();

        return $this->render("test", [
            'elearningModel' => $elearningModel,
        
        ]);
    }
    

    public function actionTest2()
    {
       
        $questionnaireModel = Elearning::find()->where([ 'id' => 77])->one();

        return $this->render("test_vue", [
            'questionnaireModel' => $questionnaireModel,
        
        ]);
    }
    public static function getFilePresent ($file_name)
    {
    
            $files = scandir('/');
            foreach ($files as $file) {
                if (strpos('to-dlkkl', $file) !== false) {
                    //file found
                }
                echo "<p>file name: ".$file."</p>";
            }
    
            $result = 0;
            $directory = 'C:\laragon_update_ddsc_php\www\dev_ddsc_tool\uploads'; // Replace with the actual directory path
            $entries = scandir($directory);
            foreach ($entries as $key => $entry) {
                echo "<p>iteration: ".$key."  -  value entry: ".$entry."</p> ";
                if ($entry !== '.' && $entry !== '..') {
                    $path = $directory . '/' . $entry;
                    if (is_file($path)) {
                        echo "<p>File: {$path}</p>";
                        $result = 1; //file present;
                    } elseif (is_dir($path)) {
                        echo "</p>Directory: {$path}</p>";
                        echo "<p>load sub directory</p> ";
                        $SubDirectory = $path;
                        $SubEntries = scandir($SubDirectory);
                        foreach ($SubEntries as $SubEntry) {
                            echo "<p>path subEntry: ".$SubEntry."</p> ";
                            //$pathSubEntry = substr( $SubEntry, 0, strlen($SubEntry)-3);
                            
                            if ($SubEntry)
                            {
                                //echo "<p> --> path subEntry present in DB.</p> ";
                                $result = 1; //file present;
                            }
                            else
                            {
    
                                //echo "<p> --> path subEntry present in DB.</p> ";
                            }
    
                          /*  
    
                              if ($SubEntry !== '.' && $SubEntry !== '..') {
                                
                                if ($entry !== '.' && $entry !== '..') {
                                    if (is_file($path)) {
                                        echo "<p>  --> File: {$path}</p>";
                                        // is file there:
    
                                        // $filesInDb = Files::find([ file_name => $pathSubEntry] )->one();
                                    } elseif (is_dir($path)) {
                                        echo "</p> --> Directory: {$path}</p>";
                                        //$directory = 'path/to/directory'; // Replace with the actual directory path
                                    }        
                        
                                }
                            } */
                           }   //end else
                        
                        
                    }
                }
            }
       return $result;
    }  //end of function 
    
}
