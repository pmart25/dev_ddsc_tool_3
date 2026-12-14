<?php

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use Yii;

class DocumentForm extends \yii\base\Model
{
    public $user_id;
    public $year_report;
   

    public function rules()
    {
        return [
            ['user_id', 'required'],
            ['user_id', 'string'],
            ['year_report', 'string'],
        ];
    }
}