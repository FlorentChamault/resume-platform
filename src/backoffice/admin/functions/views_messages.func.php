<?php
if (!defined('BO_ENTRY')) { http_response_code(404); exit; }

function get_contact_messages()
{
    return fetch_objects("SELECT * FROM contact_messages ORDER BY created_at DESC, id_message DESC");
}

function mark_message_read($id)
{
    global $db;
    $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id_message = :id")->execute(['id' => $id]);
}
