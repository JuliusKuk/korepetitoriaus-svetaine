<?php

require_once __DIR__ . '/database.php';

function getTutorMonthlyReport(int $tutorId, string $month): array
{
    $start = new DateTimeImmutable(
    $month . '-01',
    new DateTimeZone('Europe/Vilnius'));
    $end = $start->modify('+1 month');

    $sql = "
        SELECT
            lessons.id,
            lessons.starts_at,
            lessons.price,
            subjects.name AS subject_name,
            users.name AS student_name
        FROM lessons
        JOIN subjects ON subjects.id = lessons.subject_id
        LEFT JOIN users ON users.id = lessons.student_id
        WHERE lessons.tutor_id = :tutor_id
          AND lessons.status = 'completed'
          AND lessons.starts_at >= :start_date
          AND lessons.starts_at < :end_date
        ORDER BY lessons.starts_at ASC
    ";

    $stmt = database()->prepare($sql);

    $stmt->execute([
        'tutor_id' => $tutorId,
        'start_date' => $start->format('Y-m-d H:i:s'),
        'end_date' => $end->format('Y-m-d H:i:s')
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}