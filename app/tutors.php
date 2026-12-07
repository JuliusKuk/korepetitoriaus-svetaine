<?php

function findSubjects(PDO $db): array
{
    return $db->query('SELECT id, name FROM subjects ORDER BY name')->fetchAll();
}

function findTutorOffers(PDO $db, ?int $subjectId, ?int $grade, ?float $maxPrice, string $sort = 'name'): array
{
    $sql = 'SELECT u.id AS tutor_id, u.name AS tutor_name, p.experience_years,
                   s.name AS subject_name, ts.price, ts.min_grade, ts.max_grade
            FROM tutor_subjects ts
            JOIN tutor_profiles p ON p.user_id = ts.tutor_id
            JOIN users u ON u.id = p.user_id
            JOIN subjects s ON s.id = ts.subject_id
            WHERE u.role = :role';
    $params = ['role' => 'tutor'];

    if ($subjectId !== null) {
        $sql .= ' AND s.id = :subject_id';
        $params['subject_id'] = $subjectId;
    }
    if ($grade !== null) {
        $sql .= ' AND ts.min_grade <= :grade_min AND ts.max_grade >= :grade_max';
        $params['grade_min'] = $grade;
        $params['grade_max'] = $grade;
    }
    if ($maxPrice !== null) {
        $sql .= ' AND ts.price <= :max_price';
        $params['max_price'] = $maxPrice;
    }
    $orderBy = [
    'name' => 'u.name, s.name',
    'price_asc' => 'ts.price ASC, u.name, s.name',
    'price_desc' => 'ts.price DESC, u.name, s.name',
    'experience' => 'p.experience_years DESC, u.name, s.name'
];

$sql .= ' ORDER BY ' . ($orderBy[$sort] ?? $orderBy['name']);
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function findTutor(PDO $db, int $id): ?array
{
    $stmt = $db->prepare('SELECT u.id, u.name, p.bio, p.experience_years
                         FROM users u JOIN tutor_profiles p ON p.user_id = u.id
                         WHERE u.id = :id AND u.role = :role');
    $stmt->execute(['id' => $id, 'role' => 'tutor']);
    $tutor = $stmt->fetch();
    if (!$tutor) {
        return null;
    }
    $stmt = $db->prepare('SELECT s.name, ts.price, ts.min_grade, ts.max_grade
                         FROM tutor_subjects ts JOIN subjects s ON s.id = ts.subject_id
                         WHERE ts.tutor_id = :id ORDER BY s.name');
    $stmt->execute(['id' => $id]);
    $tutor['subjects'] = $stmt->fetchAll();
    return $tutor;
}
