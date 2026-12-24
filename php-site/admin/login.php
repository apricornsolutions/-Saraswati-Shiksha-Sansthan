<?php
session_start();
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'admin' && $password === 'Saraswati@2026') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = 'admin';
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid Admin ID or Password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login | Saraswati Shiksha Sansthan</title>
  <link rel="icon" type="image/png" href="../assets/favicon.png" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#081C34] via-[#0B2A4A] to-[#123962] flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-200">
    <div class="bg-slate-50 border-b border-slate-200 p-6 text-center">
      <img src="../assets/logo.png" alt="Saraswati Shiksha Sansthan" class="h-14 w-auto mx-auto mb-3 object-contain" />
      <h1 class="text-2xl font-serif font-bold text-[#0B2A4A]">Admin Panel Login</h1>
      <p class="text-xs text-slate-500 mt-1">Saraswati Shiksha Sansthan Sr. Sec. School</p>
    </div>

    <form method="POST" class="p-8 space-y-5">
      <?php if ($error): ?>
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
          <?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Admin ID</label>
        <input type="text" name="username" required placeholder="Enter Admin ID" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A]" />
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password</label>
        <input type="password" name="password" required placeholder="Enter Password" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#0B2A4A]" />
      </div>

      <button type="submit" class="w-full bg-amber-400 hover:bg-amber-500 text-[#0B2A4A] font-extrabold py-3.5 rounded-xl shadow-md transition">
        Login to Dashboard →
      </button>

      <div class="text-center pt-2">
        <a href="../index.php" class="text-xs font-semibold text-slate-500 hover:text-[#0B2A4A]">← Back to Website</a>
      </div>
    </form>
  </div>
</body>
</html>
