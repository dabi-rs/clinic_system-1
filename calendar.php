<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Aggregate active tracking metrics mapped across raw date strings
$date_map = array();
$res = $conn->query("SELECT DATE(created_at) as log_date, COUNT(*) as total FROM daily_logs GROUP BY DATE(created_at)");
while($r = $res->fetch_assoc()){
    $date_map[$r['log_date']] = $r['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Operations Calendar Matrix</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-950 text-slate-100 flex min-h-screen">
    <div class="w-64 bg-zinc-900 p-6 text-xs font-bold uppercase space-y-4">
        <a href="index.php" class="block p-3 text-zinc-400">📊 Dashboard</a>
        <a href="calendar.php" class="block p-3 bg-red-950 text-red-400 rounded-xl">📅 Operations Calendar</a>
    </div>
    <div class="flex-grow p-8 max-w-4xl mx-auto">
        <h3 class="text-sm font-black uppercase text-white tracking-widest mb-4">📅 Calendar Activity Stream Grid Mapping</h3>
        <div class="grid grid-cols-7 gap-2 text-center text-xs">
            <?php
            // Generate simple structural calendar views for active verification logs
            $days_in_month = date('t');
            for($day=1; $day<=$days_in_month; $day++):
                $current_loop_date = date('Y-m-') . sprintf("%02d", $day);
                $has_logs = isset($date_map[$current_loop_date]);
            ?>
            <div class="p-4 rounded-xl border <?php echo $has_logs ? 'bg-red-950/40 border-red-500 text-white':'bg-zinc-900 border-zinc-800 text-zinc-600'; ?>">
                <p class="font-bold text-base"><?php echo $day; ?></p>
                <?php if($has_logs): ?>
                    <span class="text-[9px] block bg-red-600 text-white px-1 py-0.5 rounded mt-1 font-mono"><?php echo $date_map[$current_loop_date]; ?> PCRs</span>
                <?php endif; ?>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</body>
</html>