<?php
function noteCard($note, $viewMode, $allLabels)
{
    $timeAgo = formatTimeAgo($note['created_at']);
    $showLabels = $_GET['show_labels'] ?? '' === $note['id'];
?>
    <div class="<?= $viewMode === 'list' ? 'flex' : '' ?> bg-gray-800 rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl transform hover:-translate-y-1" data-note-id="<?= $note['id'] ?>" id="note-<?= $note['id'] ?>">
        <div class="w-2 <?= $note['color'] ?>"></div>
        <div class="<?= $viewMode === 'list' ? 'flex-1' : '' ?> p-5 note-content">
            <?php if (!empty($note['title'])): ?>
                <h3 class="font-semibold text-white mb-2 line-clamp-2"><?= htmlspecialchars($note['title']) ?></h3>
            <?php endif; ?>
            <p class="text-gray-300 text-sm leading-relaxed line-clamp-3"><?= nl2br(htmlspecialchars($note['content'])) ?></p>

            <div class="mt-4 flex items-center justify-between">
                <span class="text-xs text-gray-500"><?= $timeAgo ?></span>
                <div class="flex items-center space-x-2">
                    <a href="index.php?toggle_pin=<?= $note['id'] ?>"
                        class="p-1 rounded hover:bg-gray-700 transition-colors <?= $note['is_pinned'] ? 'text-yellow-400' : 'text-gray-500' ?>">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z" />
                        </svg>
                    </a>
                    <a href="index.php?show_labels=<?= $note['id'] ?>"
                        class="p-1 rounded hover:bg-gray-700 transition-colors text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </a>
                    <a href="index.php?delete_note=<?= $note['id'] ?>"
                        class="p-1 rounded hover:bg-gray-700 transition-colors text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </a>
                </div>
            </div>

            <?php if ($showLabels): ?>
                <div class="mt-3 pt-3 border-t border-gray-700">
                    <div class="flex flex-wrap gap-1">
                        <?php foreach ($allLabels as $label): ?>
                            <a href="index.php?toggle_label=<?= $note['id'] ?>&label=<?= urlencode($label) ?>"
                                class="px-2 py-1 rounded-full text-xs transition-all <?= in_array($label, $note['labels']) ? 'bg-emerald-600 text-white' : 'bg-gray-700 text-gray-400 hover:bg-gray-600' ?>">
                                <?= htmlspecialchars($label) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($note['labels'])): ?>
                <div class="mt-3 pt-3 border-t border-gray-700">
                    <div class="flex flex-wrap gap-1">
                        <?php foreach ($note['labels'] as $label): ?>
                            <span class="px-2 py-1 bg-emerald-900 text-emerald-200 text-xs rounded-full">
                                <?= htmlspecialchars($label) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="<?= $viewMode === 'list' ? 'flex-1' : '' ?> p-5 note-edit-form hidden">
            <form class="note-form" data-note-id="<?= $note['id'] ?>">
                <input type="text" name="title" value="<?= htmlspecialchars($note['title']) ?>" class="w-full px-4 py-2 bg-transparent border-none text-white font-semibold mb-2 focus:outline-none" placeholder="Title">
                <textarea name="content" class="w-full px-4 py-2 bg-transparent border-none text-gray-300 text-sm focus:outline-none resize-none" placeholder="Take a note..."><?= htmlspecialchars($note['content']) ?></textarea>
                <div class="flex justify-between items-center mt-3">
                    <div class="flex space-x-2">
                        <?php foreach (
                            [
                                'bg-emerald-600',
                                'bg-green-700',
                                'bg-teal-600',
                                'bg-cyan-600',
                                'bg-blue-700',
                                'bg-purple-600'
                            ] as $color
                        ): ?>
                            <button type="button" class="color-picker w-6 h-6 rounded-full <?= $color ?> <?= $color === $note['color'] ? 'ring-2 ring-white' : '' ?>" data-color="<?= $color ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" name="color" value="<?= $note['color'] ?>">
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const noteCard = document.querySelector('#note-<?= $note['id'] ?>');
            if (!noteCard) return;
            // Toggle between view and edit modes
            noteCard.querySelector('.note-content').addEventListener('click', function(e) {
                if (e.target.closest('a')) return;
                noteCard.querySelector('.note-content').classList.add('hidden');
                noteCard.querySelector('.note-edit-form').classList.remove('hidden');
                noteCard.querySelector('textarea').focus();
            });
            // Handle click outside to save
            document.addEventListener('mousedown', function(e) {
                if (!noteCard.contains(e.target)) {
                    const editForm = noteCard.querySelector('.note-edit-form');
                    if (!editForm.classList.contains('hidden')) {
                        saveNoteChanges(<?= $note['id'] ?>);
                    }
                }
            });
            // Color picker
            noteCard.querySelectorAll('.color-picker').forEach(button => {
                button.addEventListener('click', function() {
                    noteCard.querySelector('.w-2').className = 'w-2 ' + this.dataset.color;
                    noteCard.querySelector('input[name="color"]').value = this.dataset.color;
                    noteCard.querySelectorAll('.color-picker').forEach(btn => {
                        btn.classList.remove('ring-2', 'ring-white');
                    });
                    this.classList.add('ring-2', 'ring-white');
                });
            });
            // Save on Enter key (except Shift+Enter for new lines)
            noteCard.querySelector('textarea').addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    saveNoteChanges(<?= $note['id'] ?>);
                }
            });
        });

        function saveNoteChanges(noteId) {
            const form = document.querySelector(`#note-${noteId} .note-form`);
            const formData = new FormData(form);
            formData.append('note_id', noteId);
            fetch('update_note.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    const contentType = response.headers.get('content-type');
                    if (contentType && contentType.indexOf('application/json') !== -1) {
                        return response.json();
                    } else {
                        return response.text().then(text => {
                            throw new Error('Invalid JSON: ' + text);
                        });
                    }
                })
                .then(data => {
                    if (data.success) {
                        const noteCard = document.querySelector(`#note-${noteId}`);
                        noteCard.querySelector('.note-edit-form').classList.add('hidden');
                        noteCard.querySelector('.note-content').classList.remove('hidden');
                        noteCard.querySelector('.note-content h3').textContent = formData.get('title');
                        noteCard.querySelector('.note-content p').textContent = formData.get('content');
                        noteCard.querySelector('.w-2').className = 'w-2 ' + formData.get('color');
                    } else {
                        alert('Failed to update note: ' + (data.error || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error updating note:', error);
                    alert('Error updating note: ' + error.message);
                });
        }
    </script>
<?php
}
