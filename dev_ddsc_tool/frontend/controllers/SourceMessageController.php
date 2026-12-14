<?php

namespace frontend\controllers;



use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\web\Response;


use frontend\models\Message;
use frontend\models\SourceMessage;
use common\models\Question;
use common\models\Elearning;


class SourceMessageController extends \yii\web\Controller
{
    public function actionCreate()
    {
        return $this->render('create');
    }

    public function actionUpdate()
    {
        return $this->render('update');
    }

    public function actionView()
    {
        return $this->render('view');
    }

}




 
  
