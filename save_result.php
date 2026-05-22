<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['card'], $_POST['type'], $_POST['message'])) {
    $card = $_POST['card'];
    $type = $_POST['type']; // approved, declined, error
    $message = $_POST['message'];
    
    $dirs = ['hits', 'declined', 'errors'];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) mkdir($dir, 0777, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $log = "═══════════════════════════════════════════════\n";
    $log .= "💳 CARTÃO: $card\n";
    $log .= "📝 RESPOSTA: $message\n";
    $log .= "⏰ DATA: $timestamp\n";
    $log .= "═══════════════════════════════════════════════\n\n";
    
    if ($type === 'approved') {
        file_put_contents('hits/approved_cards.txt', $log, FILE_APPEND | LOCK_EX);
    } elseif ($type === 'declined') {
        file_put_contents('declined/declined_cards.txt', $log, FILE_APPEND | LOCK_EX);
    } else {
        file_put_contents('errors/error_cards.txt', $log, FILE_APPEND | LOCK_EX);
    }
    
    echo 'ok';
} else {
    http_response_code(400);
    echo 'invalid request';
}
?>