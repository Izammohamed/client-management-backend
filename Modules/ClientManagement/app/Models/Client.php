<?php

namespace Modules\ClientManagement\app\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'client_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'employee_count',
        'address',
        'project_budget',
        'service_charge',
        'discount_value',
        'final_project_value',
    ];
}
