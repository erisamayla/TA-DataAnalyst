<?php

namespace App\Models;

use CodeIgniter\Model;

class FeedbackWp extends Model
{
    protected $table = 'feedback_wp';
    protected $primaryKey = 'id';
    protected $allowedFields = ['feedback', 'sentiment', 'created_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}