<?php
namespace App\Filters\Accounts;

use App\Filters\FilterBuilder;
use Illuminate\Database\Eloquent\Builder;

class AccountFilter extends FilterBuilder
{


    public function __construct()
    {
       
    }

    
    public function status($value = null)
    {
        if ($value) {
            return $this->builder->when($value, function (Builder $query) use ($value) {
                $query->where('status', 'LIKE', "%{$value}%");
            });
        }
        
        return $this->builder;
    }

    public function search($value = null)
    { 
        if ($value) {
            return $this->builder->when($value, function (Builder $query) use ($value) {
                $query->where(function ($query) use ($value) {
                    $query->where('title', 'LIKE', "%{$value}%");
                });
            });
        }
        
        return $this->builder;
    }

    
}