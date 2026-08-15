<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// Simple modification processor routing engine block
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_student') {
    $sid = intval($_POST['student_row_id']);
    $name = trim($_POST['full_name']);
    $st_id = trim($_POST['student_id']);
    $contact = trim($_POST['contact_number']);
    $org = $_POST['organization'];
    $pos = trim($_POST['org_position']);
    $level = trim($_POST['year_grade_level']);
    $course = trim($_POST['course_strand']);

    $stmt = $conn->prepare("UPDATE students SET student_id=?, full_name=?, contact_number=?, year_grade_level=?, course_strand=?, organization=?, org_position=? WHERE id=?");
    $stmt->bind_param("sssssssi", $st_id, $name, $contact, $level, $course, $org, $pos, $sid);
    $stmt->execute();
    $stmt->close();
    header("Location: users.php?update=success");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Identity Profiling Vault</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex">
    
    <aside class="w-64 bg-zinc-900 border-r border-zinc-800 p-6 flex flex-col fixed h-full">
        <h2 class="text-xs font-black tracking-widest text-red-500 uppercase mb-6">Navigation</h2>
        <div class="space-y-2 text-xs font-bold uppercase">
            <a href="index.php" class="block p-3 text-zinc-400 hover:text-white transition">📊 Command Dashboard</a>
            <a href="users.php" class="block p-3 bg-red-950 text-red-400 rounded-xl border border-red-900">👤 Identity Management</a>
        </div>
    </aside>

    <div class="flex-grow pl-64 p-8">
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="border-b border-zinc-800 pb-4">
                <h2 class="text-lg font-black uppercase text-white">Identity Profiling Management Terminal</h2>
                <p class="text-xs text-zinc-500">Configure or alter registered status configurations for active tracking files here.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php
                $res = $conn->query("SELECT * FROM students ORDER BY full_name ASC");
                while($row = $res->fetch_assoc()):
                ?>
                <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-2xl space-y-4">
                    <form action="users.php" method="POST" class="space-y-3">
                        <input type="hidden" name="action" value="update_student">
                        <input type="hidden" name="student_row_id" value="<?php echo $row['id']; ?>">
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div><label class="block text-[9px] font-bold uppercase text-zinc-500">NAME:</label>
                            <input type="text" name="full_name" value="<?php echo htmlspecialchars($row['full_name']); ?>" class="w-full bg-zinc-950 border border-zinc-800 text-xs text-white p-2 rounded"></div>
                            <div><label class="block text-[9px] font-bold uppercase text-zinc-500">STUDENT ID:</label>
                            <input type="text" name="student_id" value="<?php echo htmlspecialchars($row['student_id']); ?>" class="w-full bg-zinc-950 border border-zinc-800 text-xs text-white p-2 rounded"></div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div><label class="block text-[9px] font-bold uppercase text-zinc-500">CONTACT NUMBER:</label>
                            <input type="text" name="contact_number" value="<?php echo htmlspecialchars($row['contact_number']); ?>" class="w-full bg-zinc-950 border border-zinc-800 text-xs text-white p-2 rounded"></div>
                            <div><label class="block text-[9px] font-bold uppercase text-zinc-500">ORGANIZATION:</label>
                            <select name="organization" class="w-full bg-zinc-950 border border-zinc-800 text-xs text-white p-2 rounded">
                                <option value="N/A" <?php echo $row['organization']=='N/A'?'selected':''; ?>>N/A</option>
                                <option value="SHS First Aiders" <?php echo $row['organization']=='SHS First Aiders'?'selected':''; ?>>SHS First Aiders</option>
                                <option value="ALERT+" <?php echo $row['organization']=='ALERT+'?'selected':''; ?>>ALERT+</option>
                                <option value="CCPO" <?php echo $row['organization']=='CCPO'?'selected':''; ?>>CCPO</option>
                            </select></div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div><label class="block text-[9px] font-bold uppercase text-zinc-500">POSITION TO ORG:</label>
                            <input type="text" name="org_position" value="<?php echo htmlspecialchars($row['org_position']); ?>" class="w-full bg-zinc-950 border border-zinc-800 text-xs text-white p-2 rounded"></div>
                            <div><label class="block text-[9px] font-bold uppercase text-zinc-500">YEAR/GRADE & LEVEL:</label>
                            <input type="text" name="year_grade_level" value="<?php echo htmlspecialchars($row['year_grade_level']); ?>" placeholder="Grade 12 / 3rd Year" class="w-full bg-zinc-950 border border-zinc-800 text-xs text-white p-2 rounded"></div>
                        </div>

                        <div>
                            <label class="block text-[9px] font-bold uppercase text-zinc-500">COURSE / STRAND ASSIGNMENT:</label>
                            <input type="text" name="course_strand" value="<?php echo htmlspecialchars($row['course_strand']); ?>" placeholder="STEM / BSIT" class="w-full bg-zinc-950 border border-zinc-800 text-xs text-white p-2 rounded">
                        </div>

                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-2 rounded transition">Save Structural Changes</button>
                    </form>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</body>
</html>