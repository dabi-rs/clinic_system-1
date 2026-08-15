<?php
session_start();
require_once 'db.php';

$error_message = "";
$success_message = "";

// HANDLE POST REQUESTS
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. SIGN UP LOGIC
    if (isset($_POST['action']) && $_POST['action'] == 'signup') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $campus_id = intval($_POST['campus_id']);
        
        // Basic backend validation
        if (empty($name) || empty($email) || empty($password)) {
            $error_message = "All registration fields are required.";
        } else {
            // Check if email already registered
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $error_message = "This email address is already registered.";
            } else {
                // Securely hash password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $role = 'Responder'; // Default role for new sign-ups
                
                $insert = $conn->prepare("INSERT INTO users (name, email, password_hash, role, assigned_campus_id) VALUES (?, ?, ?, ?, ?)");
                $insert->bind_param("ssssi", $name, $email, $hashed_password, $role, $campus_id);
                
                if ($insert->execute()) {
                    $success_message = "Account created! You can now log in.";
                } else {
                    $error_message = "Registration failed. Database error.";
                }
                $insert->close();
            }
            $stmt->close();
        }
    }
    
    // 2. LOG IN LOGIC
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (!empty($email) && !empty($password)) {
            $stmt = $conn->prepare("SELECT id, name, password_hash, role, assigned_campus_id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                // Verify BCrypt hash matches raw input
                if (password_verify($password, $user['password_hash'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['campus_id'] = $user['assigned_campus_id'];
                    
                    // Route user to main clinic tracker sheet
                    header("Location: index.php");
                    exit();
                } else {
                    $error_message = "Invalid password credentials.";
                }
            } else {
                $error_message = "No responder profile found matching that email.";
            }
            $stmt->close();
        } else {
            $error_message = "Please fill in all authorization fields.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALERT+ Clinic Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 font-sans min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute w-96 h-96 bg-red-600 rounded-full blur-3xl opacity-20 -top-20 -left-20"></div>
    <div class="absolute w-96 h-96 bg-blue-700 rounded-full blur-3xl opacity-20 -bottom-20 -right-20"></div>

    <div class="w-full max-w-md bg-zinc-900 border border-zinc-800 rounded-2xl shadow-2xl p-8 relative z-10">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-600 text-white font-black text-2xl tracking-tighter border-4 border-blue-600 shadow-md mb-3">
                A+
            </div>
            <h1 class="text-2xl font-black tracking-tight text-white uppercase">ALERT<span class="text-red-500">+</span> CLINIC</h1>
            <p class="text-xs text-zinc-400 mt-1 uppercase tracking-widest font-semibold">ACLC Emergency Response Log</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="mb-4 p-3.5 bg-red-900/30 border border-red-500/50 text-red-400 text-sm rounded-xl text-center font-medium">
                ⚠️ <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
            <div class="mb-4 p-3.5 bg-emerald-900/30 border border-emerald-500/50 text-emerald-400 text-sm rounded-xl text-center font-medium">
                ✅ <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <div id="login-view">
            <form action="login.php" method="POST" class="space-y-5">
                <input type="hidden" name="action" value="login">
                
                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Responder Email</label>
                    <input type="email" name="email" required placeholder="name@aclc.edu" 
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-white placeholder-zinc-600 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Security Password</label>
                    <input type="password" name="password" required placeholder="••••••••" 
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-white placeholder-zinc-600 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition">
                </div>

                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 px-4 rounded-xl transition duration-200 shadow-lg shadow-red-600/20 active:scale-[0.99]">
                    Authorize & Authenticate
                </button>
            </form>
            
            <div class="mt-6 text-center text-sm text-zinc-500">
                New responder on shift? 
                <button onclick="toggleView('signup')" class="text-blue-500 hover:underline ml-1 font-semibold focus:outline-none">Create account</button>
            </div>
        </div>

        <div id="signup-view" class="hidden">
            <form action="login.php" method="POST" class="space-y-4">
                <input type="hidden" name="action" value="signup">
                
                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Full Name</label>
                    <input type="text" name="name" required placeholder="Responder Name" 
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-2.5 text-white placeholder-zinc-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">School Email</label>
                    <input type="email" name="email" required placeholder="responder@aclc.edu" 
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-2.5 text-white placeholder-zinc-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Password</label>
                    <input type="password" name="password" required placeholder="Create Strong Password" 
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-2.5 text-white placeholder-zinc-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-400 uppercase tracking-wider mb-1.5">Assigned Campus Station</label>
                    <select name="campus_id" required 
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-blue-500 transition">
                        <option value="1">Fatima Campus</option>
                        <option value="2">Real Campus</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl transition duration-200 shadow-lg shadow-blue-600/20 active:scale-[0.99]">
                    Register Base Profile
                </button>
            </form>
            
            <div class="mt-6 text-center text-sm text-zinc-500">
                Already registered? 
                <button onclick="toggleView('login')" class="text-red-500 hover:underline ml-1 font-semibold focus:outline-none">Sign in here</button>
            </div>
        </div>

    </div>

    <script>
        function toggleView(target) {
            const loginView = document.getElementById('login-view');
            const signupView = document.getElementById('signup-view');
            
            if (target === 'signup') {
                loginView.classList.add('hidden');
                signupView.classList.remove('hidden');
            } else {
                signupView.classList.add('hidden');
                loginView.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>