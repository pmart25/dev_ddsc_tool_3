<?php


namespace frontend\models;


use yii\base\Model;

class ElearningAssignmentForm extends Model
{
    public array $selectedUsers = [];
    public ?string $dueDate = null;
    public ?string $interval = null;

    public function rules(): array
    {
        return [
            [['selectedUsers', 'dueDate', 'interval'], 'required'],
           
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'selectedUsers' => \Yii::t('app', 'Zugewiesene Nutzer'),
            'dueDate' => \Yii::t('app', 'Fälligkeitsdatum'),
            'interval' => \Yii::t('app', 'Schulungsintervall'),
        ];
    }
}
