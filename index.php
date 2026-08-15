<?php
session_start();
// Generate CSRF token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 1. DATABASE CONFIGURATION
$host    = 'localhost';
$db      = 'aclc_clinic_db';
$user    = 'root';
$pass    = ''; 
$charset = 'utf8mb4';

$success_message = "";
$error_message = "";

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    $error_message = "🔴 System offline: Database connection failed.";
}

// 2. STATE MANAGEMENT
$current_campus = filter_input(INPUT_GET, 'campus', FILTER_SANITIZE_SPECIAL_CHARS) ?: 'Fatima';

// 3. PROCESS SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($pdo)) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Security Breach Detected: Invalid CSRF Token.");
    }

    try {
        $pdo->beginTransaction();

        $patient_name = trim($_POST['patient_name'] ?? '');
        if (empty($patient_name)) throw new Exception("Patient Name is required.");

        // A. Insert Master Log
        $stmt = $pdo->prepare("INSERT INTO pcr_records (campus, patient_name, chief_complaint, treatment_given, disposition, time_call_received, time_at_scene) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['patient_campus'] ?? $current_campus,
            $patient_name,
            trim($_POST['chief_complaint'] ?? ''),
            trim($_POST['treatment_given'] ?? ''),
            $_POST['disposition'] ?? 'Sent to Class',
            $_POST['time_call_received'] ?? '',
            $_POST['time_at_scene'] ?? ''
        ]);
        $pcr_id = $pdo->lastInsertId();

        // B. Insert Vitals (Filtered for non-empty rows)
        if (isset($_POST['vitals_time']) && is_array($_POST['vitals_time'])) {
            $vitals_stmt = $pdo->prepare("INSERT INTO vitals_history (pcr_id, log_number, vitals_time, bp, pr, rr, spo2, temp) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $counter = 1;
            foreach ($_POST['vitals_time'] as $idx => $time) {
                if (!empty($time) || !empty($_POST['vitals_bp'][$idx])) {
                    $vitals_stmt->execute([
                        $pcr_id, $counter++, $time, 
                        $_POST['vitals_bp'][$idx] ?? '',
                        filter_var($_POST['vitals_pr'][$idx], FILTER_VALIDATE_INT) ?: null,
                        filter_var($_POST['vitals_rr'][$idx], FILTER_VALIDATE_INT) ?: null,
                        filter_var($_POST['vitals_spo2'][$idx], FILTER_VALIDATE_INT) ?: null,
                        filter_var($_POST['vitals_temp'][$idx], FILTER_VALIDATE_FLOAT) ?: null
                    ]);
                }
            }
        }

        // C. Insert Team
        if (isset($_POST['responder_name']) && is_array($_POST['responder_name'])) {
            $team_stmt = $pdo->prepare("INSERT INTO deployment_team (pcr_id, responder_name, delegation) VALUES (?, ?, ?)");
            foreach ($_POST['responder_name'] as $idx => $name) {
                if (!empty(trim($name))) {
                    $team_stmt->execute([$pcr_id, trim($name), $_POST['responder_org'][$idx] ?? 'ALERT+']);
                }
            }
        }

        $pdo->commit();
        $success_message = "✅ Patient Case #$pcr_id synchronized successfully.";
        
    } catch (\Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error_message = "Error: " . $e->getMessage();
    }
}

// 4. DATA RETRIEVAL
$total_count = 0; $class_count = 0; $home_count = 0; $hospital_count = 0; $feed_logs = [];
if (isset($pdo)) {
    $stat_stmt = $pdo->prepare("SELECT disposition, COUNT(*) as qty FROM pcr_records WHERE campus = ? GROUP BY disposition");
    $stat_stmt->execute([$current_campus]);
    while ($row = $stat_stmt->fetch()) {
        $total_count += $row['qty'];
        if ($row['disposition'] === 'Sent to Class') $class_count = $row['qty'];
        if ($row['disposition'] === 'Sent Home') $home_count = $row['qty'];
        if ($row['disposition'] === 'Sent to Hospital') $hospital_count = $row['qty'];
    }
    $feed_stmt = $pdo->prepare("SELECT * FROM pcr_records WHERE campus = ? ORDER BY id DESC LIMIT 10");
    $feed_stmt->execute([$current_campus]);
    $feed_logs = $feed_stmt->fetchAll();
}
?>
