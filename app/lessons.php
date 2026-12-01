
<?php

function getTutorSubjects(PDO $db, int $tutorId): array
{
    $stmt = $db->prepare(
        'SELECT s.id, s.name, ts.price
         FROM tutor_subjects ts
         JOIN subjects s ON s.id = ts.subject_id
         WHERE ts.tutor_id = ?
         ORDER BY s.name'
    );

    $stmt->execute([$tutorId]);

    return $stmt->fetchAll();
}

// READ
function getTutorLessons(PDO $db, int $tutorId): array
{
    $stmt = $db->prepare(
        'SELECT l.*, s.name AS subject_name
         FROM lessons l
         JOIN subjects s ON s.id = l.subject_id
         WHERE l.tutor_id = ?
         ORDER BY l.starts_at'
    );

    $stmt->execute([$tutorId]);

    return $stmt->fetchAll();
}

// CREATE
function createLesson(PDO $db, int $tutorId, int $subjectId, string $startsAt): bool
{
    $stmt = $db->prepare(
        'INSERT INTO lessons (tutor_id, subject_id, starts_at, price)
         SELECT tutor_id, subject_id, ?, price
         FROM tutor_subjects
         WHERE tutor_id = ? AND subject_id = ?'
    );

    $stmt->execute([$startsAt, $tutorId, $subjectId]);

    return $stmt->rowCount() > 0;
}

// UPDATE
function updateLesson(PDO $db, int $id, int $tutorId, int $subjectId, string $startsAt, string $now): bool
{
    $stmt = $db->prepare(
        "UPDATE lessons l
         JOIN tutor_subjects ts
         ON ts.tutor_id = l.tutor_id AND ts.subject_id = ?
         SET l.subject_id = ts.subject_id,
             l.starts_at = ?,
             l.price = ts.price
         WHERE l.id = ?
         AND l.tutor_id = ?
         AND l.status = 'available'
         AND l.starts_at > ?"
    );

    $stmt->execute([$subjectId, $startsAt, $id, $tutorId, $now]);

    return $stmt->rowCount() > 0;
}

// DELETE
function deleteLesson(PDO $db, int $id, int $tutorId, string $now): bool
{
    $stmt = $db->prepare(
        "DELETE FROM lessons
         WHERE id = ?
         AND tutor_id = ?
         AND status = 'available'
         AND starts_at > ?"
    );

    $stmt->execute([$id, $tutorId, $now]);

    return $stmt->rowCount() > 0;
}
