<?php

namespace App\Controllers;
use App\Models\FeedbackWp;
use CodeIgniter\Controller;

class Api extends Controller
{
    protected $feedbackModel;

    public function __construct()
    {
        $this->feedbackModel = new FeedbackWp();
    }

    public function getStats()
    {
        try {
            // Take sentiment statistics
            $sentimentCounts = $this->getSentimentCounts();
            
            // Take monthly timeline
            $timeline = $this->getMonthlyTimeline();
            
            // Take all feedback (Sort by latest DESC)
            $feedbacks = $this->feedbackModel
                ->orderBy('created_at', 'DESC')
                ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'sentiment_counts' => $sentimentCounts,
                'total_feedback' => array_sum($sentimentCounts),
                'timeline' => $timeline,
                'feedbacks' => $feedbacks
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage()
            ]);
        }
    }

    // Special endpoint for stats without filter
    public function stats()
    {
        return $this->getStats();
    }

    public function filter()
    {
        try {
            $sentiment = $this->request->getGet('sentiment');
            $bulan = $this->request->getGet('bulan');

            // Start with query builder
            $builder = $this->feedbackModel->builder();

            // Apply sentiment filter
            if ($sentiment) {
                $builder->where('sentiment', $sentiment);
            }

            // Apply monthly filter
            if ($bulan) {
                $builder->where("DATE_FORMAT(created_at, '%Y-%m')", $bulan);
            }

            // Take data feedback with filter
            $feedbacks = $builder
                ->orderBy('created_at', 'DESC')  // Sort by DESC
                ->get()
                ->getResultArray();

            // Recalculate sentimen statistic by filter
            $filteredCounts = $this->countFilteredSentiments($sentiment, $bulan);

            // Timeline Based on filter sentiment (if any)
            $timeline = $this->getFilteredTimeline($sentiment);

            return $this->response->setJSON([
                'success' => true,
                'sentiment_counts' => $filteredCounts,
                'total_feedback' => array_sum($filteredCounts),
                'timeline' => $timeline,
                'feedbacks' => $feedbacks,
                'applied_filters' => [
                    'sentiment' => $sentiment,
                    'bulan' => $bulan
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memfilter data: ' . $e->getMessage()
            ]);
        }
    }

    // Helper methods
    private function getSentimentCounts()
    {
        $result = $this->feedbackModel
            ->select('sentiment, COUNT(*) as total')
            ->groupBy('sentiment')
            ->findAll();

        $counts = ['Positif' => 0, 'Netral' => 0, 'Negatif' => 0];
        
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

    private function countFilteredSentiments($sentiment = null, $bulan = null)
    {
        $builder = $this->feedbackModel->builder();
        
        if ($sentiment) {
            $builder->where('sentiment', $sentiment);
        }
        if ($bulan) {
            $builder->where("DATE_FORMAT(created_at, '%Y-%m')", $bulan);
        }

        $result = $builder
            ->select('sentiment, COUNT(*) as total')
            ->groupBy('sentiment')
            ->get()
            ->getResultArray();

        $counts = ['Positif' => 0, 'Netral' => 0, 'Negatif' => 0];
        
        foreach ($result as $row) {
            $counts[$row['sentiment']] = (int) $row['total'];
        }

        return $counts;
    }

    private function getFilteredTimeline($sentiment = null)
    {
        $builder = $this->feedbackModel->builder();
        
        if ($sentiment) {
            $builder->where('sentiment', $sentiment);
        }

        return $builder
            ->select("DATE_FORMAT(created_at, '%Y-%m') as bulan, COUNT(*) as total")
            ->groupBy("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderBy('bulan', 'ASC')
            ->get()
            ->getResultArray();
    }
}