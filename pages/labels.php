<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle create label
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name = trim($_POST['name'] ?? '');
    $color = trim($_POST['color'] ?? 'bg-emerald-600');
    if ($name === '') {
        $error = 'Label name is required.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO labels (user_id, name, color) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $name, $color]);
            $success = 'Label created successfully.';
        } catch (PDOException $e) {
            $error = 'Error creating label.';
        }
    }
}

// Handle update label
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $labelId = intval($_POST['label_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $color = trim($_POST['color'] ?? 'bg-emerald-600');
    if ($labelId && $name !== '') {
        try {
            $stmt = $pdo->prepare("UPDATE labels SET name = ?, color = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$name, $color, $labelId, $userId]);
            $success = 'Label updated successfully.';
        } catch (PDOException $e) {
            $error = 'Error updating label.';
        }
    } else {
        $error = 'Label name is required.';
    }
}

// Handle delete label
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $labelId = intval($_POST['label_id'] ?? 0);
    if ($labelId) {
        try {
            $stmt = $pdo->prepare("DELETE FROM labels WHERE id = ? AND user_id = ?");
            $stmt->execute([$labelId, $userId]);
            $success = 'Label deleted successfully.';
        } catch (PDOException $e) {
            $error = 'Error deleting label.';
        }
    }
}

// Fetch all labels for the user
$labels = [];
try {
    $stmt = $pdo->prepare("SELECT id, name, color FROM labels WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$userId]);
    $labels = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = 'Error fetching labels.';
}

// Color options
$colorOptions = [
    'bg-emerald-600',
    'bg-green-700',
    'bg-teal-600',
    'bg-cyan-600',
    'bg-blue-700',
    'bg-purple-600',
    'bg-sky-600'
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Labels</title>
    <link href="../assets/css/app.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-gray-900 text-gray-100">
    <?php include '../partials/header.php'; ?>
    <div class="max-w-6xl mx-auto px-6 py-8">
        <h2 class="text-xl font-semibold text-white mb-6">Manage Labels</h2>
        <?php if ($error): ?>
            <div class="mb-4 p-3 bg-red-700 text-white rounded-lg"> <?= htmlspecialchars($error) ?> </div>
        <?php elseif ($success): ?>
            <div class="mb-4 p-3 bg-emerald-700 text-white rounded-lg"> <?= htmlspecialchars($success) ?> </div>
        <?php endif; ?>

        <!-- Create Label Form -->
        <form method="POST" class="mb-8 bg-gray-800 p-5 rounded-xl shadow-lg">
            <input type="hidden" name="action" value="create">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <input type="text" name="name" placeholder="Label name" class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 flex-1" required>
                <select name="color" class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none">
                    <?php foreach ($colorOptions as $color): ?>
                        <option value="<?= $color ?>" style="background-color:<?= $color ?>;"> <?= $color ?> </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="color" placeholder="Or enter custom color (e.g. bg-pink-600)" class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none" style="min-width:180px;" />
                <button type="submit" class="bg-gradient-to-r from-emerald-500 to-green-600 px-6 py-2 rounded-lg font-medium">Add Label</button>
            </div>
        </form>

        <!-- Labels List -->
        <div class="bg-gray-800 rounded-xl shadow-lg p-5">
            <h3 class="text-lg font-semibold text-white mb-4">Your Labels</h3>
            <?php if (empty($labels)): ?>
                <p class="text-gray-400">No labels found.</p>
            <?php else: ?>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400">
                            <th class="py-2">Name</th>
                            <th class="py-2">Color</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($labels as $label): ?>
                            <tr>
                                <form method="POST">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="label_id" value="<?= $label['id'] ?>">
                                    <td class="py-2">
                                        <input type="text" name="name" value="<?= htmlspecialchars($label['name']) ?>" class="px-2 py-1 rounded bg-gray-700 text-white border border-gray-600 w-full">
                                    </td>
                                    <td class="py-2">
                                        <select name="color" class="px-2 py-1 rounded bg-gray-700 text-white border border-gray-600">
                                            <?php foreach ($colorOptions as $color): ?>
                                                <option value="<?= $color ?>" <?= $color === $label['color'] ? 'selected' : '' ?>><?= $color ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="text" name="color" value="<?= htmlspecialchars($label['color']) ?>" placeholder="Or enter custom color" class="px-2 py-1 rounded bg-gray-700 text-white border border-gray-600 mt-1" style="min-width:120px;" />
                                    </td>
                                    <td class="py-2">
                                        <button type="submit" class="bg-blue-700 px-3 py-1 rounded text-white">Update</button>
                                </form>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="label_id" value="<?= $label['id'] ?>">
                                    <button type="submit" class="bg-red-700 px-3 py-1 rounded text-white ml-2" onclick="return confirm('Delete this label?')">Delete</button>
                                </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>