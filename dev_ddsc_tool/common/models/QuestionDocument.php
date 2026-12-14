<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $question_id
 * @property int $document_id
 *
 * @property-read Question $question
 * @property-read Document $document
 */
class QuestionDocument extends ActiveRecord
{
    public const RELATION_NAME = 'question_document';

    public const FIELD_ID = 'id';
    public const FIELD_QUESTION_ID = 'question_id';
    public const FIELD_DOCUMENT_ID = 'document_id';

    public function rules(): array
    {
        return array_merge(
            parent::rules(),
            [
                [[self::FIELD_QUESTION_ID, self::FIELD_DOCUMENT_ID], 'required'],
                [[self::FIELD_QUESTION_ID, self::FIELD_DOCUMENT_ID], 'integer'],
                [[self::FIELD_QUESTION_ID, self::FIELD_DOCUMENT_ID], 'unique', 'targetAttribute' => [self::FIELD_QUESTION_ID, self::FIELD_DOCUMENT_ID]],
            ],
        );
    }

    public function getQuestion(): ActiveQuery
    {
        return $this->hasOne(Question::class, [Question::FIELD_ID => self::FIELD_QUESTION_ID]);
    }

    public function getDocument(): ActiveQuery
    {
        return $this->hasOne(Document::class, [Document::FIELD_ID => self::FIELD_DOCUMENT_ID]);
    }
}
