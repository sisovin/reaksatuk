<?php
function formatTimeAgo($dateString)
{
    $now = new DateTime();
    $created = new DateTime($dateString);
    $diff = $now->diff($created);

    if ($diff->days === 0) {
        if ($diff->h === 0) {
            return 'ឥឡូវនេះ';
        }
        return $diff->h . ' ម៉ោងមុន';
    }
    return $diff->days . ' ថ្ងៃមុន';
}

function getPinnedNotes($notes)
{
    return array_filter($notes, function ($note) {
        return $note['is_pinned'];
    });
}

function getUnpinnedNotes($notes)
{
    return array_filter($notes, function ($note) {
        return !$note['is_pinned'];
    });
}

function getNote($noteId, $userId)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$noteId, $userId]);
    return $stmt->fetch();
}

// Before performing any operation, verify the note belongs to the user
function verifyNoteOwnership($noteId)
{
    if (!isset($_SESSION['user_id'])) {
        http_response_code(403);
        echo "User not authenticated";
        exit;
    }
    $note = getNote($noteId, $_SESSION['user_id']);
    if (!$note) {
        // Return error or redirect
        http_response_code(404);
        echo "Note not found";
        exit;
    }
    return $note;
}

