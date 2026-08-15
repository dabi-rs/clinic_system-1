<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$student_id = intval($_GET['id'] ?? 0);

// Pull demographic baseline data arrays
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Patient History Ledger</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-950 text-slate-100 p-8">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-2xl">
            <h3 class="text-sm font-black text-white uppercase tracking-widest">👤 Complete Clinical Case History Folder</h3>
            <p class="text-xs text-zinc-400 mt-2">Name: <span class="text-white font-bold"><?php echo htmlspecialchars($patient['full_name']); ?></span></p>
            <p class="text-xs text-zinc-400">Organization: <span class="text-red-400 font-bold"><?php echo htmlspecialchars($patient['organization']); ?></span></p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden">
            <div class="p-4 bg-zinc-950 text-xs font-bold uppercase text-zinc-400">Historical Case Timeline Records</div>
            <div class="p-4 space-y-4">
                <?php
                $logs = $conn->query("SELECT * FROM daily_logs WHERE student_id_fk = $student_id ORDER BY created_at DESC");
                while($l = $logs->fetch_assoc()):
                ?>
                <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl text-xs space-y-1">
                    <p class="text-zinc-500 font-mono"><?php echo $l['created_at']; ?></p>
                    <p><span class="text-zinc-400 font-bold">Complaint:</span> <?php echo htmlspecialchars($l['chief_complaint']); ?></p>
                    <p><span class="text-zinc-400 font-bold">Treatment Plan:</span> <?php echo htmlspecialchars($l['treatment']); ?></p>
                    <p><span class="text-zinc-400 font-bold">Disposition Outcome:</span> <?php echo htmlspecialchars($l['disposition']); ?></p>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <a href="index.php" class="inline-block bg-zinc-800 text-white font-bold text-xs py-2 px-4 rounded-xl">Return to Command Station</a>
    </div>
</body>
</html>