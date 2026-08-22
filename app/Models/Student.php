<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory,softDeletes;

    /**
    * The attributes that are mass assignable.
    * @var array<int, string>
    */
    protected $fillable = [
        'name',
        'user_id',
        'gender',
    ];


    public function user (){

        return $this->belongsTo(User::class,'user_id','id')->withTrashed();

    }

    public function trips (){

        return $this->belongsToMany(Trip::class)->withPivot('status')->withPivot('time_arrive');
    }

    /**
     * The student's operational assignments. A Moved_to pivot is retained as
     * transfer history and must not be presented as the student's current trip.
     */
    public function currentTrips (){

        return $this->trips()
            ->wherePivotNull('deleted_at')
            ->wherePivotIn('status', ['attendee', 'absent', 'Transferred_from']);
    }

    public function transports (){

        return $this->hasMany(Transport::class);
    }

    public function checkouts (){

        return $this->hasMany(Checkout::class);
    }
}
