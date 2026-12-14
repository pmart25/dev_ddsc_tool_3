<?php

namespace common\models;

use common\models\gii\ViewAnswersByCompanies as giiViewAnswersByCompanies;

/**
 * Answer model
 */
class ViewAnswersByCompany extends giiViewAnswersByCompanies
{
    /**
     * @inheritdoc
     */
    public static function primaryKey()
    {
        return ['company_id', 'id'];
    }
}
