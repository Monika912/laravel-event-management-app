<?php

namespace App\Http\Traits;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Databse\Query\Builder as QueryBuilder;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait CanLoadRelationships
{
    public function loadRelationships(
        Model|EloquentBuilder|HasMany $for,
        ?array $relations = null
    ){
        $relations = $relations ?? $this->relations ?? [];

        foreach($relations as $relation) {
            $for->when(
                $this->shouldIncludeRelation($relation),
                fn($q) => $for instanceof Model ? $for->load($relations) : $for->with($relations)
            );
        }

        return $for;
    }

        protected function shouldIncludeRelation(string $relation) {
        $include = request()->query('include');

        if(!$include){
            return false;
        }

        $relations = array_map('trim', explode(',' , $include));

        return in_array($relation, $relations);
    }
}

