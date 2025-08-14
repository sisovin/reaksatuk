<?php
require_once 'config.php';

function getNotes($userId, $searchTerm = '', $activeLabels = [])
{
    global $pdo;

    $sql = "SELECT n.* FROM notes n 
            LEFT JOIN note_labels nl ON n.id = nl.note_id
            LEFT JOIN labels l ON nl.label_id = l.id
            WHERE n.user_id = ? AND n.is_deleted = 0";

    $params = [$userId];

    if (!empty($searchTerm)) {
        $sql .= " AND (n.title LIKE ? OR n.content LIKE ?)";
        $params[] = "%$searchTerm%";
        $params[] = "%$searchTerm%";
    }

    if (!empty($activeLabels)) {
        $placeholders = implode(',', array_fill(0, count($activeLabels), '?'));
        $sql .= " AND l.name IN ($placeholders)";
        $params = array_merge($params, $activeLabels);
    }

    $sql .= " GROUP BY n.id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $notes = $stmt->fetchAll();

    foreach ($notes as &$note) {
        $note['labels'] = getNoteLabels($note['id']);
    }

    return $notes;
}

function createNote($userId, $title, $content, $color)
{
    global $pdo;

    $stmt = $pdo->prepare("INSERT INTO notes (user_id, title, content, color) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $title, $content, $color]);
    return $pdo->lastInsertId();
}

/* function togglePinNote($noteId)
{
    global $pdo;

    $stmt = $pdo->prepare("UPDATE notes SET pinned = NOT pinned WHERE id = ?");
    return $stmt->execute([$noteId]);
} */
function togglePinNote($noteId, $userId)
{
    global $pdo;

    $stmt = $pdo->prepare("UPDATE notes SET is_pinned = NOT is_pinned WHERE id = ? AND user_id = ?");
    return $stmt->execute([$noteId, $userId]);
}

/* function deleteNote($noteId)
{
    global $pdo;

    $stmt = $pdo->prepare("UPDATE notes SET is_deleted = 1 WHERE id = ?");
    return $stmt->execute([$noteId]);
} */
function deleteNote($noteId, $userId)
{
    global $pdo;

    $stmt = $pdo->prepare("UPDATE notes SET is_deleted = 1 WHERE id = ? AND user_id = ?");
    return $stmt->execute([$noteId, $userId]);
}

function getNoteLabels($noteId)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT l.name FROM labels l 
                          JOIN note_labels nl ON l.id = nl.label_id
                          WHERE nl.note_id = ?");
    $stmt->execute([$noteId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
}

function addLabelToNote($noteId, $labelName)
{
    global $pdo;

    // Check if label exists
    $stmt = $pdo->prepare("SELECT id FROM labels WHERE name = ?");
    $stmt->execute([$labelName]);
    $labelId = $stmt->fetchColumn();

    if (!$labelId) {
        // Create label if it doesn't exist
        $stmt = $pdo->prepare("INSERT INTO labels (user_id, name) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $labelName]);
        $labelId = $pdo->lastInsertId();
    }

    // Check if note already has this label
    $stmt = $pdo->prepare("SELECT 1 FROM note_labels WHERE note_id = ? AND label_id = ?");
    $stmt->execute([$noteId, $labelId]);

    if ($stmt->fetchColumn()) {
        // Remove label if it exists
        $stmt = $pdo->prepare("DELETE FROM note_labels WHERE note_id = ? AND label_id = ?");
        return $stmt->execute([$noteId, $labelId]);
    } else {
        // Add label
        $stmt = $pdo->prepare("INSERT INTO note_labels (note_id, label_id) VALUES (?, ?)");
        return $stmt->execute([$noteId, $labelId]);
    }
}
