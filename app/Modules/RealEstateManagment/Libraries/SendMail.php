<?php

namespace App\Modules\RealEstateManagment\Libraries;

use CodeIgniter\Email\Email;
use Config\Services;

class SendMail
{
    public function sendEmail(array $emailDetails, array $ccList = [])
    {
        $errorMessage = $this->validateValues($emailDetails);

        if (!empty($errorMessage)) {
            log_message('error', 'Email validation failed: ' . json_encode($errorMessage));
            return $errorMessage;
        }

        try {
            $email = Services::email();

            // Set email details
            $this->setEmailDetails($email, $emailDetails, $ccList);

            // Send email
            if (!$email->send()) {
                $debugDetails = $email->printDebugger(['headers']);
                log_message('error', 'Email sending failed: ' . $debugDetails);
                return $debugDetails;
            }

            return true; // Email sent successfully
        } catch (\Exception $e) {
            log_message('error', 'Exception while sending email: ' . $e->getMessage());
            return $e->getMessage();
        }
    }

    private function setEmailDetails(Email $email, array $emailDetails, array $ccList = [])
    {
        // Set email details
        $email->setFrom($emailDetails["from_email"], $emailDetails["from_name"]);
        $email->setTo($emailDetails["to_email"]);
        if (!empty($ccList)) {
            $email->setCC($ccList);
        }
        $email->setSubject($emailDetails["subject"]);
        $email->setMessage($emailDetails["message"]);
    }

    private function validateValues(array $emailDetails)
    {
        $errorMessage = [];

        // Validate from email id
        if (!$this->validateEmail($emailDetails["from_email"])) {
            $errorMessage["from"] = "From email id is missing or invalid";
        }

        // Validate from name
        if (empty($emailDetails["from_name"])) {
            $errorMessage["from_name"] = "From name is missing";
        }

        // Validate to email id
        if (!$this->validateEmail($emailDetails["to_email"])) {
            $errorMessage["to_email"] = "To email id is missing or invalid";
        }

        // Validate subject
        if (empty($emailDetails["subject"])) {
            $errorMessage["subject"] = "Subject is missing";
        }

        // Validate message
        if (empty($emailDetails["message"])) {
            $errorMessage["message"] = "Message is missing";
        }

        return $errorMessage;
    }

    private function validateEmail($email)
    {
        if (empty($email)) {
            return false;
        }
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
