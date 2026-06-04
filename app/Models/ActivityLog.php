<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'model_type',
        'model_id',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function log($action, $description = null, $model = null, $properties = []): self
    {
        $log = new static;
        $log->user_id = auth()->id();
        $log->action = $action;
        $log->description = $description;
        $log->ip_address = request()->ip();
        $log->user_agent = request()->userAgent();

        if ($model) {
            $log->model_type = get_class($model);
            $log->model_id = $model->id;
        }

        if ($properties) {
            $log->properties = $properties;
        }

        $log->save();

        return $log;
    }
}
