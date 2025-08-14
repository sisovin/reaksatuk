<?php
require_once 'config.php';

// Create a label
function createLabel($userId, $name, $color = null)
{
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO labels (user_id, name, color) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $name, $color]);
    return $pdo->lastInsertId();
}

// Read all labels for a user
function getLabels($userId)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM labels WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Read a single label by id
function getLabel($labelId, $userId)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM labels WHERE id = ? AND user_id = ?");
    $stmt->execute([$labelId, $userId]);
    return $stmt->fetch();
}

// Update a label
function updateLabel($labelId, $userId, $name, $color = null)
{
    global $pdo;
    $stmt = $pdo->prepare("UPDATE labels SET name = ?, color = ? WHERE id = ? AND user_id = ?");
    return $stmt->execute([$name, $color, $labelId, $userId]);
}

// Delete a label
function deleteLabel($labelId, $userId)
{
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM labels WHERE id = ? AND user_id = ?");
    return $stmt->execute([$labelId, $userId]);
}
