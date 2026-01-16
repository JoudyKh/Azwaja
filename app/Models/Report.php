<?php

namespace App\Models;

use App\Http\Resources\UserRecourse;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use HasFactory ,SoftDeletes;

    protected $fillable = [
        'reported_by',
        'accused_id',
        'accused_message_id',
        'reason',
    ];

    public function accusedMessage()
    {
        return $this->belongsTo(Message::class)->withTrashed();
    }

    public function accused()
    {
        return $this->belongsTo(User::class, 'accused_id')->withTrashed()
            ;
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by')->withTrashed()
            ;
    }




}
