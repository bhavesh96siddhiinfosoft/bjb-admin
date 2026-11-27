<?php

namespace App\Http\Controllers;

use App\Mail\SetEmailData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Redirect;

class SendEmailController extends Controller
{
    public function __construct()
    {
    }


    public function sendMail(Request $request)
    {
        $headerKey = $request->header('app_key');
        if ($headerKey !== env('APP_KEY')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }
    
        $data = $request->all();
        $message = nl2br($data['message']);
    
        Mail::to($data['recipients'])
            ->send(new SetEmailData($data['subject'], $message));
    
        return response()->json([
            'status' => true,
            'message' => 'Email sent successfully'
        ]);
    }

}

?>