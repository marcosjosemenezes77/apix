<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Todo extends Model
{
    protected $table = 'todo';

    const RECORD_ACTIVED = 0;
    const RECORD_DELETED = 1;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'name',
        'completed',
        'datetime',
        'deleted',
        'created_at',
        'updated_at'        
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
    ];

    /**
     * Get all list
     */
    public static function list()
    {
        return self::select(
            'id', 
            'name', 
            'completed',
            DB::raw('DATE_FORMAT(datetime, "%d-%m-%Y %H:%m") as datetime'),
        )
        ->where([
            'deleted' => self::RECORD_ACTIVED
        ])
        ->get();
    }

    /**
     * Completed task
     */
    public static function completed($task_id, $datetime)
    {   
        $completed = 0;
        if (!empty($datetime)) 
            $completed = 1;
        return self::where('id', $task_id)->update([
            'datetime' => $datetime,
            'completed' => $completed
        ]);
    }

    /**
     * Deleted task
     */
    public static function deleted($task_id)
    {
        return self::where('id', $task_id)->update([
            'deleted' => self::RECORD_DELETED,
        ]);
    }
}
