<?php
namespace App\Filters\FbAutoReply;

use App\Filters\FilterBuilder;
use Illuminate\Database\Eloquent\Builder;

class FbAutoReplyFilter extends FilterBuilder
{


    public function __construct()
    {
       
    }

    
    public function active($value = null)
    {
        if ($value) {
            $value = $value == 'active' ? 1 : 0;
            return $this->builder->where('active', $value);
        }
        
        return $this->builder;
    }

    public function search($value = null)
    { 
        if ($value) {
            return $this->builder->when($value, function (Builder $query) use ($value) {
                $query->where(function ($query) use ($value) {
                    $query->where('name', 'LIKE', "%{$value}%");
                });
            });
        }
        
        return $this->builder;
    }

    
}