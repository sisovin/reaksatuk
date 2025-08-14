<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

function createNote($userId, $title, $content, $color)
{
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notes (user_id, title, content, color) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $title, $content, $color]);
    return $pdo->lastInsertId();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $color = $_POST['color'] ?? 'bg-emerald-600';

    // In a real app, you'd get the user ID from session
    /* $userId = 1; */
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
    $userId = $_SESSION['user_id'];

    $noteId = createNote($userId, $title, $content, $color);

    // Redirect to homepage after creation
    header("Location: index.php");
    exit;
}

$selectedColor = $_GET['color'] ?? 'bg-emerald-600';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Note - Keep Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="../assets/css/app.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-gray-900 text-gray-100">
    <?php include '../partials/header.php'; ?>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="bg-gray-800 rounded-xl shadow-2xl p-6 max-w-2xl mx-auto">
            <h2 class="text-xl font-semibold text-white mb-4">បង្កើតកំណត់ត្រាថ្មី</h2>

            <form method="POST">
                <input
                    type="text"
                    name="title"
                    placeholder="ចំណងជើង (ជាជម្រើស)"
                    class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white placeholder-gray-400 mb-4"
                    autofocus />

                <textarea
                    name="content"
                    placeholder="កំណត់ត្រារបស់អ្នក..."
                    class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-white placeholder-gray-400 resize-none h-32"></textarea>

                <div class="mt-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-gray-300">ជ្រើសរើសពណ៌</span>
                        <div class="flex space-x-2">
                            <?php
                            $defaultColors = [
                                'bg-emerald-600',
                                'bg-green-700',
                                'bg-teal-600',
                                'bg-cyan-600',
                                'bg-blue-700',
                                'bg-purple-600',
                                'bg-sky-600'
                            ];
                            $colorOptions = !empty($colors) ? $colors : $defaultColors;
                            foreach ($colorOptions as $color): ?>
                                <button
                                    type="button"
                                    onclick="document.querySelector('input[name=color]').value = '<?= $color ?>'; document.querySelectorAll('.selected-color').forEach(function(el){el.classList.remove('selected-color')}); this.classList.add('selected-color');"
                                    class="w-8 h-8 rounded-full <?= $color ?> <?= $color === $selectedColor ? 'selected-color ring-4 ring-gray-500' : '' ?> transition-all duration-200"></button>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="color" value="<?= $selectedColor ?>">
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="index.php"
                            class="px-6 py-2 text-gray-400 hover:text-gray-300 hover:bg-gray-700 rounded-lg transition-colors">
                            បោះបង់
                        </a>
                        <button
                            type="submit"
                            class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 px-6 py-2 rounded-lg font-medium transition-all duration-200">
                            បង្កើត
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="../assets/js/app.js"></script>
</body>

</html>