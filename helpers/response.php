<?php

function response($statusCode, $status, $message, $data = null)
{
    http_response_code($statusCode);

    $result = [
        "status" => $status,
        "message" => $message
    ];

    if ($data !== null) {
        $result["data"] = $data;
    }

    echo json_encode($result);

    exit;
}

?>