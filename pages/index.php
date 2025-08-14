<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/notes.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../partials/note_card.php';


// In index.php, update these calls:
if (isset($_GET['toggle_pin'])) {
    togglePinNote($_GET['toggle_pin'], $_SESSION['user_id']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete_note'])) {
    deleteNote($_GET['delete_note'], $_SESSION['user_id']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['toggle_label']) && isset($_GET['label'])) {
    addLabelToNote($_GET['toggle_label'], $_GET['label']);
    header("Location: index.php");
    exit;
}

// Replace this line:
// $userId = 1; // Temporary for demo

// Get current user ID (in a real app, this would come from session)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$userId = $_SESSION['user_id'];

// Get search term and active labels
$searchTerm = $_GET['search'] ?? '';
$activeLabels = $_GET['labels'] ?? [];
if (!is_array($activeLabels)) {
    $activeLabels = [];
}

// Get notes
$notes = getNotes($userId, $searchTerm, $activeLabels);
$pinnedNotes = getPinnedNotes($notes);
$unpinnedNotes = getUnpinnedNotes($notes);

// View mode
$viewMode = $_GET['view'] ?? 'grid';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keep Clone</title>
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->

    <link href="../assets/css/app.css" rel="stylesheet">
</head>

<body class="min-h-screen bg-gray-900 text-gray-100">
    <?php include '../partials/header.php'; ?>
    <div class="flex min-h-screen">
        <?php include '../partials/sidebar.php'; ?>
        <div class="flex flex-col flex-1">
            <main class="flex-1 px-6 py-8">
                <div class="max-w-7xl mx-auto px-6 py-8">
                    <!-- Labels Filter -->
                    <div class="mb-8">
                        <h3 class="text-sm font-medium text-gray-400 mb-3">ស្លាក</h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($allLabels as $label): ?>
                                <a href="index.php?<?=
                                                    in_array($label, $activeLabels)
                                                        ? http_build_query(array_merge($_GET, ['labels' => array_diff($activeLabels, [$label])]))
                                                        : http_build_query(array_merge($_GET, ['labels' => array_merge($activeLabels, [$label])]))
                                                    ?>"
                                    class="px-3 py-1 rounded-full text-sm transition-all duration-200 <?=
                                                                                                        in_array($label, $activeLabels)
                                                                                                            ? 'bg-emerald-600 shadow-md'
                                                                                                            : 'bg-gray-800 text-gray-300 hover:bg-gray-700'
                                                                                                        ?>">
                                    <?= htmlspecialchars($label) ?>
                                </a>
                            <?php endforeach; ?>
                            <?php if (!empty($activeLabels)): ?>
                                <a href="index.php?<?= http_build_query(array_merge($_GET, ['labels' => []])) ?>"
                                    class="px-3 py-1 rounded-full text-sm bg-red-600 text-white hover:bg-red-700 transition-colors">
                                    សម្អាត
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Notes Grid/List -->
                    <div class="space-y-8">
                        <!-- Pinned Notes -->
                        <?php if (!empty($pinnedNotes)): ?>
                            <div>
                                <h2 class="text-xl font-semibold mb-4 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z" />
                                    </svg>
                                    កំណត់ត្រាដែលបានចាក់
                                </h2>
                                <div class="<?= $viewMode === 'grid'
                                                ? 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6'
                                                : 'space-y-4'
                                            ?>">
                                    <?php foreach ($pinnedNotes as $note): ?>
                                        <?php noteCard($note, $viewMode, $allLabels); ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Unpinned Notes -->
                        <?php if (!empty($unpinnedNotes)): ?>
                            <div>
                                <h2 class="text-xl font-semibold mb-4">កំណត់ត្រាទាំងអស់</h2>
                                <div class="<?= $viewMode === 'grid'
                                                ? 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6'
                                                : 'space-y-4'
                                            ?>">
                                    <?php foreach ($unpinnedNotes as $note): ?>
                                        <?php noteCard($note, $viewMode, $allLabels); ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Empty State -->
                        <?php if (empty($notes)): ?>
                            <div class="text-center py-16">
                                <div class="w-24 h-24 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-medium text-gray-400 mb-2">គ្មានកំណត់ត្រាណាមួយទេ</h3>
                                <p class="text-gray-500 mb-6">ចាប់ផ្តើមបន្ថែមកំណត់ត្រាថ្មីដោយចុចប៊ូតុង "+ បន្ថែម"</p>
                                <a href="create_note.php"
                                    class="inline-block bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 px-6 py-3 rounded-lg font-medium transition-all duration-200 transform hover:scale-105">
                                    បង្កើតកំណត់ត្រាថ្មី
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
            <footer class="bg-black border-t border-green-800 mt-12">
                <div class="max-w-7xl mx-auto px-6 py-4">
                    <div class="flex items-center justify-between text-sm text-gray-500">
                        <span>កំណត់ត្រា <?= count($notes) ?> ដែលបានរក្សាទុក</span>
                        <div class="flex items-center space-x-6">
                            <span>មើល: <?= $viewMode === 'grid' ? 'ក្រឡាចត្រង្គ' : 'បញ្ជី' ?></span>
                            <span>ភាសា: ខ្មែរ</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <footer class="bg-black border-t border-green-800">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between text-sm text-gray-500">
                <span>© 2023 Reaksatuk. All rights reserved.</span>
                <div class="flex items-center space-x-6">
                    <a href="#" class="hover:text-green-400">Privacy Policy</a>
                    <a href="#" class="hover:text-green-400">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>