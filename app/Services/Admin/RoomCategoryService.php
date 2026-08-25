<?php

namespace App\Services\Admin;

use App\Models\RoomCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class RoomCategoryService
{
    /**
     * Server-side ajax payload for the room categories listing DataTable.
     */
    public function datatable()
    {
        $query = RoomCategory::withCount('rooms')->select('room_categories.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('price', fn(RoomCategory $category) => number_format((float) $category->base_price, 2))
            ->addColumn('capacity', fn(RoomCategory $category) => $category->capacity_adults . ' Adult(s), ' . $category->capacity_children . ' Child(ren)')
            ->addColumn('status_badge', function (RoomCategory $category) {
                $class = $category->status === 'active' ? 'badge-success' : 'badge-warning';

                return '<span class="badge ' . $class . '">' . e(ucfirst($category->status)) . '</span>';
            })
            ->addColumn('action', fn(RoomCategory $category) => $this->getActionHtml($category))
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    /**
     * Action-column buttons for a single row (Edit / Delete).
     * A category with rooms attached can't be deleted (FK is restricted at DB level too).
     */
    private function getActionHtml(RoomCategory $category): string
    {
        $edit = route('admin.room-categories.edit', $category);
        $html = '<a href="' . $edit . '" class="btn btn-outline btn-sm">Edit</a> ';

        if ($category->rooms_count === 0) {
            $destroy = route('admin.room-categories.destroy', $category);
            $html .= '<form action="' . $destroy . '" method="POST" style="display:inline" onsubmit="return confirm(\'Delete this room category?\')">'
                . csrf_field() . method_field('DELETE')
                . '<button class="btn btn-danger btn-sm">Delete</button></form>';
        } else {
            $html .= '<span class="badge badge-muted" title="Has rooms attached">locked</span>';
        }

        return $html;
    }

    /**
     * All active categories, for select dropdowns (e.g. the Room create/edit form).
     */
    public function allActive()
    {
        return RoomCategory::active()->orderBy('name')->get();
    }

    public function paginateCategories(int $perPage = 15)
    {
        return RoomCategory::withCount('rooms')->latest()->paginate($perPage);
    }

    public function createCategory(array $data): RoomCategory
    {
        return RoomCategory::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
            'description' => $data['description'] ?? null,
            'base_price' => $data['base_price'],
            'capacity_adults' => $data['capacity_adults'] ?? 2,
            'capacity_children' => $data['capacity_children'] ?? 0,
            'size_sqft' => $data['size_sqft'] ?? null,
            'status' => $data['status'] ?? 'active',
            'created_by' => Auth::id(),
        ]);
    }

    public function updateCategory(RoomCategory $category, array $data): RoomCategory
    {
        $category->fill([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'base_price' => $data['base_price'],
            'capacity_adults' => $data['capacity_adults'] ?? 2,
            'capacity_children' => $data['capacity_children'] ?? 0,
            'size_sqft' => $data['size_sqft'] ?? null,
            'status' => $data['status'] ?? $category->status,
        ]);

        if ($category->isDirty('name')) {
            $category->slug = $this->uniqueSlug($data['name'], $category->id);
        }

        $category->save();

        return $category;
    }

    public function deleteCategory(RoomCategory $category): bool
    {
        if ($category->rooms()->exists()) {
            throw ValidationException::withMessages([
                'name' => 'This category still has rooms attached to it. Move or delete those rooms first.',
            ]);
        }

        return (bool) $category->delete();
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (
            RoomCategory::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . (++$i);
        }

        return $slug;
    }
}
