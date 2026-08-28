<?php
require_once __DIR__ . '/../config/database.php';
$db = new Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();

    // 1. Update passwords
    $updatePass = $conn->prepare("UPDATE users SET password_hash = :hash WHERE email = :email");

    $passMap = [
        'admin@internportal.local'   => 'admin123',
        'mentor@internportal.local'  => 'mentor123',
        'student@internportal.local' => 'student123',
    ];

    foreach ($passMap as $email => $plain) {
        $hash = password_hash($plain, PASSWORD_BCRYPT);
        $updatePass->execute([':hash' => $hash, ':email' => $email]);
        echo "Updated password for $email\n";
    }

    // 2. Create mentor record for mentor user (id=2)
    $checkMentor = $conn->prepare("SELECT id FROM mentors WHERE user_id = :uid");
    $checkMentor->execute([':uid' => 2]);
    if (!$checkMentor->fetch()) {
        $insertMentor = $conn->prepare("INSERT INTO mentors (user_id, department) VALUES (:uid, :dept)");
        $insertMentor->execute([':uid' => 2, ':dept' => 'Computer Science']);
        echo "Created mentor record for mentor@internportal.local (Dept: Computer Science)\n";
    } else {
        echo "Mentor record already exists for mentor@internportal.local\n";
    }

    // 3. Get mentor id for student assignment
    $mentorRow = $conn->query("SELECT id FROM mentors WHERE user_id = 2")->fetch();
    $mentorId = $mentorRow ? $mentorRow['id'] : null;

    // 4. Create student record for student user (id=3)
    $checkStudent = $conn->prepare("SELECT id FROM students WHERE user_id = :uid");
    $checkStudent->execute([':uid' => 3]);
    if (!$checkStudent->fetch()) {
        $insertStudent = $conn->prepare("INSERT INTO students (user_id, mentor_id, university, start_date, end_date, status) VALUES (:uid, :mid, :uni, :start, :end, 'active')");
        $insertStudent->execute([
            ':uid'   => 3,
            ':mid'   => $mentorId,
            ':uni'   => 'State University',
            ':start' => '2026-01-15',
            ':end'   => '2026-07-15',
        ]);
        echo "Created student record for student@internportal.local (Mentor: $mentorId, Uni: State University)\n";
    } else {
        echo "Student record already exists for student@internportal.local\n";
    }

    $conn->commit();
    echo "\nDone! All users fixed.\n";

} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
