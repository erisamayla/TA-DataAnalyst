<?php

namespace App\Controllers;

use App\Models\FeedbackWp;

class Dashboard extends BaseController
{
    protected $feedbackModel;

    public function __construct()
    {
        $this->feedbackModel = new FeedbackWp();
    }

    public function index()
    {
        // Check login session
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/login');
        }

        // Take statistical data
        $data = $this->getDashboardStats();
        
        return view('dashboard', $data);
    }

    private function getDashboardStats()
    {
        // Count the number of feedback percentage
        $sentimentCounts = $this->getSentimentCounts();
        
        // Monthly data timeline
        $timeline = $this->getMonthlyTimeline();
        
        // Latest feedback data (sorted DESC by created_at)
        $feedbacks = $this->feedbackModel
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return [
            'sentiment_counts' => $sentimentCounts,
            'total_feedback' => array_sum($sentimentCounts),
            'timeline' => $timeline,
            'feedbacks' => $feedbacks
        ];
    }

    private function getSentimentCounts()
    {
        $result = $this->feedbackModel
            ->select('sentiment, COUNT(*) as total')
            ->groupBy('sentiment')
            ->findAll();

        // Initialize with 0
        $counts = [
            'Positif' => 0,
            'Netral' => 0, 
            'Negatif' => 0
        ];

        // Fill data from database
        foreach ($result as $row) {
            $counts[$row['sentiment']] = (int) $row['total'];
        }

        return $counts;
    }

    private function getMonthlyTimeline()
    {
        return $this->feedbackModel
            ->select("DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderBy('bulan', 'ASC')
            ->findAll();
    }
}