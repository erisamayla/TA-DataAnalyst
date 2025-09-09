<?php

namespace App\Controllers;

use App\Models\FeedbackWp;
use CodeIgniter\Controller;

class FormWP extends Controller
{
    public function create()
    {
        // Show form feedback
        return view('form');
    }

    public function save()
    {
        $request = service('request');
        $feedback = $request->getPost('feedback');

        if (empty($feedback)) {
            return redirect()->back()->with('error', 'Feedback tidak boleh kosong!');
        }

        // Send data to Flask API
        $client = \Config\Services::curlrequest();
        try {
            $response = $client->post('http://127.0.0.1:5000/predict', [
                'form_params' => [
                    'feedback' => $feedback
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            $sentiment = $result['sentiment'] ?? 'Netral'; // default if fail

        } catch (\Exception $e) {
            // If the Flask down / fail
            $sentiment = 'Netral';
        }

        // Save to DB
        $feedbackModel = new FeedbackWp();
        $feedbackModel->insert([
            'feedback'  => $feedback,
            'sentiment' => $sentiment
        ]);

        return redirect()->back()->with('success', 'Feedback berhasil dikirim!');
    }
}