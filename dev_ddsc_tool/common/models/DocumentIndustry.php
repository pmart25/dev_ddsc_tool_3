<?php

declare(strict_types=1);

namespace common\models;

use common\models\gii\Industries;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $document_id
 * @property int $industry_id
 *
 * @property-read Document $document
 * @property-read Industries $industry
 */
class DocumentIndustry extends ActiveRecord
{
    public const RELATION_NAME = 'document_industry';
    public const DOCUMENT_RELATION_NAME = 'document';
    public const INDUSTRY_RELATION_NAME = 'industry';

    public const FIELD_ID = 'id';
    public const FIELD_DOCUMENT_ID = 'document_id';
    public const FIELD_INDUSTRY_ID = 'industry_id';

    public function rules(): array
    {
        return array_merge(
            parent::rules(),
            [
                [[self::FIELD_DOCUMENT_ID, self::FIELD_INDUSTRY_ID], 'required'],
                [[self::FIELD_DOCUMENT_ID, self::FIELD_INDUSTRY_ID], 'unique', 'targetAttribute' => [self::FIELD_DOCUMENT_ID, self::FIELD_INDUSTRY_ID]],
            ],
        );
    }

    public function getDocument(): ActiveQuery
    {
        return $this->hasOne(Document::class, [Document::FIELD_ID=> self::FIELD_DOCUMENT_ID ]);
    }

    public function getIndustry(): ActiveQuery
    {
        return $this->hasOne(Industries::class, [Industries::FIELD_ID=> self::FIELD_INDUSTRY_ID ]);
    }
}
