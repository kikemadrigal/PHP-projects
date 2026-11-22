<?php
namespace Tipolisto\Lab\utils;

class Logger {
    
    public static function log($message){
        $logFile = __DIR__ . '/../../logs/app.log';
        $date = date('Y-m-d H:i:s');
        $logMessage = "[$date] $message" . PHP_EOL;
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}