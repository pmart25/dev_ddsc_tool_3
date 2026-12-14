<?php

namespace frontend\models;

use Yii;

/**
 * This is the model class for table "source_message".
 *
 * @property int $id
 * @property string|null $category
 * @property string|null $message
 * @property string|null $Column4
 *
 * @property Message[] $messages
 */
class SourceMessage extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'source_message';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['message'], 'string'],
            [['category'], 'string'],
           
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'category' => Yii::t('app', 'Category'),
            'message' => Yii::t('app', 'Message'),
            'Column4' => Yii::t('app', 'Column4'),
        ];
    }

    /**
     * Gets query for [[Messages]].
     *
     * @return \yii\db\ActiveQuery|MessageQuery
     */
    public function getMessages()
    {
        return $this->hasMany(Message::className(), ['id' => 'id']);
    }

    public static function findIdentity( $id) {
        return static::findOne(['id' => $id]);

    }
   

    public static function findMessage( $stringMessage) {
        return static::findOne(['message' => $stringMessage]);

    }


    public static function deleteMessage( $stringMessage) {
        
        try {
            $sourceMessage = self::findOne(['message' => $stringMessage]);
            $sourceMessage->delete();
        } catch(e) 
        {
            Yii::error($e->getMessage());
            return false;
        }
       
        


    }

  /**
     * @param $id - id of the question, elearning, etc
     * @param $table_name - "question", "elearning", etc
     * @param $table_field - "title", "detail",
     * @return bool
     */
    /*  will be better that this function will be in frontend assets */
        
    public static function getTranslationCategory ($id, $table_name, $table_field)
    {
    $SourceMessageCategory = "id_".$id."_".$table_name."_".$table_field;
    return $SourceMessageCategory;

    }      
}
