<?php

namespace common\models\gii;

use Yii;
use frontend\assets\ElearningsBackendAsset;

/**
 * This is the model class for table "elearning_questions".
 *
 * @property int $id
 * @property int $elearning_id
 * @property string $title
 * @property int $source_id
 * @property int $archived
 * @property int $sort
 * @property string $created_at
 * @property string $updated_at
 */
class ElearningQuestions extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'elearning_questions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['elearning_id', 'wissen_frage'], 'required'],
            [['elearning_id', 'source_id', 'archived', 'main_question', 'sort'], 'integer'],
            [['title', 'wissen_frage'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['elearning_id'], 'exist', 'skipOnError' => true, 'targetClass' => Elearnings::className(), 'targetAttribute' => ['elearning_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'elearning_id' => Yii::t('app', 'Elearning ID'),
            'title' => Yii::t('app', 'Title'),
            'wissen_frage' => Yii::t('app', 'Wissen Frage'),
            'source_id' => Yii::t('app', 'Source ID'),
            'archived' => Yii::t('app', 'Archived'),
            'main_question' => Yii::t('app', 'Hauptfrage'),
            'sort' => Yii::t('app', 'Sort'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearningAnswerGroups()
    {
        return $this->hasMany(ElearningAnswerGroups::className(), ['question_id' => 'id']);
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getElearning()
    {
        return $this->hasOne(Elearnings::className(), ['id' => 'elearning_id']);
    }

     /**   
     *  get the total questions by ElearningId
     * @return \yii\db\ActiveQuery
     */
    public static function getElearningTotalQuestions($elearningId)
    {


        //sql query

        
        return self::find()
        ->where([ 'elearning_id' => $elearningId, 'archived' =>  '0', 'main_question' => '0'])
        ->count();
        
    }


}
