<?php

namespace App\Core\Repositories\Implementation;

use App\Core\Repositories\Interface\BaseRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Builder;

class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getAll()
    {
        return $this->model->latest()->get();
    }

    public function createRecord(array $data)
    {
        return $this->model->create($data);
    }

    public function findById($id)
    {
        if (!$id)
            return false;
        return $this->model->findOrFail($id);
    }

    public function updateRecord($id, array $data)
    {
        if (!$id)
            return false;
        $record = $this->findById($id);
        $record->update($data);
        return $record;
    }

    public function deleteRecord($id)
    {
        if (!$id)
            return false;
        return $this->findById($id)->delete();
    }

    public function paginateWithSearchFilters(
        int $perPage,
        array $filters = [],
        ?string $filterField = null,
        mixed $filterId = null,
        ?string $sortDir = 'asc',
        ?string $sortBy = null,
        array $searchableFields = [],
        array $appends = [],
        ?Builder $baseQuery = null
    ) {
        $query = $baseQuery ?? $this->model->newQuery();

        /**
         * -------------------------
         * SINGLE FILTER (safe)
         * -------------------------
         */
        if (!empty($filterField) && $filterId !== null) {
            $this->applyFilter($query, $filterField, $filterId, $baseQuery);
        }

        /**
         * -------------------------
         * MULTIPLE FILTERS
         * -------------------------
         */
        foreach ($filters as $key => $value) {

            if ($value === null || $value === '' || $key === 'search' || $key === 'date_filters') {
                continue;
            }

            $this->applyFilter($query, $key, $value, $baseQuery);
        }

        /**
         * -------------------------
         * DATE FILTERS
         * -------------------------
         */
        if (!empty($filters['date_filters'])) {
            foreach ($filters['date_filters'] as $column => $range) {

                $realColumn = $this->normalizeColumn($column);

                if ($this->canUseColumn($realColumn, $baseQuery)) {

                    if (!empty($range['from'])) {
                        $query->whereDate($column, '>=', $range['from']);
                    }

                    if (!empty($range['to'])) {
                        $query->whereDate($column, '<=', $range['to']);
                    }
                }
            }
        }

        /**
         * -------------------------
         * SEARCH
         * -------------------------
         */
        if (!empty($filters['search']) && !empty($searchableFields)) {

            $search = $filters['search'];

            $query->where(function ($q) use ($search, $searchableFields) {

                foreach ($searchableFields as $field) {

                    if (str_contains($field, '.')) {
                        [$relation, $column] = explode('.', $field, 2);

                        $q->orWhereHas($relation, function ($r) use ($column, $search) {
                            $r->where($column, 'like', "%{$search}%");
                        });

                    } else {
                        $q->orWhere($field, 'like', "%{$search}%");
                    }
                }
            });
        }

        /**
         * -------------------------
         * SORTING
         * -------------------------
         */
        $sortDir = in_array(strtolower($sortDir), ['asc', 'desc']) ? $sortDir : 'asc';

        if (!$sortBy || (!$baseQuery && !$this->canUseColumn($sortBy))) {
            $sortBy = 'id';
        }

        $query->orderBy($sortBy, $sortDir);

        return $query->paginate($perPage)->appends(array_merge([
            'length' => $perPage,
        ], $filters, $appends));
    }


    private function applyFilter($query, $key, $value, $baseQuery = null)
    {
        // 1. Column name extract garne (e.g., 'status')
        $column = $this->normalizeColumn($key);

        if (!$this->canUseColumn($column, $baseQuery)) {
            return;
        }

        // 2. Dynamic Table name chaine vako le model bata table name line (e.g., 'users')
        $tableName = $this->model->getTable();

        // 3. Eloquent query build huda explicit 'users.status' banayera pathaune
        $query->where($tableName . '.' . $column, $value);
    }

    private function normalizeColumn($key)
    {
        // Yadi users.status aako xa vane status matra nikalne
        if (str_contains($key, '.')) {
            return explode('.', $key)[1];
        }

        return $key;
    }

    private function canUseColumn($column, $baseQuery = null)
    {
        // If baseQuery exists, trust it (joins allowed)
        if ($baseQuery) {
            return true;
        }

        return Schema::hasColumn($this->model->getTable(), $column);
    }


    public function updateDisplayOrder(array $data, string $tableName, string $idColumn, string $orderColumn)
    {
        foreach ($data as $item) {
            DB::table($tableName)
                ->where($idColumn, $item[$idColumn])
                ->update([$orderColumn => $item[$orderColumn]]);
        }
        return true;
    }

    public function bulkDestroy(array $ids)
    {
        return $this->model->whereIn('id', $ids)->delete();
    }
    public function getActiveRecords()
    {
        return $this->model->where('status', 1)->get();
    }

    public function updateOrCreate(array $attributes, array $values)
    {
        return $this->model->updateOrCreate($attributes, $values);
    }

    public function firstOrCreate(array $attributes, array $values)
    {
        return $this->model->firstOrCreate($attributes, $values);
    }

    public function updateWhere(array $conditions, array $data)
    {
        return $this->model->where($conditions)->update($data);
    }

    public function updateStatus($table, $id, $status)
    {
        return DB::table($table)->where('id', $id)->update(['status' => $status]);
    }

    public function findBy(array $conditions)
    {
        return $this->model->where($conditions)->first();
    }

    public function getFirstRecord()
    {
        return $this->model->first();
    }

    public function sortByAlphabet(string $nameColumn = 'name', string $orderColumn = 'display_order')
    {
        $records = $this->model
            ->orderBy($nameColumn, 'asc')
            ->get();

        foreach ($records as $index => $record) {
            $record->{$orderColumn} = $index + 1;
            $record->save();
        }

        return true;
    }
}
