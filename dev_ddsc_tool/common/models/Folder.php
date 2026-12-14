<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $name
 * @property int $parent_id
 *
 * @property-read Folder $parent
 * @property-read Folder[] $children
 * @property-read Document[] $documents
 * @property-read string $icon
 */
class Folder extends ActiveRecord implements Iconable
{
    public const RELATION_NAME = 'folder';
    public const PARENT_RELATION_NAME = 'parent';
    public const CHILDREN_RELATION_NAME = 'children';
    public const DOCUMENTS_RELATION_NAME = 'documents';

    public const FIELD_ID = 'id';
    public const FIELD_NAME = 'name';
    public const FIELD_PARENT_ID = 'parent_id';
    public const FIELD_BELONGS_COMPANY_ID = 'belongs_company_id';
    public const NO_COMPANY_ID = 0;

    public function rules(): array
    {
        return array_merge(
            parent::rules(),
            [
                [[self::FIELD_NAME, self::FIELD_PARENT_ID], 'required'],
                //[[self::FIELD_NAME, self::FIELD_PARENT_ID], 'unique', 'targetAttribute' => [self::FIELD_NAME, self::FIELD_PARENT_ID]],
                [self::FIELD_NAME, 'trim'],
                [self::FIELD_NAME, 'string'],
                [self::FIELD_PARENT_ID, 'integer'],
            ],
        );
    }

    public function getParent(): ActiveQuery
    {
        return $this->hasOne(self::class, [self::FIELD_ID => self::FIELD_PARENT_ID])
            ->inverseOf(self::CHILDREN_RELATION_NAME);
    }


    public function getParentNoCompany(): ActiveQuery
    {
        return $this->hasMany(self::class, [ self::FIELD_BELONGS_COMPANY_ID => self::NO_COMPANY_ID ])
            ->inverseOf(self::PARENT_RELATION_NAME);
    }


    public function getChildren(): ActiveQuery
    {
        return $this->hasMany(self::class, [self::FIELD_PARENT_ID => self::FIELD_ID])
        ->andWhere(['belongs_company_id'=>'0'])->inverseOf(self::PARENT_RELATION_NAME);
    }



    public static function getGeneralFolders(): Array
    {
        return self::find()->where([ "belongs_company_id" => self::NO_COMPANY_ID])->all();

        //see working with relational data

         // https://www.yiiframework.com/doc/guide/2.0/en/db-active-record
         //declaring relations
    }

    public static function getGeneralDocuments($parent_id): Array
    {
        return Documents::find()->andWhere([ "belongs_company_id" => self::NO_COMPANY_ID, "parent" => $parent_id])->all();

        //see working with relational data

         // https://www.yiiframework.com/doc/guide/2.0/en/db-active-record
         //declaring relations


         /* to do


  probar con filtrar antes del return de getChildren

         */ 
    }


    public function getDocuments(): ActiveQuery
    {
        return $this->hasMany(Document::class, [Document::FIELD_FOLDER_ID=> self::FIELD_ID])
            ->inverseOf(self::RELATION_NAME);
    }

    public function getIcon(): string
    {
        return 'fas fa-folder';
    }
}
