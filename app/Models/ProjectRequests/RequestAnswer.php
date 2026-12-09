<?php

namespace App\Models\ProjectRequests;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestAnswer extends Model
{
    protected $table = 'request_answers';

    protected $fillable = [
        'project_request_id',
        'request_question_id',
        'answer',
        'answer_data',
        'answered_by',
        'answered_at',
    ];

    protected function casts(): array
    {
        return [
            'project_request_id' => 'integer',
            'request_question_id' => 'integer',
            'answered_by' => 'integer',
            'answer_data' => 'array',
            'answered_at' => 'datetime',
        ];
    }

    public function projectRequest(): BelongsTo
    {
        return $this->belongsTo(ProjectRequest::class, 'project_request_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(RequestQuestion::class, 'request_question_id');
    }

    public function answeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'answered_by');
    }
}