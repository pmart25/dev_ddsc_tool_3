<?php

namespace common\models;

use common\models\gii\ViewAnswerByCompanies as giiViewAnswerByCompanies;

/**
 * Answer model
 */
class ViewAnswerByCompany extends giiViewAnswerByCompanies
{
    /**
     * @inheritdoc
     */
    public static function primaryKey()
    {
        return ['company_id', 'id'];
    }
}
