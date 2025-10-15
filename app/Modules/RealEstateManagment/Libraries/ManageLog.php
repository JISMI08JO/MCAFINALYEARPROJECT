<?php

namespace App\Libraries;

use CodeIgniter\Debug\Debug;
use CodeIgniter\Model;

class ManageLog
{
    protected $db;

    public function __construct(Model $db)
    {
        $this->db = $db;
    }

    public function dbLog(object $dbObject, array $backtrace)
    {
        $errorLog = [
            'error' => $dbObject->error(),
            'back_trace' => $backtrace[0],
            'log' => json_encode($errorLog),
            'created_date' => date('Y-m-d'),
            'modified_date' => date('Y-m-d'),
            'modified_by' => 'admin', // Update if user information is available
            'ip_address' => \Config\Services::request()->getIPAddress(),
        ];

        if (ENVIRONMENT === 'development') {
            try {
                $this->db->insert('tb_log', $errorLog);
                // echo "An unknown issue occurred, kindly contact the support team";
            } catch (Exception $e) {
                echo "An unexpected error occurred: " . $e->getMessage() . PHP_EOL;
                exit();
            }
        } else {
            Debug::debug($errorLog);
            exit();
        }
    }

    public function emailLog(array $emailDetails, array $errorMessage, array $backtrace)
    {
        $logData = [
            'error_message' => $errorMessage,
            'email_details' => $emailDetails,
            'back_trace' => $backtrace[0],
        ];

        if (ENVIRONMENT === 'production') {
            // Implement logic to insert the log data into a database table
            $this->db->insert('tb_log', $logData);
            echo "An unknown issue occurred, kindly contact the support team";
            Debug::debug($logData);
        } else {
            Debug::debug($logData);
        }

        exit();
    }
}
