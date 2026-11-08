<?php

// get_unread_message_count() vit dans main.func.php (chargé sur toutes
// les pages, utilisé par le badge du menu latéral) -> pas redéfini ici.

function get_contact_messages()
{
    global $db;
    return $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC;")->fetchAll(PDO::FETCH_OBJ);
}

function get_contact_message($id)
{
    global $db;
    $req = $db->prepare("SELECT * FROM contact_messages WHERE id_message = :id");
    $req->execute(['id' => $id]);
    $msg = $req->fetch(PDO::FETCH_OBJ);
    return $msg ?: null;
}

function mark_message_read($id)
{
    global $db;
    $req = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id_message = :id");
    $req->execute(['id' => $id]);
}

if (isset($_POST['delete_message'])) {
    global $db;
    $req = $db->prepare("DELETE FROM contact_messages WHERE id_message = :id");
    $req->execute(['id' => (int) $_POST['id_message']]);
    flash('success', 'Message supprimé.');
    header('Location: index.php?page=views_messages');
    exit;
}
