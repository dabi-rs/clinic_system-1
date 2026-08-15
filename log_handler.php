<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_month = date('m');
$current_year = date('Y');

$stmt_sem = $conn->query("SELECT COUNT(*) as total FROM daily_logs");
$total_semester_patients = $stmt_sem->fetch_assoc()['total'] ?? 0;

$stmt_month = $conn->query("SELECT COUNT(*) as total FROM daily_logs WHERE MONTH(created_at) = '$current_month' AND YEAR(created_at) = '$current_year'");
$total_month_patients = $stmt_month->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALERT+ Operational Control Node</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen flex">

    <aside class="w-64 bg-zinc-900 border-r border-zinc-800 flex flex-col fixed h-full z-20">
        <div class="p-6 border-b border-zinc-800 flex items-center space-x-3">
            <div class="w-9 h-9 bg-red-600 text-white flex items-center justify-center font-black rounded-lg shadow-lg">A+</div>
            <div>
                <h2 class="text-sm font-black tracking-wider text-white">ALERT+ COMMAND</h2>
                <p class="text-[9px] text-zinc-500 font-bold uppercase">ACLC Health Registry</p>
            </div>
        </div>
        <nav class="flex-grow p-4 space-y-1.5">
            <a href="index.php" class="flex items-center space-x-3 bg-red-950/40 text-red-400 border border-red-900/60 px-4 py-3 rounded-xl text-xs font-bold uppercase tracking-wider transition">
                <span>📊 Command Dashboard</span>
            </a>
            <a href="patients.php" class="flex items-center space-x-3 text-zinc-400 hover:text-white hover:bg-zinc-950 px-4 py-3 rounded-xl text-xs font-bold uppercase tracking-wider border border-transparent hover:border-zinc-800 transition">
                <span>👥 Patient Registries</span>
            </a>
            <a href="analytics.php" class="flex items-center space-x-3 text-zinc-400 hover:text-white hover:bg-zinc-950 px-4 py-3 rounded-xl text-xs font-bold uppercase tracking-wider border border-transparent hover:border-zinc-800 transition">
                <span>📈 Telemetry Insights</span>
            </a>
            <div class="pt-4 border-t border-zinc-800/60 my-2">
                <p class="px-4 text-[9px] font-bold text-zinc-500 uppercase tracking-widest mb-2">System Configurations</p>
                <a href="settings.php" class="flex items-center space-x-3 text-zinc-400 hover:text-white hover:bg-zinc-950 px-4 py-3 rounded-xl text-xs font-bold uppercase tracking-wider border border-transparent hover:border-zinc-800 transition">
                    <span>⚙️ Terminal Settings</span>
                </a>
                <a href="logs.php" class="flex items-center space-x-3 text-zinc-400 hover:text-white hover:bg-zinc-950 px-4 py-3 rounded-xl text-xs font-bold uppercase tracking-wider border border-transparent hover:border-zinc-800 transition">
                    <span>🗄️ Audit Logs</span>
                </a>
            </div>
        </nav>
        <div class="p-4 border-t border-zinc-800 bg-zinc-950/40 text-center">
            <a href="logout.php" class="block w-full bg-zinc-900 hover:bg-red-950/30 text-zinc-400 hover:text-red-400 border border-zinc-800 hover:border-red-900/50 text-[11px] font-bold uppercase py-2.5 rounded-xl transition">Exit Gateway</a>
        </div>
    </aside>

    <div class="flex-grow pl-64 flex flex-col min-h-screen">
        
        <header class="bg-zinc-900/40 backdrop-blur-md border-b border-zinc-800 px-8 py-4 flex justify-between items-center sticky top-0 z-10">
            <h2 class="text-xs font-black tracking-widest uppercase text-zinc-400">Live Telemetry Terminal Dashboard</h2>
            <div class="text-xs bg-zinc-900 border border-zinc-800 px-4 py-1.5 rounded-xl font-bold text-zinc-300">
                Active Node Officer: <span class="text-white"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Responder Node'); ?></span>
            </div>
        </header>

        <main class="p-8 space-y-8 flex-grow max-w-7xl w-full mx-auto">
            
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5 shadow-xl">
                    <p class="text-[10px] font-bold uppercase text-zinc-500 tracking-wider">Total Admitted Cases</p>
                    <p class="text-2xl font-black text-white mt-1"><?php echo $total_semester_patients; ?></p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5 shadow-xl">
                    <p class="text-[10px] font-bold uppercase text-zinc-500 tracking-wider">Admissions This Month</p>
                    <p class="text-2xl font-black text-red-400 mt-1"><?php echo $total_month_patients; ?></p>
                </div>
            </section>

            <section class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 shadow-xl relative">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-600 via-purple-600 to-red-600"></div>
                <div class="mb-6">
                    <h3 class="text-sm font-black text-white uppercase tracking-wider">Admission Triage Data Intake</h3>
                </div>

                <form action="log_handler.php" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-zinc-400 uppercase mb-1.5">Campus Sector</label>
                            <select name="campus_id" class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-xs text-white focus:outline-none focus:border-red-500">
                                <option value="1">Fatima Campus Station</option>
                                <option value="2">Real Campus Station</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-zinc-400 uppercase mb-1.5">Patient's Name</label>
                            <input type="text" name="patient_name_input" required placeholder="Full Patient Name" class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-xs text-white placeholder-zinc-600 focus:outline-none focus:border-red-500" />
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-zinc-400 uppercase mb-1.5">Incident Disposition</label>
                            <select name="disposition" class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-xs text-white focus:outline-none focus:border-red-500">
                                <option value="Sent Home">Sent Home</option>
                                <option value="Sent Hospital">Sent Hospital</option>
                                <option value="Sent Class">Sent Class</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-zinc-400 uppercase mb-1.5">Chief Complaint (CC)</label>
                            <textarea name="chief_complaint" rows="2" required placeholder="Primary description..." class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-xs text-white focus:outline-none focus:border-red-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-zinc-400 uppercase mb-1.5">Medical Treatment Interventions</label>
                            <textarea name="treatment" rows="2" required placeholder="Treatments applied..." class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-xs text-white focus:outline-none focus:border-red-500"></textarea>
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="inline-flex items-center space-x-3 cursor-pointer bg-zinc-950 border border-zinc-800 px-5 py-3.5 rounded-xl hover:border-zinc-700 transition">
                            <input type="checkbox" id="pcr_toggle" name="include_pcr" value="1" onchange="togglePcrLayout(this.checked)" class="w-4 h-4 rounded border-zinc-800 bg-zinc-900 text-red-600 focus:ring-0">
                            <span class="text-xs font-black uppercase text-zinc-300 tracking-wide">📋 Open Complete Detailed Patient Care Report Sheet</span>
                        </label>
                    </div>

                    <div id="pcr_container" class="hidden border-t border-zinc-800 pt-6 space-y-6">
                        
                        <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl grid grid-cols-2 sm:grid-cols-5 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Patient Care Type</label>
                                <select name="patient_type" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                                    <option value="Medical">Medical</option>
                                    <option value="Trauma">Trauma</option>
                                    <option value="Psychiatric">Psychiatric</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">If Other Type:</label>
                                <input type="text" name="patient_type_other" placeholder="Specify..." class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Time Call Received</label>
                                <input type="text" name="time_call_received" placeholder="e.g. 10:14" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Time at Scene</label>
                                <input type="text" name="time_scene_arrival" placeholder="e.g. 10:18" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">PCR File Date</label>
                                <input type="date" name="pcr_date" value="<?php echo date('Y-m-d'); ?>" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                        </div>

                        <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl grid grid-cols-2 sm:grid-cols-6 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Age</label>
                                <input type="number" name="age" placeholder="Age" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Date of Birth</label>
                                <input type="date" name="dob" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Sex</label>
                                <select name="sex" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Contact Number</label>
                                <input type="text" name="contact_number" placeholder="Phone" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Level / Course</label>
                                <input type="text" name="level_course" placeholder="Grade/Course" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Transported To</label>
                                <input type="text" name="transported_to" placeholder="Facility Destination" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                            <div class="col-span-2 sm:col-span-6">
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Home Address Description</label>
                                <input type="text" name="address" placeholder="Complete Patient Address" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl">
                                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-wider mb-2">Level of Consciousness</label>
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <label class="flex items-center space-x-2"><input type="radio" name="loc" value="Alert" class="text-red-600 bg-zinc-900 border-zinc-800"> <span>Alert</span></label>
                                    <label class="flex items-center space-x-2"><input type="radio" name="loc" value="Verbal" class="text-red-600 bg-zinc-900 border-zinc-800"> <span>Verbal</span></label>
                                    <label class="flex items-center space-x-2"><input type="radio" name="loc" value="Pain" class="text-red-600 bg-zinc-900 border-zinc-800"> <span>Pain</span></label>
                                    <label class="flex items-center space-x-2"><input type="radio" name="loc" value="Unresponsive" class="text-red-600 bg-zinc-900 border-zinc-800"> <span>Unresponsive</span></label>
                                </div>
                            </div>

                            <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl">
                                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-wider mb-2">Skin Metrics Settings</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <select name="skin_color" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white">
                                            <option value="Normal">Normal Color</option>
                                            <option value="Pale">Pale</option>
                                            <option value="Flushed">Flushed</option>
                                            <option value="Cyanotic">Cyanotic</option>
                                        </select>
                                    </div>
                                    <div>
                                        <select name="skin_temp" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white">
                                            <option value="Warm">Warm Temp</option>
                                            <option value="Cool">Cool</option>
                                            <option value="Hot">Hot</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl">
                                <label class="block text-[10px] font-black text-zinc-400 uppercase tracking-wider mb-2">GCS & Triage Node Status</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="gcs_total" placeholder="GCS Score Total" class="bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white">
                                    <select name="triage_color" class="bg-zinc-900 border border-zinc-800 rounded p-1 text-xs font-bold text-white">
                                        <option value="Green">🟢 Green</option>
                                        <option value="Yellow">🟡 Yellow</option>
                                        <option value="Red">🔴 Red</option>
                                        <option value="Black">⚫ Black</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl">
                            <p class="text-[10px] font-black text-zinc-400 uppercase mb-2 tracking-wider">Physiological Log History Log Matrix</p>
                            <div class="grid grid-cols-5 gap-2 text-center text-[10px] font-bold text-zinc-500 mb-1">
                                <div>LOG CAPTURED TIME</div><div>PULSE RATE (PR)</div><div>RESP. RATE (RR)</div><div>BLOOD PRESS. (BP)</div><div>SPO2 (%)</div>
                            </div>
                            <div class="grid grid-cols-5 gap-2">
                                <input type="text" name="vitals_time" placeholder="Time" class="bg-zinc-900 border border-zinc-800 rounded p-1.5 text-xs text-white">
                                <input type="text" name="pulse" placeholder="PR" class="bg-zinc-900 border border-zinc-800 rounded p-1.5 text-xs text-white">
                                <input type="text" name="rr" placeholder="RR" class="bg-zinc-900 border border-zinc-800 rounded p-1.5 text-xs text-white">
                                <input type="text" name="bp" placeholder="BP" class="bg-zinc-900 border border-zinc-800 rounded p-1.5 text-xs text-white">
                                <input type="text" name="spo2" placeholder="SpO2%" class="bg-zinc-900 border border-zinc-800 rounded p-1.5 text-xs text-white">
                            </div>
                            <div class="mt-2 text-right">
                                <label class="text-[10px] text-zinc-500 font-mono">Temp Core Baseline Value (°C):</label>
                                <input type="text" name="temp" placeholder="36.5" class="w-24 bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white ml-2 text-center">
                            </div>
                        </div>

                        <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl space-y-4">
                            <h4 class="text-[10px] font-black text-red-500 uppercase tracking-widest border-b border-zinc-800 pb-1">SAMPLE HISTORY METRIC ENGINE</h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Signs & Symptoms</label>
                                    <textarea name="signs_symptoms" rows="2" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none"></textarea>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Allergies Profile</label>
                                    <textarea name="allergies" rows="2" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none"></textarea>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Current Medications</label>
                                    <textarea name="medications" rows="2" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none"></textarea>
                                </div>
                            </div>

                            <div class="border-t border-zinc-800/80 pt-3">
                                <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-2">Past & Present Medical History Checklist</label>
                                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2 text-xs text-zinc-300">
                                    <label class="flex items-center space-x-2"><input type="checkbox" name="history_htn" value="1" class="rounded bg-zinc-900 border-zinc-800 text-red-600"> <span>HTN</span></label>
                                    <label class="flex items-center space-x-2"><input type="checkbox" name="history_dm" value="1" class="rounded bg-zinc-900 border-zinc-800 text-red-600"> <span>DM</span></label>
                                    <label class="flex items-center space-x-2"><input type="checkbox" name="history_cva" value="1" class="rounded bg-zinc-900 border-zinc-800 text-red-600"> <span>CVA</span></label>
                                    <label class="flex items-center space-x-2"><input type="checkbox" name="history_mi" value="1" class="rounded bg-zinc-900 border-zinc-800 text-red-600"> <span>MI</span></label>
                                    <label class="flex items-center space-x-2"><input type="checkbox" name="history_asthma" value="1" class="rounded bg-zinc-900 border-zinc-800 text-red-600"> <span>ASTHMA</span></label>
                                    <div class="flex items-center"><input type="text" name="history_others" placeholder="Others Specified" class="bg-zinc-900 border border-zinc-800 rounded px-1.5 py-0.5 text-[11px] text-white"></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 border-t border-zinc-800/80 pt-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Last Oral Intake (Time/Substance)</label>
                                    <input type="text" name="last_oral_intake" placeholder="e.g. 08:30 Solid Meal" class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-zinc-500 uppercase mb-1">Events Prior to Incident</label>
                                    <input type="text" name="events_prior" placeholder="Contextual activities..." class="w-full bg-zinc-900 border border-zinc-800 rounded-lg p-2 text-xs text-white focus:outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl space-y-3">
                            <h4 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest border-b border-zinc-800 pb-1">CARDIAC ARREST LOG SHEET REGISTRY</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                                <div>
                                    <label class="block text-[9px] font-bold text-zinc-500 uppercase mb-1">Witnessed Arrest</label>
                                    <select name="witnessed_arrest" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-white">
                                        <option value="">-- select --</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-zinc-500 uppercase mb-1">Un-Witnessed Arrest</label>
                                    <select name="unwitnessed_arrest" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-white">
                                        <option value="">-- select --</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-zinc-500 uppercase mb-1">Total Cycles of CPR Delivered</label>
                                    <input type="text" name="cpr_cycles" placeholder="Number of cycles" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-white">
                                </div>
                                <div>
                                    <label class="block text-[9px] font-bold text-zinc-500 uppercase mb-1">Pulse Restored</label>
                                    <select name="pulse_restored" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-white">
                                        <option value="">-- select --</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl">
                            <h4 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest mb-2">On-Scene Deployment Response Team Roster</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div><label class="block text-[9px] text-zinc-500 uppercase">EMR Team Leader</label><input type="text" name="team_leader" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white"></div>
                                <div><label class="block text-[9px] text-zinc-500 uppercase">Responder 2</label><input type="text" name="responder_2" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white"></div>
                                <div><label class="block text-[9px] text-zinc-500 uppercase">Responder 3</label><input type="text" name="responder_3" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white"></div>
                                <div><label class="block text-[9px] text-zinc-500 uppercase">Responder 4</label><input type="text" name="responder_4" class="w-full bg-zinc-900 border border-zinc-800 rounded p-1 text-xs text-white"></div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Special Remarks / Narrative Summary</label>
                            <textarea name="remarks" rows="3" placeholder="Input clinical tracking data notes..." class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-xs text-white focus:outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4 border-t border-zinc-800">
                        <button type="submit" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl shadow-lg transition">Commit Intake Entry</button>
                    </div>
                </form>
            </section>

            <section class="bg-zinc-900 border border-zinc-800 rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-zinc-800 bg-zinc-950/20">
                    <h3 class="text-xs font-black text-white uppercase tracking-widest">Active Activity Ledger Terminal</h3>
                    <p class="text-[10px] text-zinc-500 mt-0.5">Rules: Click rows to instantly pull up the complete full-scale clinical PCR Medical Record Viewer Sheet.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-zinc-950 text-zinc-400 text-[9px] font-bold uppercase border-b border-zinc-800">
                                <th class="px-6 py-3.5">Timestamp</th>
                                <th class="px-6 py-3.5">Campus Sector</th>
                                <th class="px-6 py-3.5">Patient Name</th>
                                <th class="px-6 py-3.5">Chief Complaint</th>
                                <th class="px-6 py-3.5">Disposition</th>
                                <th class="px-6 py-3.5">Triage Color</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800 text-xs">
                            <?php
                            $ledger = $conn->query("SELECT dl.*, dl.custom_patient_name, c.name as campus_name, p.* FROM daily_logs dl
                                                    JOIN campuses c ON dl.campus_id = c.id
                                                    LEFT JOIN pcrs p ON dl.id = p.daily_log_id
                                                    ORDER BY dl.created_at DESC LIMIT 10");
                            if($ledger && $ledger->num_rows > 0):
                                while($row = $ledger->fetch_assoc()):
                                    $pTarget = !empty($row['custom_patient_name']) ? $row['custom_patient_name'] : 'Not Logged';
                                    $pColor = !empty($row['triage_color']) ? $row['triage_color'] : 'Green';
                            ?>
                            <tr class="hover:bg-zinc-950/60 cursor-pointer transition" onclick='launchDetailedPCRDocumentViewer(<?php echo json_encode($row, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                <td class="px-6 py-4 font-mono text-zinc-500 whitespace-nowrap"><?php echo $row['created_at']; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase <?php echo $row['campus_id']==1?'bg-blue-950 text-blue-400 border border-blue-900':'bg-amber-950 text-amber-400 border border-amber-900'; ?>">
                                        <?php echo htmlspecialchars($row['campus_name']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-bold text-white whitespace-nowrap">👤 <?php echo htmlspecialchars($pTarget); ?></td>
                                <td class="px-6 py-4 text-zinc-300"><?php echo htmlspecialchars($row['chief_complaint']); ?></td>
                                <td class="px-6 py-4 text-zinc-400 whitespace-nowrap"><?php echo htmlspecialchars($row['disposition']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-bold <?php echo $pColor == 'Red' ? 'text-red-500' : ($pColor == 'Yellow' ? 'text-yellow-500' : ($pColor == 'Black' ? 'text-zinc-500' : 'text-green-400')); ?>">
                                        ● <?php echo htmlspecialchars($pColor); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="6" class="px-6 py-8 text-center text-zinc-600">No records inside table.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <div id="pcr_modal_viewer" class="fixed inset-0 bg-slate-950/90 backdrop-blur-md z-50 flex items-center justify-center hidden p-4 overflow-y-auto">
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl w-full max-w-4xl shadow-2xl overflow-hidden my-auto border-t-4 border-red-600">
            
            <div class="bg-zinc-950 px-6 py-4 border-b border-zinc-800 flex justify-between items-center">
                <div>
                    <h3 class="text-xs font-black text-white uppercase tracking-widest">📄 Isolated Medical Document Viewer</h3>
                    <p class="text-[9px] text-zinc-500 font-mono tracking-wider uppercase mt-0.5">Official Patient Care Record Matrix</p>
                </div>
                <button onclick="closeDetailedPCRDocumentViewer()" class="text-zinc-400 hover:text-white text-xs font-bold bg-zinc-900 hover:bg-zinc-800 px-3 py-1.5 rounded-lg border border-zinc-800 transition">Close Sheet</button>
            </div>
            
            <div class="p-6 space-y-6 max-h-[85vh] overflow-y-auto text-xs">
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-zinc-950/40 p-4 border border-zinc-800 rounded-xl">
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Patient Target Name</span><div id="m_name" class="font-black text-white text-sm"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Age / Sex / DOB</span><div id="m_demographics" class="text-zinc-300 font-bold"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Level / Course</span><div id="m_course" class="text-zinc-300"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Contact Number</span><div id="m_contact" class="text-zinc-300 font-mono"></div></div>
                    <div class="col-span-2"><span class="text-[9px] font-bold text-zinc-500 block uppercase">Address</span><div id="m_address" class="text-zinc-400"></div></div>
                    <div class="col-span-2"><span class="text-[9px] font-bold text-zinc-500 block uppercase">Transport Destination Facility</span><div id="m_transport" class="text-amber-400 font-bold"></div></div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-zinc-950/20 p-4 border border-zinc-800 rounded-xl">
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Patient Care Type</span><div id="m_ptType" class="text-white font-bold"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Call Received Marker</span><div id="m_cRec" class="font-mono text-zinc-300"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Scene Arrival Marker</span><div id="m_sArr" class="font-mono text-zinc-300"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Triage Assignment</span><div id="m_triage" class="font-black"></div></div>
                </div>

                <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-b border-zinc-800/60 pb-2 text-zinc-400">
                        <div><span class="text-[9px] font-bold text-zinc-500 uppercase block">Level of Consciousness</span><div id="m_loc" class="text-white font-bold"></div></div>
                        <div><span class="text-[9px] font-bold text-zinc-500 uppercase block">Skin Parameters Matrix</span><div id="m_skin" class="text-white"></div></div>
                        <div><span class="text-[9px] font-bold text-zinc-500 uppercase block">GCS Score Total</span><div id="m_gcs" class="text-white font-mono font-bold"></div></div>
                    </div>
                    <h4 class="text-[10px] font-black text-red-400 uppercase tracking-widest pt-1">Logged Physical Vitals Tracking Sheet</h4>
                    <div class="grid grid-cols-5 gap-2 text-center bg-zinc-900/40 p-2 border border-zinc-800 rounded-lg">
                        <div><span class="text-[8px] text-zinc-500 block font-bold">LOG TIME</span><div id="m_vTime" class="text-white font-mono mt-0.5 font-bold"></div></div>
                        <div><span class="text-[8px] text-zinc-500 block font-bold">PULSE RATE (PR)</span><div id="m_pulse" class="text-white font-mono mt-0.5 font-bold"></div></div>
                        <div><span class="text-[8px] text-zinc-500 block font-bold">RESP. RATE (RR)</span><div id="m_rr" class="text-white font-mono mt-0.5 font-bold"></div></div>
                        <div><span class="text-[8px] text-zinc-500 block font-bold">BLOOD PRESSURE</span><div id="m_bp" class="text-white font-mono mt-0.5 font-bold"></div></div>
                        <div><span class="text-[8px] text-zinc-500 block font-bold">SPO2 % / TEMP</span><div id="m_spo2_temp" class="text-white font-mono mt-0.5 font-bold"></div></div>
                    </div>
                </div>

                <div class="bg-zinc-950 p-4 border border-zinc-800 rounded-xl space-y-3">
                    <h4 class="text-[10px] font-black text-zinc-400 uppercase tracking-widest border-b border-zinc-800 pb-1">SAMPLE COMPILATION LOG DETAILS</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="bg-zinc-900/30 p-2 rounded border border-zinc-800"><span class="text-[9px] font-bold text-zinc-500 block uppercase">Signs & Symptoms</span><div id="m_signs" class="text-zinc-200 mt-1"></div></div>
                        <div class="bg-zinc-900/30 p-2 rounded border border-zinc-800"><span class="text-[9px] font-bold text-zinc-500 block uppercase">Allergies Profiles</span><div id="m_allergies" class="text-zinc-200 mt-1"></div></div>
                        <div class="bg-zinc-900/30 p-2 rounded border border-zinc-800"><span class="text-[9px] font-bold text-zinc-500 block uppercase">Current Medications</span><div id="m_medications" class="text-zinc-200 mt-1"></div></div>
                    </div>
                    <div class="bg-zinc-900/20 p-3 rounded border border-zinc-800">
                        <span class="text-[9px] font-bold text-zinc-500 block uppercase mb-1">Past and Present Medical History Checklist Findings</span>
                        <div id="m_history_checklist" class="text-zinc-200 font-bold tracking-wide"></div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="bg-zinc-900/30 p-2 rounded border border-zinc-800"><span class="text-[9px] font-bold text-zinc-500 block uppercase">Last Oral Intake</span><div id="m_oral" class="text-zinc-200"></div></div>
                        <div class="bg-zinc-900/30 p-2 rounded border border-zinc-800"><span class="text-[9px] font-bold text-zinc-500 block uppercase">Events Prior to Incident</span><div id="m_events" class="text-zinc-200"></div></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-zinc-950/40 p-3 border border-zinc-800 rounded-xl">
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Cardiac Arrest Diagnostics</span><div id="m_cardiac_arrest" class="text-zinc-300 font-mono"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">CPR Cycles / Pulse Restoration Status</span><div id="m_cpr_details" class="text-zinc-300 font-mono"></div></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Chief Complaint / Treatments Applied</span><div id="m_narrative" class="text-zinc-300 bg-zinc-950 p-3 border border-zinc-800 rounded-xl whitespace-pre-wrap"></div></div>
                    <div><span class="text-[9px] font-bold text-zinc-500 block uppercase">Special Remarks / Hand-off Observations</span><div id="m_remarks" class="text-amber-400 bg-zinc-950 p-3 border border-zinc-800 rounded-xl whitespace-pre-wrap font-mono"></div></div>
                </div>

                <div class="border-t border-zinc-800 pt-3 text-[10px] text-zinc-500 font-mono">
                    On-Scene Operating Crew Nodes: <span id="m_crew_roster" class="text-zinc-300 font-bold"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePcrLayout(checked) {
            document.getElementById('pcr_container').classList.toggle('hidden', !checked);
        }

        function launchDetailedPCRDocumentViewer(row) {
            document.getElementById('m_name').innerText = row.custom_patient_name || 'Not Logged';
            document.getElementById('m_demographics').innerText = (row.age || 'N/A') + " yrs / " + (row.sex || 'N/A') + " / DOB: " + (row.dob || 'N/A');
            document.getElementById('m_course').innerText = row.level_course || 'N/A';
            document.getElementById('m_contact').innerText = row.contact_number || 'N/A';
            document.getElementById('m_address').innerText = row.address || 'N/A';
            document.getElementById('m_transport').innerText = row.transported_to || 'None Registered';
            
            document.getElementById('m_ptType').innerText = row.patient_type === 'Other' ? 'Other: ' + (row.patient_type_other || '') : (row.patient_type || 'N/A');
            document.getElementById('m_cRec').innerText = row.time_call_received || 'N/A';
            document.getElementById('m_sArr').innerText = row.time_scene_arrival || 'N/A';
            
            const color = row.triage_color || 'Green';
            const triageDiv = document.getElementById('m_triage');
            triageDiv.innerText = "● " + color + " Priority Status";
            triageDiv.className = color === 'Red' ? 'text-red-500 font-black' : (color === 'Yellow' ? 'text-yellow-500 font-black' : (color === 'Black' ? 'text-zinc-500 font-black' : 'text-green-400 font-black'));

            document.getElementById('m_loc').innerText = row.loc || 'N/A';
            document.getElementById('m_skin').innerText = "Color: " + (row.skin_color || 'Normal') + " | Temp: " + (row.skin_temp || 'Warm');
            document.getElementById('m_gcs').innerText = row.gcs_total || 'N/A';
            
            document.getElementById('m_vTime').innerText = row.vitals_time || 'N/A';
            document.getElementById('m_pulse').innerText = row.pulse || 'N/A';
            document.getElementById('m_rr').innerText = row.rr || 'N/A';
            document.getElementById('m_bp').innerText = row.bp || 'N/A';
            document.getElementById('m_spo2_temp').innerText = (row.spo2 || 'N/A') + "% / " + (row.temp || 'N/A') + "°C";

            document.getElementById('m_signs').innerText = row.signs_symptoms || 'None';
            document.getElementById('m_allergies').innerText = row.allergies || 'None Logged';
            document.getElementById('m_medications').innerText = row.medications || 'None Logged';

            // Compile dynamic history checklist values
            let chk = [];
            if(parseInt(row.history_htn)) chk.push("HTN");
            if(parseInt(row.history_dm)) chk.push("DM");
            if(parseInt(row.history_cva)) chk.push("CVA");
            if(parseInt(row.history_mi)) chk.push("MI");
            if(parseInt(row.history_asthma)) chk.push("ASTHMA");
            if(row.history_others && row.history_others.trim() !== "") chk.push("Others: " + row.history_others);
            document.getElementById('m_history_checklist').innerText = chk.length > 0 ? chk.join(', ') : 'No checked clinical conditions reported.';

            document.getElementById('m_oral').innerText = row.last_oral_intake || 'N/A';
            document.getElementById('m_events').innerText = row.events_prior || 'N/A';

            document.getElementById('m_cardiac_arrest').innerText = "Witnessed: " + (row.witnessed_arrest || 'No') + " | Un-Witnessed: " + (row.unwitnessed_arrest || 'No');
            document.getElementById('m_cpr_details').innerText = "Cycles: " + (row.cpr_cycles || '0') + " | Pulse Restored: " + (row.pulse_restored || 'No');

            document.getElementById('m_narrative').innerText = "Complaint: " + row.chief_complaint + "\n\nInterventions Provided:\n" + row.treatment;
            document.getElementById('m_remarks').innerText = row.remarks || 'None Entry Logged';

            document.getElementById('m_crew_roster').innerText = [row.team_leader, row.responder_2, row.responder_3, row.responder_4].filter(Boolean).join(' -> ');

            document.getElementById('pcr_modal_viewer').classList.remove('hidden');
        }

        function closeDetailedPCRDocumentViewer() {
            document.getElementById('pcr_modal_viewer').classList.add('hidden');
        }
    </script>
</body>
</html>