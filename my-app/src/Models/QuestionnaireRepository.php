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
        $statuses = [1,2,3];
        if ($allowDraft) {
            $statuses[] = 2;
        }

        $placeholders = implode(',', array_fill(0, count($statuses), '?'));
        $sql = 'SELECT id, title FROM questionnaires WHERE id = ? LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!is_array($row)) {
            return null;
        }

        return new QuestionnaireTitleDto(
            id: (int) $row['id'],
            title: (string) $row['title'],
        );
    }

    /**
     * @return QuestionnaireTitleDto[]
     */
    public function findAllTitles(bool $isAdmin = false): array
    {
        if ($isAdmin) {
            $sql = 'SELECT id, title FROM questionnaires ORDER BY title ASC';
            $stmt = $this->pdo->query($sql);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $sql = 'SELECT id, title FROM questionnaires WHERE status = 1 ORDER BY title ASC';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        if (!is_array($rows)) {
            return [];
        }

        $result = [];
        foreach ($rows as $row) {
            $result[] = new QuestionnaireTitleDto(
                id: (int) $row['id'],
                title: (string) $row['title'],
            );
        }

        return $result;
    }
}