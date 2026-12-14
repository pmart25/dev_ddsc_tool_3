<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class QuestionnaireRepository
{
    public function __construct(
        private readonly PDO $pdo,
    ) {}

    public function findTitleById(int $id, bool $allowDraft = false): ?QuestionnaireTitleDto
    {
        $statuses = [1];
        if ($allowDraft) {
            $statuses[] = 2;
        }

        $placeholders = implode(',', array_fill(0, count($statuses), '?'));
        $sql = "SELECT id, title FROM questionnaires WHERE id = ? AND status IN ({$placeholders}) LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id, ...$statuses]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($row)) {
            return null;
        }

        return new QuestionnaireTitleDto(
            id: (int) $row['id'],
            title: (string) $row['title'],
        );
    }
}