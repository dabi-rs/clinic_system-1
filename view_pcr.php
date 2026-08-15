<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$pcr_id = intval($_GET['id'] ?? 0);
$log_id = intval($_GET['log'] ?? 0);

if($pcr_id > 0) {
    $stmt = $conn->prepare("SELECT p.*, dl.chief_complaint, dl.treatment, dl.disposition, s.full_name, s.student_id 
                            FROM pcrs p 
                            JOIN daily_logs dl ON p.daily_log_id = dl.id 
                            JOIN students s ON dl.student_id_fk = s.id 
                            WHERE p.id = ?");
    $stmt->bind_param("i", $pcr_id);
    $stmt->execute();
    $pcr = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>PCR Data Isolation Window</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-950 text-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-2xl space-y-4">
        <h3 class="text-sm font-black text-white uppercase tracking-wider">📄 Isolated Medical Document Viewer</h3>
        <?php if(!empty($pcr)): ?>
            <div class="space-y-2 text-xs">
                <p><span class="text-zinc-500 uppercase font-bold">Patient Target:</span> <?php echo htmlspecialchars($pcr['full_name']); ?> (<?php echo htmlspecialchars($pcr['student_id']); ?>)</p>
                <p><span class="text-zinc-500 uppercase font-bold">Triage Color Status:</span> <span class="font-bold text-red-400"><?php echo $pcr['triage_color']; ?></span></p>
                <p><span class="text-zinc-500 uppercase font-bold">Chief Complaint:</span> <?php echo htmlspecialchars($pcr['chief_complaint']); ?></p>
                <p><span class="text-zinc-500 uppercase font-bold">Attending Deployment Unit:</span> <?php echo htmlspecialchars($pcr['attending_organization']); ?></p>
                <p><span class="text-zinc-500 uppercase font-bold">On-Scene Incident Commander:</span> <?php echo htmlspecialchars($pcr['team_leader']); ?></p>
                <p><span class="text-zinc-500 uppercase font-bold">Special Remarks:</span> <?php echo htmlspecialchars($pcr['remarks'] ?? 'No text provided.'); ?></p>
            </div>
        <?php else: ?>
            <p class="text-xs text-zinc-500">This record was entered via the quick triage log; no extended PCR matrix was created for it.</p>
        <?php endif; ?>
        <a href="index.php" class="inline-block bg-zinc-800 text-white font-bold text-xs py-2 px-4 rounded-xl mt-4">Return to Command Station</a>
    </div>
</body>
</html>