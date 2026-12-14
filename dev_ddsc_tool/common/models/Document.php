<?php

declare(strict_types=1);

namespace common\models;

use common\models\gii\Industries;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property int $folder_id
 * @property bool $is_published
 * @property int $company_id
 * @property string $content [blob]
 * @property \DateTime $modified_at
 *
 * @property-read Folder $folder
 * @property-read Company $company
 * @property-read Question[] $questions
 * @property-read Industries[] $industries
 * @property-read string $icon
 */
class Document extends ActiveRecord implements Iconable
{
    public const RELATION_NAME = 'document';
    public const QUESTION_RELATION_NAME = 'questions';
    public const COMPANY_RELATION_NAME = 'company';

    public const FIELD_ID = 'id';
    public const FIELD_NAME = 'name';
    public const FIELD_FOLDER_ID = 'folder_id';
    public const FIELD_IS_PUBLISHED = 'is_published';
    public const FIELD_COMPANY_ID = 'company_id';
    public const FIELD_CONTENT = 'content';
    public const FIELD_MODIFIED_AT = 'modified_at';
    public const FIELD_BELONGS_COMPANY_ID = 'belongs_company_id';
    public const NO_COMPANY_ID = 0;

    public const SCENARIO_CREATE = 'create';
    public const SCENARIO_UPDATE = 'update';
    public static $message;
    public function rules(): array
    {
        return array_merge(
            parent::rules(),
            [
                [[self::FIELD_NAME, self::FIELD_FOLDER_ID], 'required'],
                [self::FIELD_CONTENT, 'required', 'on' => self::SCENARIO_CREATE],
                [[self::FIELD_NAME, self::FIELD_FOLDER_ID], 'unique', 'targetAttribute' => [self::FIELD_NAME, self::FIELD_FOLDER_ID]],
                [self::FIELD_NAME, 'trim'],
                [self::FIELD_NAME, 'string'],
                [self::FIELD_IS_PUBLISHED, 'boolean'],
                [self::FIELD_COMPANY_ID, 'integer'],
                [self::FIELD_CONTENT, 'file'],
                [self::FIELD_BELONGS_COMPANY_ID, 'integer'],

            ],
        );
    }

    public function getFolder(): ActiveQuery
    {
        return $this->hasOne(Folder::class, [Folder::FIELD_ID=> self::FIELD_FOLDER_ID ])
            ->inverseOf(Folder::DOCUMENTS_RELATION_NAME);
    }

    public function getQuestions(): ActiveQuery
    {
        return $this->hasMany(Question::class, [Question::FIELD_ID => QuestionDocument::FIELD_QUESTION_ID])
            ->viaTable(QuestionDocument::RELATION_NAME, [QuestionDocument::FIELD_DOCUMENT_ID => self::FIELD_ID])
            ->inverseOf(Question::DOCUMENTS_RELATION_NAME);
    }
    public function getCompany(): ActiveQuery
    {
        return $this->hasOne(Company::class, [Company::FIELD_ID=> self::FIELD_COMPANY_ID])
            ->inverseOf(Company::DOCUMENTS_RELATION_NAME);
    }

    public function getIndustries(): ActiveQuery
    {
        return $this->hasMany(Industries::class, [Industries::FIELD_ID => DocumentIndustry::FIELD_INDUSTRY_ID])
            ->viaTable(DocumentIndustry::RELATION_NAME, [DocumentIndustry::FIELD_DOCUMENT_ID => self::FIELD_ID])
            ->inverseOf(Industries::DOCUMENTS_RELATION_NAME);
    }

    public function getIcon(): string
    {
        $iconClasses = ['fas fa-file-alt'];

        if (!$this->is_published)
        {
            $iconClasses[] = 'color-draft';
        }

        if ($this->company_id)
        {
            $iconClasses[] = 'color-private';
        }
        elseif ((int) $this->getIndustries()->count() > 0)
        {
            $iconClasses[] = 'color-protected';
        }
        else
        {
            $iconClasses[] = 'color-public';
        }

        return implode(' ', $iconClasses);
    }

    public function getHoverTitle(): string
    {
        return $this->company?->name ?? implode(', ', array_column($this->industries, 'name'));
    }

    public function isAccessibleForCompany(Company $company): bool
    {
        return ((int) $this->getIndustries()->count() === 0 || \in_array($company->industry_id, array_column($this->industries, Industries::FIELD_ID), true))
            && !$this->company_id || $this->company_id === $company->id;
    }
}
