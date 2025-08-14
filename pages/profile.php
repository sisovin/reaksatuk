<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

$userId = $_SESSION['user_id'];
$avatarUploadDir = '../assets/images/avatars/';
if (!is_dir($avatarUploadDir)) {
    mkdir($avatarUploadDir, 0777, true);
}
$error = '';
$success = '';

// Get current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Handle avatar upload
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['avatar']['tmp_name'];
        $fileName = basename($_FILES['avatar']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileExt, $allowedExt)) {
            $newFileName = 'user_' . $userId . '_' . time() . '.' . $fileExt;
            $targetPath = $avatarUploadDir . $newFileName;
            if (move_uploaded_file($fileTmp, $targetPath)) {
                $avatarUrl = 'assets/images/avatars/' . $newFileName;
                $stmt = $pdo->prepare("UPDATE users SET avatar_url = ? WHERE id = ?");
                $stmt->execute([$avatarUrl, $userId]);
                $success = "រូបភាពត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ។";
            } else {
                $error = "មានបញ្ហាក្នុងការផ្ទុករូបភាព។";
            }
        } else {
            $error = "ប្រភេទរូបភាពមិនត្រឹមត្រូវ។";
        }
        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
    } else {
        // Validate inputs
        if (empty($username) || empty($email)) {
            $error = "សូមបំពេញឈ្មោះប្រើប្រាស់ និងអ៊ីមែល។";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "អ៊ីមែលមិនត្រឹមត្រូវ។";
        } else {
            // Check if username or email already exists (excluding current user)
            $stmt = $pdo->prepare("SELECT id FROM users WHERE (email = ? OR username = ?) AND id != ?");
            $stmt->execute([$email, $username, $userId]);

            if ($stmt->fetch()) {
                $error = "អ៊ីមែល ឬឈ្មោះប្រើប្រាស់មានរួចហើយ។";
            } else {
                // Update basic info
                $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
                $stmt->execute([$username, $email, $userId]);

                // Handle password change if provided
                if (!empty($currentPassword) || !empty($newPassword) || !empty($confirmPassword)) {
                    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                        $error = "សូមបំពេញពាក្យសម្ងាត់បច្ចុប្បន្ន និងពាក្យសម្ងាត់ថ្មី។";
                    } elseif ($newPassword !== $confirmPassword) {
                        $error = "ពាក្យសម្ងាត់ថ្មីមិនដូចគ្នា។";
                    } elseif (!password_verify($currentPassword, $user['password_hash'])) {
                        $error = "ពាក្យសម្ងាត់បច្ចុប្បន្នមិនត្រឹមត្រូវ។";
                    } else {
                        $passwordHash = password_hash($newPassword, PASSWORD_ARGON2ID);
                        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                        $stmt->execute([$passwordHash, $userId]);
                        $success = "ពាក្យសម្ងាត់ត្រូវបានផ្លាស់ប្តូរដោយជោគជ័យ។";
                    }
                } else {
                    $success = "ព័ត៌មានគណនីត្រូវបានធ្វើបច្ចុប្បន្នភាព។";
                }

                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>គ្រប់គ្រងគណនី - អាប់រក្សាទុក</title>
    <link href="../assets/css/app.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-gray-900 text-gray-100">
    <?php include '../partials/header.php'; ?>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="flex flex-col md:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full md:w-64">
                <div class="bg-gray-800 rounded-xl p-4">
                    <div class="flex items-center space-x-3 mb-6">
                        <?php if (!empty($user['avatar_url'])): ?>
                            <img src="../<?= htmlspecialchars($user['avatar_url']) ?>" alt="Avatar" class="w-12 h-12 rounded-full border-2 border-emerald-500 object-cover">
                        <?php else: ?>
                            <div class="w-12 h-12 bg-emerald-600 rounded-full flex items-center justify-center text-xl font-bold">
                                <?= strtoupper(substr($user['username'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <div>
                            <h3 class="font-medium"><?= htmlspecialchars($user['username']) ?></h3>
                            <p class="text-sm text-gray-400"><?= htmlspecialchars($user['email']) ?></p>
                        </div>
                    </div>

                    <nav>
                        <ul class="space-y-1">
                            <li>
                                <a href="profile.php" class="flex items-center gap-3 p-2 rounded-lg bg-gray-700 text-white">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>ព័ត៌មានគណនី</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-700 text-gray-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>ការកំណត់</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="bg-gray-800 rounded-xl p-6">
                    <h2 class="text-xl font-semibold mb-6">ព័ត៌មានគណនី</h2>

                    <?php if ($error): ?>
                        <div class="bg-red-600 text-white p-3 rounded-lg mb-4">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="bg-emerald-600 text-white p-3 rounded-lg mb-4">
                            <?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="avatar" class="block text-sm font-medium text-gray-300 mb-2">រូបភាព</label>
                                <input type="file" id="avatar" name="avatar" accept="image/*" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white">
                                <p class="text-xs text-gray-400 mt-1">អនុញ្ញាត JPG, PNG, GIF</p>
                            </div>
                            <div>
                                <label for="username" class="block text-sm font-medium text-gray-300 mb-2">ឈ្មោះប្រើប្រាស់</label>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="<?= htmlspecialchars($user['username']) ?>"
                                    required
                                    class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white placeholder-gray-400">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">អ៊ីមែល</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="<?= htmlspecialchars($user['email']) ?>"
                                    required
                                    class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white placeholder-gray-400">
                            </div>
                        </div>

                        <div class="border-t border-gray-700 pt-6 mb-6">
                            <h3 class="text-lg font-medium mb-4">ផ្លាស់ប្តូរពាក្យសម្ងាត់</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-300 mb-2">ពាក្យសម្ងាត់បច្ចុប្បន្ន</label>
                                    <input
                                        type="password"
                                        id="current_password"
                                        name="current_password"
                                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white placeholder-gray-400">
                                </div>

                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-gray-300 mb-2">ពាក្យសម្ងាត់ថ្មី</label>
                                    <input
                                        type="password"
                                        id="new_password"
                                        name="new_password"
                                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white placeholder-gray-400">
                                </div>

                                <div>
                                    <label for="confirm_password" class="block text-sm font-medium text-gray-300 mb-2">បញ្ជាក់ពាក្យសម្ងាត់</label>
                                    <input
                                        type="password"
                                        id="confirm_password"
                                        name="confirm_password"
                                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white placeholder-gray-400">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 px-6 py-2 rounded-lg font-medium transition-all duration-200">
                                រក្សាទុកការផ្លាស់ប្តូរ
                            </button>
                        </div>
                    </form>
                </div>

                <!-- User Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                    <div class="bg-gray-800 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium">កំណត់ត្រា</h3>
                            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="text-2xl font-bold mt-2">
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE user_id = ? AND is_deleted = 0");
                            $stmt->execute([$userId]);
                            echo $stmt->fetchColumn();
                            ?>
                        </p>
                    </div>

                    <div class="bg-gray-800 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium">កំណត់ត្រាដែលចាក់</h3>
                            <svg class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z" />
                            </svg>
                        </div>
                        <p class="text-2xl font-bold mt-2">
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM notes WHERE user_id = ? AND is_pinned = 1 AND is_deleted = 0");
                            $stmt->execute([$userId]);
                            echo $stmt->fetchColumn();
                            ?>
                        </p>
                    </div>

                    <div class="bg-gray-800 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-medium">ស្លាក</h3>
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <p class="text-2xl font-bold mt-2">
                            <?php
                            $stmt = $pdo->prepare("SELECT COUNT(DISTINCT label_id) FROM note_labels nl JOIN notes n ON nl.note_id = n.id WHERE n.user_id = ? AND n.is_deleted = 0");
                            $stmt->execute([$userId]);
                            echo $stmt->fetchColumn();
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>