<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationTask extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'application_tasks';

    /**
     * The primary key for the model.
     * Since you are using application_id as the unique identifier for this table,
     * we set it as the primary key.
     *
     * @var string
     */
    protected $primaryKey = 'application_id';

    /**
     * Indicates if the model's ID is auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the primary key.
     *
     * @var string
     */
    protected $keyType = 'string';


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'application_id',
        'first_application_status_id',
        'is_first_status_completed',
        'second_application_status_id',
        'is_second_status_completed',
        'is_completed', // Note: It's better to let the model manage this automatically.
    ];

    /**
     * The attributes that should be cast.
     * This ensures you always get true/false values, not 1/0.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_first_status_completed' => 'boolean',
        'is_second_status_completed' => 'boolean',
        'is_completed' => 'boolean',
    ];

    /**
     * The "booted" method of the model.
     *
     * This is a powerful feature. Before any save operation (create or update),
     * this logic will automatically check the two sub-statuses and set the
     * main 'is_completed' flag accordingly. This keeps your business logic
     * in the model and your controllers clean.
     */
    protected static function booted(): void
    {
        static::saving(function (self $task) {
            if ($task->is_first_status_completed && $task->is_second_status_completed) {
                $task->is_completed = true;
            } else {
                $task->is_completed = false;
            }
        });
    }


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    |
    | Define the relationships to other models.
    | I'm assuming you have 'Application' and 'ApplicationStatus' models.
    |
    */

    /**
     * Get the main application that this task belongs to.
     */
    public function application(): BelongsTo
    {
        // Assumes your Application model's primary key is 'id'
        return $this->belongsTo(Application::class, 'application_id');
    }

    /**
     * Get the status model for the first task.
     */
    public function firstStatus(): BelongsTo
    {
        // The second argument 'first_application_status_id' is the foreign key column.
        return $this->belongsTo(ApplicationStatus::class, 'first_application_status_id');
    }

    /**
     * Get the status model for the second task.
     */
    public function secondStatus(): BelongsTo
    {
        return $this->belongsTo(ApplicationStatus::class, 'second_application_status_id');
    }
}