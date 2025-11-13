<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

trait ApiScopes
{
    /**
     * 🔹 Incluir relaciones dinámicamente (?included=relation1,relation2)
     */
    public function scopeIncluded(Builder $query, $includes)
    {
        if (!$includes) return $query;

        // Si el modelo tiene relaciones permitidas
        if (property_exists($this, 'allowIncluded')) {
            $relations = array_intersect(
                explode(',', $includes),
                $this->allowIncluded
            );

            return $query->with($relations);
        }

        // Si no existe la propiedad, incluye todas las que vengan
        return $query->with(explode(',', $includes));
    }

    /**
     * 🔹 Ordenar resultados (?sort=campo o ?sort=-campo para descendente)
     */
    public function scopeSort(Builder $query, $sort)
    {
        if (!$sort) return $query;

        $direction = 'asc';
        if (Str::startsWith($sort, '-')) {
            $direction = 'desc';
            $sort = ltrim($sort, '-');
        }

        // Verifica que la columna exista en la tabla antes de ordenar
        if (in_array($sort, $this->getFillable()) || $sort === 'id') {
            return $query->orderBy($sort, $direction);
        }

        return $query;
    }

    /**
     * 🔹 Filtrar resultados (?filter[name]=juan&filter[email]=gmail)
     */
    public function scopeFilter(Builder $query, $filters)
    {
        if (!$filters || !is_array($filters)) return $query;

        foreach ($filters as $field => $value) {
            if (!empty($value) && (in_array($field, $this->getFillable()) || $field === 'id')) {
                $query->where($field, 'LIKE', "%{$value}%");
            }
        }

        return $query;
    }
}
