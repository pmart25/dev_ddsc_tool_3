<?php

declare(strict_types=1);

namespace App\Models;

use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Query\Query;

final class QuestionnaireRepository
{
    public function __construct(
        private readonly ConnectionInterface $db,
    ) {}

    public function findTitleById(int $id, bool $allowDraft = false): ?QuestionnaireTitleDto
    {
        $statuses = [1]; // PUB_STATUS_PUBLISHED
        if ($allowDraft) {
            $statuses[] = 2; // PUB_STATUS_DRAFT
        }

        $row = (new Query($this->db))
            ->select(['id', 'title'])
            ->from('questionnaires')
            ->where(['id' => $id])
            ->andWhere(['in', 'status', $statuses])
            ->one();

        if ($row === false || $row === null) {
            return null;
        }

        return new QuestionnaireTitleDto(
            id: (int) $row['id'],
            title: (string) $row['title'],
        );
    }
}