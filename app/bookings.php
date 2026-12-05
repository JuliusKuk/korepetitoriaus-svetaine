
<?php

// Laisvų korepetitoriaus pamokų paieška
function getAvailableLessons(PDO $db, int $tutorId, string $now): array
{
    $stmt = $db->prepare(
        "SELECT l.*, s.name AS subject_name
         FROM lessons l
         JOIN subjects s ON s.id = l.subject_id
         WHERE l.tutor_id = ?
         AND l.status = 'available'
         AND l.student_id IS NULL
         AND l.starts_at > ?
         ORDER BY l.starts_at"
    );

    $stmt->execute([$tutorId, $now]);

    return $stmt->fetchAll();
}

// Pamokos rezervavimas
function bookLesson(PDO $db, int $lessonId, int $studentId, int $subjectId, string $startsAt, string $price, string $now): bool
{
    $stmt = $db->prepare(
        "UPDATE lessons
         SET student_id = ?, status = 'booked'
         WHERE id = ?
         AND status = 'available'
         AND student_id IS NULL
         AND subject_id = ?
         AND starts_at = ?
         AND price = ?
         AND starts_at > ?"
    );

    $stmt->execute([
        $studentId, $lessonId, $subjectId,
        $startsAt, $price, $now
    ]);

    return $stmt->rowCount() > 0;
}

// Mokinio rezervuotų pamokų sąrašas
function getStudentBookings(PDO $db, int $studentId): array
{
    $stmt = $db->prepare(
        'SELECT l.*, s.name AS subject_name,
                u.name AS tutor_name
         FROM lessons l
         JOIN subjects s ON s.id = l.subject_id
         JOIN users u ON u.id = l.tutor_id
         WHERE l.student_id = ?
         ORDER BY l.starts_at'
    );

    $stmt->execute([$studentId]);

    return $stmt->fetchAll();
}

// Rezervacijos atšaukimas
function cancelBooking(PDO $db, int $lessonId, int $studentId, string $now): bool
{
    $stmt = $db->prepare(
        "UPDATE lessons
         SET student_id = NULL, status = 'available'
         WHERE id = ?
         AND student_id = ?
         AND status = 'booked'
         AND starts_at > ?"
    );

    $stmt->execute([$lessonId, $studentId, $now]);

    return $stmt->rowCount() > 0;
}
