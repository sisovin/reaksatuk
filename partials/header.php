<?php
// In the login.php after successful authentication
if (isset($user)) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['avatar_url'] = $user['avatar_url'];
    $_SESSION['email'] = $user['email'];
}
/* 
echo '
<pre>' . print_r($_SESSION, true) . '</pre>'; */
?>

<header class="bg-black border-b border-green-800 px-6 py-4">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-700 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-emerald-400 to-green-500 bg-clip-text text-transparent">
                អាប់រក្សាទុក
            </h1>
        </div>

        <div class="flex-1 max-w-lg mx-8">
            <form method="GET" action="index.php" class="relative">
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                    type="text"
                    name="search"
                    placeholder="ស្វែងរកកំណត់ត្រា..."
                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                    class="w-full pl-10 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent" />
            </form>
        </div>

        <div class="flex items-center space-x-4">
            <a href="index.php?view=<?= ($_GET['view'] ?? 'grid') === 'grid' ? 'list' : 'grid' ?>"
                class="p-2 hover:bg-gray-800 rounded-lg transition-colors">
                <?php if (($_GET['view'] ?? 'grid') === 'grid'): ?>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                <?php else: ?>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                <?php endif; ?>
            </a>
            <a href="create_note.php"
                class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 px-6 py-2 rounded-lg font-medium transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>បន្ថែម</span>
            </a>
            <!-- User Profile Dropdown -->
            <div class="relative group">
                <?php if (isset($_SESSION['user_id']) && isset($_SESSION['username'])): ?>
                    <button class="flex items-center space-x-2 p-2 hover:bg-gray-800 rounded-lg transition-colors group-hover:bg-gray-800 focus:bg-gray-800">
                        <?php
                        // Fetch user avatar from DB if available
                        $avatarUrl = null;
                        $username = $_SESSION['username'];
                        if (!empty($_SESSION['user_id'])) {
                            try {
                                require_once __DIR__ . '/../includes/config.php';
                                $stmt = $pdo->prepare("SELECT avatar_url, username FROM users WHERE id = ?");
                                $stmt->execute([$_SESSION['user_id']]);
                                $userRow = $stmt->fetch();
                                if ($userRow) {
                                    $avatarUrl = $userRow['avatar_url'];
                                    $username = $userRow['username'];
                                }
                            } catch (Exception $e) {
                                // fallback
                            }
                        }
                        ?>
                        <?php if (!empty($avatarUrl)): ?>
                            <img src="../<?= htmlspecialchars($avatarUrl) ?>" alt="Avatar" class="w-8 h-8 rounded-full border-2 border-emerald-500 object-cover">
                        <?php else: ?>
                            <img src="../assets/images/avatars/default.png" alt="User Avatar" class="w-8 h-8 rounded-full border-2 border-emerald-500">
                        <?php endif; ?>
                        <span class="text-gray-300 font-medium">
                            <?= htmlspecialchars($username) ?>
                        </span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-xl z-50 hidden group-hover:block group-focus-within:block">
                        <div class="py-1">
                            <a href="profile.php" class="block px-4 py-2 text-gray-300 hover:bg-gray-700">ប្រវត្តិរូប</a>
                            <form method="POST" action="logout.php" class="border-t border-gray-700">
                                <button type="submit" class="block w-full text-left px-4 py-2 text-gray-300 hover:bg-gray-700">ចាកចេញ</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <button class="flex items-center space-x-1 p-2 hover:bg-gray-800 rounded-lg transition-colors">
                        <span class="text-gray-300">ចូលគណនី</span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-xl z-50 hidden group-hover:block">
                        <div class="py-1">
                            <a href="login.php" class="block px-4 py-2 text-gray-300 hover:bg-gray-700">ចូលគណនី</a>
                            <a href="register.php" class="block px-4 py-2 text-gray-300 hover:bg-gray-700">ចុះឈ្មោះ</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>