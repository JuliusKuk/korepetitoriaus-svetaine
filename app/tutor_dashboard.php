
<?php

// Korepetitoriaus profilio duomenys
function getTutorProfile(PDO $db, int $tutorId): array
{
    $stmt = $db->prepare(
        'SELECT bio, experience_years
         FROM tutor_profiles
         WHERE user_id = ?'
    );

    $stmt->execute([$tutorId]);

    return $stmt->fetch() ?: [];
}

// Profilio atnaujinimas
function updateTutorProfile(PDO $db, int $tutorId, string $bio, int $experience): void
{
    $stmt = $db->prepare(
        'UPDATE tutor_profiles
         SET bio = ?, experience_years = ?
         WHERE user_id = ?'
    );

    $stmt->execute([$bio, $experience, $tutorId]);
}

// Visi dalykai ir korepetitoriaus pasirinkti tarifai
function getDashboardSubjects(PDO $db, int $tutorId): array
{
    $stmt = $db->prepare(
        'SELECT s.id, s.name, ts.price, ts.min_grade,
                ts.max_grade, ts.tutor_id
         FROM subjects s
         LEFT JOIN tutor_subjects ts
         ON s.id = ts.subject_id AND ts.tutor_id = ?
         ORDER BY s.name'
    );

    $stmt->execute([$tutorId]);

    return $stmt->fetchAll();
}

// Dalyko pridėjimas arba atnaujinimas
function saveTutorSubject(PDO $db, int $tutorId, int $subjectId, string $price, int $minGrade, int $maxGrade): void
{
    $stmt = $db->prepare(
        'INSERT INTO tutor_subjects
         (tutor_id, subject_id, price, min_grade, max_grade)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
         price = VALUES(price),
         min_grade = VALUES(min_grade),
         max_grade = VALUES(max_grade)'
    );

    $stmt->execute([
        $tutorId, $subjectId, $price, $minGrade, $maxGrade
    ]);
}

// Mokomojo dalyko pašalinimas
function removeTutorSubject(PDO $db, int $tutorId, int $subjectId): bool
{
    $stmt = $db->prepare(
        'DELETE FROM tutor_subjects
         WHERE tutor_id = ? AND subject_id = ?'
    );

    $stmt->execute([$tutorId, $subjectId]);

    return $stmt->rowCount() > 0;
}

// Korepetitoriaus rezervacijos
function getTutorBookings(PDO $db, int $tutorId): array
{
    $stmt = $db->prepare(
        "SELECT l.*, s.name AS subject_name,
                u.name AS student_name
         FROM lessons l
         JOIN subjects s ON s.id = l.subject_id
         JOIN users u ON u.id = l.student_id
         WHERE l.tutor_id = ?
         AND l.status IN ('booked', 'completed')
         ORDER BY l.starts_at"
    );

    $stmt->execute([$tutorId]);

    return $stmt->fetchAll();
}

// Pamokos pažymėjimas įvykusia
function completeTutorLesson(PDO $db, int $tutorId, int $lessonId, string $cutoff): bool
{
    $stmt = $db->prepare(
        "UPDATE lessons
         SET status = 'completed'
         WHERE id = ?
         AND tutor_id = ?
         AND status = 'booked'
         AND student_id IS NOT NULL
         AND starts_at <= ?"
    );

    $stmt->execute([$lessonId, $tutorId, $cutoff]);

    return $stmt->rowCount() > 0;
}

// Korepetitoriaus statistika
function getTutorStatistics(PDO $db, int $tutorId, string $now): array
{
    $stmt = $db->prepare(
        "SELECT
            COUNT(CASE WHEN status = 'available'
                AND starts_at > ? THEN 1 END) AS available_count,
            COUNT(CASE WHEN status = 'booked'
                AND starts_at > ? THEN 1 END) AS booked_count,
            COUNT(CASE WHEN status = 'completed'
                THEN 1 END) AS completed_count,
            COALESCE(SUM(CASE WHEN status = 'completed'
                THEN price ELSE 0 END), 0) AS total_value
         FROM lessons
         WHERE tutor_id = ?"
    );

    $stmt->execute([$now, $now, $tutorId]);

    return $stmt->fetch();
}
