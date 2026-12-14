<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "mindmap_short_text".
 *
 * @property int $id
 * @property int $question_id
 * @property int $answer_id
 * @property int $rule_type
 * @property string|null $short_text
 * @property string|null $icon
 * @property string $created_at
 * @property string $updated_at
 */
class MindmapAnswerShorttext extends \yii\db\ActiveRecord
{


    /*
    •	<icon BUILTIN="button_ok"/>
    •	<icon BUILTIN="button_cancel"/>
    •	<icon BUILTIN="messagebox_warning"/>
    •	<icon BUILTIN="hourglass"/>
    •	<icon BUILTIN="info"/>
    */


    /** @var int ANSWER_ICON_OK */
    const ANSWER_ICON_OK = 1;

    /** @var int ANSWER_ICON_CANCEL */
    const ANSWER_ICON_CANCEL = 2;

    /** @var int ANSWER_ICON_WARNING */
    const ANSWER_ICON_WARNING = 3;

    /** @var int ANSWER_ICON_HOURGLASS */
    const ANSWER_ICON_HOURGLASS = 4;

    /** @var int ANSWER_ICON_INFO */
    const ANSWER_ICON_INFO = 5;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mindmap_answer_short_text';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['question_id','answer_field_id'], 'required'],
            [['question_id','answer_field_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['short_text', 'icon'], 'string', 'max' => 255],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'question_id' => Yii::t('app', 'Answer ID'),
            'answer_field_id' => Yii::t('app', 'Answer ID'),
            'short_text' => Yii::t('app', 'Shorttext'),
            'icon' => Yii::t('app', 'Icon'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }
}
