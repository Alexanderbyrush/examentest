<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

abstract class BaseCrudController extends Controller
{
    protected $model;
    protected $storeRules = [];
    protected $updateRules = [];
    protected $relations = [];

public function index(Request $request)
{
    $query = $this->model::query();

    if (method_exists($query->getModel(), 'scopeIncluded')) {
        $query->included($request->included)
              ->filter($request->filter)
              ->sort($request->sort);
    }

    if ($request->has('page') || $request->has('per_page')) {
        $perPage = $request->get('per_page', 10);
        $items = $query->paginate($perPage);
    } else {
        $items = $query->with($this->relations)->get();
    }

    return response()->json($items);
}


    public function store(Request $request)
    {
        // 🔹 Genera reglas automáticas si no las definiste manualmente
        $rules = $this->storeRules ?: $this->generateValidationRules();
        $data = $request->validate($rules);

        $item = $this->model::create($data);
        return response()->json($item->load($this->relations), 201);
    }

    public function show(Request $request, $id)
    {
        try {
            $query = $this->model::query();

            if (method_exists($query->getModel(), 'scopeInclude')) {
                $query->include($request->included);
            } else {
                $query->with($this->relations);
            }

            $item = $query->findOrFail($id);

            return response()->json($item);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'No encontrado'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $item = $this->model::findOrFail($id);
        $rules = $this->updateRules ?: $this->generateValidationRules($forUpdate = true);
        $data = $request->validate($rules);

        $item->update($data);
        return response()->json($item->fresh()->load($this->relations));
    }

    public function destroy($id)
    {
        $item = $this->model::findOrFail($id);
        $item->delete();

        return response()->json(null, 204);
    }

    /**
     * 🔧 Genera automáticamente reglas de validación según columnas del modelo.
     */
    protected function generateValidationRules($forUpdate = false)
    {
        $table = (new $this->model)->getTable();
        $columns = Schema::getColumnListing($table);
        $rules = [];

        foreach ($columns as $column) {
            if (in_array($column, ['id', 'created_at', 'updated_at', 'deleted_at'])) {
                continue;
            }

            $type = Schema::getColumnType($table, $column);
            $isNullable = Schema::getConnection()->getDoctrineColumn($table, $column)->getNotnull() === false;

            $rule = $isNullable ? 'nullable|' : 'required|';

            switch ($type) {
                case 'integer':
                case 'bigint':
                case 'smallint':
                    $rule .= 'integer';
                    break;
                case 'boolean':
                    $rule .= 'boolean';
                    break;
                case 'string':
                    $rule .= 'string|max:255';
                    break;
                case 'text':
                    $rule .= 'string';
                    break;
                case 'datetime':
                case 'timestamp':
                    $rule .= 'date';
                    break;
                default:
                    $rule .= 'string';
                    break;
            }

            // Evita "required" en actualizaciones
            if ($forUpdate) {
                $rule = str_replace('required|', 'sometimes|', $rule);
            }

            $rules[$column] = $rule;
        }

        return $rules;
    }
}
