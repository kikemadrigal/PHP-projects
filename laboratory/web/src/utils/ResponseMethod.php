<?php
namespace Tipolisto\Lab\utils;
/**
 * Clase que permite formatear la repuesta
 */
class ResponseMethod {
    public static function sendResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public static function printJSON($message, $data=array()){
        $response = array(
            'status' => 200,
            'statusText' => self::getHTTPResponseCodes()[200], 
            'message' => $message
        );
        if(isset($data)){
            if(is_array($data) && (gettype($data) === 'array') && count($data) > 0){
                $response['body'] = $data;
            }
            if($data <> null && (gettype($data) === 'object')){
                $response['body'] = $data;
            }
        }
        http_response_code(200);
        print json_encode($response);
    }
    public static function printError($httpCode=500, $message=""){
        http_response_code($httpCode);
        if(isset($messae) && (trim(strlen($message))>0)){
            $errorMessage=$message;
        }else{
            $errorMessage= self::getHTTPResponseCodes()[$httpCode];
        }

        print json_encode(array(
            'status' => $httpCode,
            'statusText' => self::getHTTPResponseCodes()[$httpCode], 
            'message' => $errorMessage
        ));
    }

    public static function getHTTPResponseCodes() {
        return array(
            200 => 'OK',
            201 => 'Created',
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            422 => 'Unprocessable Content',
            405 => 'Method Not Allowed',
            500 => 'Internal Server Error'
        );
    }
}