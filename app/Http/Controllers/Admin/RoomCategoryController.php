<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomCategory;
use App\Services\Admin\RoomCategoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RoomCategoryController extends Controller
{
    public function __construct(protected RoomCategoryService $roomCategoryService)
    {
    }

    public function index()
    {
        return view('admin.room-categories.index');
    }

    /**
     * Server-side ajax source for the room categories DataTable.
     */
    public function datatable()
    {
        return $this->roomCategoryService->datatable();
    }

    public function create()
    {
        return view('admin.room-categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $this->roomCategoryService->createCategory($data);

        return redirect()->route('admin.room-categories.index')->with('success', 'Room category created successfully.');
    }

    public function edit(RoomCategory $roomCategory)
    {
        return view('admin.room-categories.edit', ['category' => $roomCategory]);
    }

    public function update(Request $request, RoomCategory $roomCategory)
    {
        $data = $request->validate($this->rules());

        $this->roomCategoryService->updateCategory($roomCategory, $data);

        return redirect()->route('admin.room-categories.index')->with('success', 'Room category updated successfully.');
    }

    public function destroy(RoomCategory $roomCategory)
    {
        try {
            $this->roomCategoryService->deleteCategory($roomCategory);
        } catch (ValidationException $e) {
            return redirect()->route('admin.room-categories.index')->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()->route('admin.room-categories.index')->with('success', 'Room category deleted.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'capacity_adults' => ['required', 'integer', 'min:1', 'max:20'],
            'capacity_children' => ['nullable', 'integer', 'min:0', 'max:20'],
            'size_sqft' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
