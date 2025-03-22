<?php


namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class FilterBuilder
{
   /**
     * @var Builder
     */
    public $builder;
    
    public function apply(Builder $query)
    {
        $this->builder = $query;
        foreach (request()->all() as $key => $value) {
            $methodName = Str::camel($key);
            if (method_exists($this, $methodName)) {
                $this->{$methodName}($value);
            }
        }

        return $this->builder;
    }

    protected function sanitizeData($data)
    {
        // Implement any sanitization logic for input values (e.g., trimming, escaping, etc.)
        return trim($data);
    }

}
