<?php $base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : ''; ?>
<?php $current = basename($_SERVER['PHP_SELF']); ?>

<div class="fixed top-0 left-0 w-64 h-full flex flex-col" style="background:linear-gradient(180deg,#0f172a 0%,#1e3a5f 100%);">
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-blue-500 flex items-center justify-center text-lg">🏥</div>
            <div>
                <h1 class="text-white font-bold text-base leading-tight">MediCare</h1>
                <p class="text-blue-300 text-xs">Hospital System</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <p class="text-xs text-white/30 uppercase tracking-widest px-3 mb-2 mt-1">Main Menu</p>

        <a href="<?= $base ?>index.php" class="nav-link <?= $current=='index.php'?'active':'' ?>">
            <span class="text-lg">📊</span> Dashboard
        </a>
        <a href="<?= $base ?>pages/patients.php" class="nav-link <?= $current=='patients.php'?'active':'' ?>">
            <span class="text-lg">🧑‍⚕️</span> Patients
        </a>
        <a href="<?= $base ?>pages/doctors.php" class="nav-link <?= $current=='doctors.php'?'active':'' ?>">
            <span class="text-lg">👨‍⚕️</span> Doctors
        </a>
        <a href="<?= $base ?>pages/appointments.php" class="nav-link <?= $current=='appointments.php'?'active':'' ?>">
            <span class="text-lg">📅</span> Appointments
        </a>

        <p class="text-xs text-white/30 uppercase tracking-widest px-3 mb-2 mt-4">Finance & Stock</p>

        <a href="<?= $base ?>pages/billing.php" class="nav-link <?= $current=='billing.php'?'active':'' ?>">
            <span class="text-lg">💳</span> Billing
        </a>
        <a href="<?= $base ?>pages/pharmacy.php" class="nav-link <?= $current=='pharmacy.php'?'active':'' ?>">
            <span class="text-lg">💊</span> Pharmacy
        </a>
        <a href="<?= $base ?>pages/laboratory.php" class="nav-link <?= $current=='laboratory.php'?'active':'' ?>">
            <span class="text-lg">🔬</span> Laboratory
        </a>
    </nav>

    <div class="p-4 border-t border-white/10">
        <div class="flex items-center justify-between px-2 mb-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-bold">A</div>
                <div>
                    <p class="text-white text-sm font-medium"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></p>
                    <p class="text-blue-300 text-xs">Administrator</p>
                </div>
            </div>
        </div>
        <a href="<?= $base ?>logout.php" class="flex items-center gap-2 w-full px-3 py-2 rounded-xl text-red-300 hover:bg-red-500/20 hover:text-red-200 text-sm transition">
            <span>🚪</span> Sign Out
        </a>
    </div>
</div>
