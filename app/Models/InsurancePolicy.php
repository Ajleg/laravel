<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsurancePolicy extends Model
{
    //
    protected $fillable = [ 'user_id','policy_number','type','coverage_amount','status',];


public function user():BelongsTo
{
return $this->BelongsTo(User::class);
}
}
