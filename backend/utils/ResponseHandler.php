<?php
/**
 * Response Handler Utility
 * Standardizes API responses
 */

class ResponseHandler
{
    public function success($message, $statusCode = 200, $data = null)
    {
        http_response_code($statusCode);
        return json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    public function error($message, $statusCode = 500, $errors = null)
    {
        http_response_code($statusCode);
        return json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }

    public function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        return json_encode($data);
    }

    public function setHeaders($contentType = 'application/json')
    {
        header('Content-Type: ' . $contentType);
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }
}
