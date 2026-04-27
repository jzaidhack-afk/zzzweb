<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    $botToken = "8743304900:AAFF_4NDdjY4jfdgnfB4oPMNZXDpYBBkDws";
    $chatId = "8579282900"; 

    $url = "https://api.telegram.org/bot" . $botToken . "/sendMessage?chat_id=" . $chatId . "&text=" . urlencode($message);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);

    if ($result) {
        echo "تم الإرسال بنجاح!";
    } else {
        echo "حدث خطأ.";
    }
}
?>