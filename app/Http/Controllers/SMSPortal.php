<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class SMSPortal extends Controller
{
    //
    public function paitent_sms()
    {
        $customer_info = Patient::find($_GET['p_id']);
        $to = $customer_info->phone;

        $message = $_GET['message'];
        $token = "2bc03f6503201af3b20462355ec8c621";
        $url = "http://api.smscpanel.net/api.php";

        $data = array(
            'to' => "$to",
            'message' => "$message",
            'token' => "$token"
        ); // Add parameters in key value
        $ch = curl_init(); // Initialize cURL
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $smsresult = curl_exec($ch);
    }

    public function doctor_sms()
    {
        $customer_info = Doctor::find($_GET['p_id']);
        $to = $customer_info->phone;

        $message = $_GET['message'];
        $token = "2bc03f6503201af3b20462355ec8c621";
        $url = "http://api.smscpanel.net/api.php";

        $data = array(
            'to' => "$to",
            'message' => "$message",
            'token' => "$token"
        ); // Add parameters in key value
        $ch = curl_init(); // Initialize cURL
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $smsresult = curl_exec($ch);
    }

    public function reminder_sms()
    {
        $to = $_GET['p_id'];

        $message = $_GET['message'];
        $token = "2bc03f6503201af3b20462355ec8c621";
        $url = "http://api.smscpanel.net/api.php";

        $data = array(
            'to' => "$to",
            'message' => "$message",
            'token' => "$token"
        ); // Add parameters in key value
        $ch = curl_init(); // Initialize cURL
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $smsresult = curl_exec($ch);
    }
    public function custom_sms(){
        return view("sms");
    }
}
