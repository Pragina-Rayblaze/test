<?php
include("../mysql_query_functions.php");
$old_order_id = 52287;
$new_order_id = 52763;

$sql = "SELECT * FROM bloxo_note_items WHERE section='subject' AND fs_order_id = $old_order_id";
$result = query_execute_in_local($sql);

if ($result && mysqli_num_rows($result)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $insert = "INSERT INTO bloxo_note_items (
            fs_order_id, section, section_title, note_name, note_title,
            subsection, subsection_title, property_types, property_type_title,
            link, action_required, status, image, trashed_time
        ) VALUES (
            $new_order_id,
            '{$row['section']}', '{$row['section_title']}', '{$row['note_name']}', '{$row['note_title']}',
            '{$row['subsection']}', '{$row['subsection_title']}', '{$row['property_types']}', '{$row['property_type_title']}',
            '{$row['link']}', {$row['action_required']}, {$row['status']}, '{$row['image']}',
            " . ($row['trashed_time'] ? "'{$row['trashed_time']}'" : "NULL") . "
        )";

        query_execute_in_local($insert);
        $insert_id = mysql_insert_id();

        $note_sql = "SELECT * FROM bloxo_notes WHERE note_item_id = {$row['note_item_id']}";
        $notes_result = query_execute_in_local($note_sql);
        while ($note = mysqli_fetch_assoc($notes_result)) {
            $insert_note = "INSERT INTO bloxo_notes (
                note_item_id, note_source, notes, analyst_id, modified_time
            ) VALUES (
                $insert_id, '{$note['note_source']}', '{$note['notes']}', {$note['analyst_id']}, '{$note['modified_time']}'
            )";
            query_execute_in_local($insert_note);
        }

        $comment_sql = "SELECT * FROM bloxo_note_comments WHERE note_item_id = {$row['note_item_id']}";
        $comments_result = query_execute_in_local($comment_sql);
        while ($comment = mysqli_fetch_assoc($comments_result)) {
            $insert_comment = "INSERT INTO bloxo_note_comments (
                note_item_id, comment, analyst_id, analyst_name, status, modified_time, is_modified
            ) VALUES (
                $insert_id, '{$comment['comment']}', {$comment['analyst_id']}, '{$comment['analyst_name']}', {$comment['status']}, '{$comment['modified_time']}', {$comment['is_modified']}
            )";
            query_execute_in_local($insert_comment);
        }

        $attach_sql = "SELECT * FROM bloxo_attachments WHERE note_item_id = {$row['note_item_id']}";
        $attach_result = query_execute_in_local($attach_sql);
        while ($attachment = mysqli_fetch_assoc($attach_result)) {
            $insert_attach = "INSERT INTO bloxo_attachments (
                note_item_id, filename, is_inline
            ) VALUES (
                $insert_id, '{$attachment['filename']}', {$attachment['is_inline']}
            )";
            query_execute_in_local($insert_attach);
        }
    }

    echo " Data copied successfully.";
} else {
    echo " No items found in fs_order_id = $old_order_id.";
}


//DELETE FROM bloxo_attachments WHERE note_item_id IN (SELECT note_item_id FROM bloxo_note_items WHERE fs_order_id = 52763);
//DELETE FROM bloxo_note_comments WHERE note_item_id IN (SELECT note_item_id FROM bloxo_note_items WHERE fs_order_id = 52763);
//DELETE FROM bloxo_notes WHERE note_item_id IN (SELECT note_item_id FROM bloxo_note_items WHERE fs_order_id = 52763);
//DELETE FROM bloxo_note_items WHERE fs_order_id = 52763;