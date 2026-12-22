<?php
namespace App\Core\Traits;
use Illuminate\Database\Eloquent\Builder;
trait HasPaginatedSearch
{
    public function hasPaginatedWithSearch(
        int $perPage,
        array $filters = [],
        array $searchableFields = [],
        string $dtoClass,
        bool $useFromCollection = true,
        string $sortDir = 'desc',
        string $sortBy = 'id',
        ?Builder $baseQuery = null,   // ✨ new param
        ?string $filterField = null,  // ✨ add this
        mixed $filterId = null        // ✨ add this
    ) {
        // Extract search term if exists in filters, else null
        $search = $filters['search'] ?? null;

        // Call repository method that applies filters, search, sorting, pagination
        $paginator = $this->repository->paginateWithSearchFilters(
            perPage: $perPage,
            filters: $filters,
            filterField: $filterField,   // ✨ pass here
            filterId: $filterId,         // ✨ pass here
            sortDir: $sortDir,
            sortBy: $sortBy,
            searchableFields: $searchableFields,
            baseQuery: $baseQuery        // ✨ pass baseQuery too
        );

        // Map DTOs if required
        if ($useFromCollection && method_exists($dtoClass, 'fromCollection')) {
            $dtos = $dtoClass::fromCollection($paginator->getCollection());
            $records = $dtoClass::mapForTable($dtos);
        } else {
            $records = $dtoClass::mapForTable($paginator->getCollection());
        }

        $paginator->setCollection($records);

        // Append filters to pagination links ✨
        return $paginator->appends($filters);
    }


}
