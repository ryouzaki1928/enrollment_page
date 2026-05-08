<?php


$couchdb_url = "http://127.0.0.1:5984";
$db_name = "enrollmentportal"; 

function save_to_couchdb($doc) {
    global $db_name, $couchdb_url;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "$couchdb_url/$db_name");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($doc));

    $response = curl_exec($ch);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);
        return json_encode(["ok" => false, "error" => $error]);
    }

    curl_close($ch);
    return $response;
}
?>
