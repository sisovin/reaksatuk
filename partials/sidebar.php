<?php
// Sidebar for Reaksatuk App
?>
<aside class="bg-gray-900 border-r border-green-800 min-h-screen w-64 flex flex-col py-8 px-6">
    <div class="flex items-center space-x-3 mb-8">
        <?php
        $avatarUrl = null;
        $username = 'User';
        if (isset($_SESSION['user_id'])) {
            require_once __DIR__ . '/../includes/config.php';
            $stmt = $pdo->prepare("SELECT avatar_url, username, email FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $userRow = $stmt->fetch();
            if ($userRow) {
                $avatarUrl = $userRow['avatar_url'];
                $username = $userRow['username'];
                $email = $userRow['email'];
            }
        }
        ?>
        <?php if (!empty($avatarUrl)): ?>
            <img src="../<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-emerald-500 object-cover">
        <?php else: ?>
            <img src="../assets/images/avatars/default.png" alt="User Avatar" class="w-12 h-12 rounded-full border-2 border-emerald-500">
        <?php endif; ?>
        <div>
            <h3 class="font-medium text-white text-lg"><?= htmlspecialchars($username) ?></h3>
            <?php if (!empty($email)): ?>
                <p class="text-sm text-gray-400"><?= htmlspecialchars($email) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <nav class="flex-1">
        <ul class="space-y-2">
            <li>
                <a href="index.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 text-gray-300">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>កំណត់ត្រា</span>
                </a>
            </li>
            <li>
                <a href="create_note.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 text-gray-300">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>បន្ថែមកំណត់ត្រា</span>
                </a>
            </li>
            <li>
                <a href="profile.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 text-gray-300">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>ព័ត៌មានគណនី</span>
                </a>
            </li>
            <li>
                <a href="labels.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-gray-800 text-gray-300">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>ស្លាក</span>
                </a>
            </li>
        </ul>
    </nav>
    <div class="mt-8">
        <form method="POST" action="logout.php">
            <button type="submit" class="w-full px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors">ចាកចេញ</button>
        </form>
    </div>
</aside>