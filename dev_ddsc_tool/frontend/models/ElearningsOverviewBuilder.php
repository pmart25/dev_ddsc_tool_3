<?php

namespace frontend\models;

use common\models\gii\CompaniesHasUsers;
use Yii;
use yii\base\Model;
use common\models\User;
use common\models\Elearning;
use common\models\gii\ElearningsHasUsers;
use yii\db\Expression;

/**
 * ElearningsOverviewBuilder build your elearnings table in a flexible way
 */
class ElearningsOverviewBuilder extends Model
{
    /** @var $query ElearningsOverviewBuilder|\yii\db\ActiveQuery */
    private $query;

    /**
     * Begin with the query builder
     *
     * @return ElearningsOverviewBuilder|\yii\db\ActiveQuery
     */
    public static function start()
    {
        // Create new query builder
        $queryBuilder = new self();

        // Get elearnings model
        $queryBuilder->query = Elearning::find();

        // Begin with building the contents
        $queryBuilder->query->select([
            Elearning::tableName().'.id',
            Elearning::tableName().'.title'
        ])->groupBy(
            Elearning::tableName().'.id'
        );

        return $queryBuilder;
    }

    /**
     * @param array $companyIds
     *
     * @return $this
     */
    public function selectAssignee(array $companyIds)
    {
        // TODO: Return the correct user data for output
        // Add user data to select field with title assignee
        return $this->query->addSelect([
            new Expression('GROUP_CONCAT('.User::tableName().'.username) as assignee'),
            // TDOD: Assigned date not correct
            new Expression('GROUP_CONCAT('.ElearningsHasUsers::tableName().'.created_at) as assignmentTime')
        ])

        // Filter by company id
        ->leftJoin(
            CompaniesHasUsers::tableName(),
            CompaniesHasUsers::tableName().'.company_id IN (:companyIds)'
        )

        // Filter by users that are assigned to an elearning
        ->leftJoin(
            ElearningsHasUsers::tableName(),
            ElearningsHasUsers::tableName().'.elearnings_id = '.Elearning::tableName().'.id AND '.
            ElearningsHasUsers::tableName().'.relation_type = :relationType'
        )

        // Filter users relation to a elearning
        ->leftJoin(
            User::tableName(),
            User::tableName().'.id = '.CompaniesHasUsers::tableName().'.user_id AND '.
            User::tableName().'.id = '.ElearningsHasUsers::tableName().'.users_id'
        )

        // Add company ids and assignment type to request
        ->addParams([
            ':relationType' => Elearning::ASSIGNMENT_TYPE_EDITOR,
            ':companyIds' => implode(',', $companyIds)
        ]);
    }

    public function execute()
    {
        return $this->query->asArray()->all();
    }

    /**
     * Output dump of current request or the raw sql statement, if dump is false
     *
     * @param bool $dump False, if you want the raw sql statement
     */
    public function debug(bool $dump = true)
    {
        echo '<pre>';

        if ($dump) {
            print_r($this->query->asArray()->all());
        } else {
            var_dump($this->query->createCommand()->getRawSql());
        }

        die();
    }
}
