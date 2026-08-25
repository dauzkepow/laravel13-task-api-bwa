<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes; // untuk soft delete

// style lama laravel 12
// class Task extends Model
// {
//     protected $fillable = [
//         'title',
//         'description',
//         'status',
//         'due_date',
//         'priority',
//     ];

//     protected $casts = [
//         'due_date' => 'date',
//         'priority' => 'integer',
//     ];
// }

// cara baru Laravel 13
// kombinasi attributes dan method
#[Fillable(['title', 'description', 'status', 'due_date', 'priority'])]
class Task extends Model
{
    use HasFactory, SoftDeletes; // trait untuk testing dan seeding

    // valid status constants for type safety
    public const STATUS_PENDING = 'pending';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';

    // definisi type casting
    // due_date akan otomatis di-convert ke Carbon instance datetime library Laravel
    // priority selalu integer
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'priority' => 'integer',
        ];
    }

    // Scopes (scopePending, scopeCompleted, dll) reusable query constraints
    // Daripada menulis Task::where('status', 'pending')->get() berulang-ulang,
    // kamu cukup tulis Task::pending()->get()


    // scope for pending tasks
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    // scope for completed tasks
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    // scope for tasks due today
    public function scopeDueToday($query)
    {
        return $query->whereDate('due_date', today());
    }

    // scope for overdue tasks
    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', self::STATUS_COMPLETED)
                    ->whereDate('due_date', '<', today());
    }
}

/*
    - deklarasi di atas class, clean
    - #[Table('table_name')] untuk specify table name
    - #[Fillable([...])] untuk mass assignment
    - #[Guarded([...])] kebalikan dari fillable
    - #[Hidden([...])] untuk hide attributes saat serialization
    - #[Visible([...])] kebalikan dari hidden
*/
