<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Painting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\PaintingImage;

class PaintingController extends Controller
{
   public function index()
{
    $paintings = Painting::with([
        'category',
        'primaryImage',
        'images'
    ])
        ->latest()
        ->paginate(10);

    return view('admin.paintings.index', compact('paintings'));
}
    public function create()
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.paintings.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'dimensions' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'weight_unit' => 'nullable|string|max:20',
            'material' => 'nullable|string|max:150',
            'technique' => 'nullable|string|max:150',
            'framing' => 'nullable|string|max:150',
            'stock' => 'required|integer|min:0',
            'is_available' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:5120',
            'primary_image' => 'nullable|integer|min:0',
        ]);

        $painting = DB::transaction(function () use ($request, $validated) {
            $painting = Painting::create([
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(6)),
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'dimensions' => $validated['dimensions'] ?? null,
                'weight' => $validated['weight'] ?? null,
                'weight_unit' => $validated['weight_unit'] ?? null,
                'material' => $validated['material'] ?? null,
                'technique' => $validated['technique'] ?? null,
                'framing' => $validated['framing'] ?? null,
                'stock' => $validated['stock'],
                'is_available' => $request->boolean('is_available'),
                'is_featured' => $request->boolean('is_featured'),
                'status' => $validated['status'],
            ]);

            $this->saveImages($request, $painting);

            return $painting;
        });

        return redirect()->route('admin.paintings.index')
            ->with('success', 'Painting created successfully.');
    }

    public function show(Painting $painting)
{
    $painting->load([
        'category',
        'images',
        'primaryImage'
    ]);

    return view('admin.paintings.show', compact('painting'));
}
    public function edit(Painting $painting)
    {
        $painting->load('images');

        $categories = Category::where('is_active', true)->get();

        return view('admin.paintings.edit', compact(
            'painting',
            'categories'
        ));
    }

    public function update(Request $request, Painting $painting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'dimensions' => 'nullable|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'weight_unit' => 'nullable|string|max:20',
            'material' => 'nullable|string|max:150',
            'technique' => 'nullable|string|max:150',
            'framing' => 'nullable|string|max:150',
            'stock' => 'required|integer|min:0',
            'is_available' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|max:5120',
            'primary_image' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $validated, $painting) {
            $painting->update([
                'category_id' => $validated['category_id'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'],
                'discount_price' => $validated['discount_price'] ?? null,
                'dimensions' => $validated['dimensions'] ?? null,
                'weight' => $validated['weight'] ?? null,
                'weight_unit' => $validated['weight_unit'] ?? "kg",
                'material' => $validated['material'] ?? null,
                'technique' => $validated['technique'] ?? null,
                'framing' => $validated['framing'] ?? null,
                'stock' => $validated['stock'],
                'is_available' => $request->boolean('is_available')
                    && $validated['stock'] > 0,
                'is_featured' => $request->boolean('is_featured'),
                'status' => $validated['status'],
            ]);

            $this->saveImages($request, $painting);
        });

        return redirect()->route('admin.paintings.index')
            ->with('success', 'Painting updated successfully.');
    }

    public function destroy(Painting $painting)
    {
        foreach ($painting->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $painting->delete();

        return redirect()->route('admin.paintings.index')
            ->with('success', 'Painting deleted successfully.');
    }


private function saveImages(Request $request, Painting $painting): void
{
    $files = $request->file('images', []);

    if (empty($files)) {
        return;
    }

    $primaryIndex = $request->input('primary_image');

    // Check whether this painting already has a primary image.
    $hasPrimary = $painting->images()
        ->where('is_primary', true)
        ->exists();

    // If the user selected a new primary image, validate its index.
    if ($primaryIndex !== null && !array_key_exists((int) $primaryIndex, $files)) {
        throw \Illuminate\Validation\ValidationException::withMessages([
            'primary_image' => 'Please select a valid primary image.',
        ]);
    }

    // A newly selected primary image replaces the previous primary.
    if ($primaryIndex !== null) {
        $painting->images()->update(['is_primary' => false]);
    }

    $existingCount = $painting->images()->count();

    foreach ($files as $index => $file) {
        $path = $file->store('paintings', 'public');

        $isPrimary = $primaryIndex !== null
            ? (int) $primaryIndex === (int) $index
            : (!$hasPrimary && $index === array_key_first($files));

        $painting->images()->create([
            'image_path' => $path,
            'alt_text' => $painting->title,
            'is_primary' => $isPrimary,
            'sort_order' => $existingCount + $index,
        ]);
    }
}

    public function setPrimaryImage(Painting $painting, PaintingImage $image)
    {
        abort_unless($image->painting_id === $painting->id, 404);

        DB::transaction(function () use ($painting, $image) {
            $painting->images()->update(['is_primary' => false]);

            $image->update(['is_primary' => true]);
        });

        return back()->with('success', 'Primary image updated.');
    }

    public function destroyImage(Painting $painting, PaintingImage $image)
    {
        abort_unless($image->painting_id === $painting->id, 404);

        $wasPrimary = $image->is_primary;

        Storage::disk('public')->delete($image->image_path);

        $image->delete();

        if ($wasPrimary) {
            $nextImage = $painting->images()
                ->orderBy('sort_order')
                ->first();

            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Painting image deleted.');
    }
    public function updateAvailability(Request $request, Painting $painting)
{
    $validated = $request->validate([
        'is_available' => ['required', 'boolean'],
    ]);

    // Only change availability.
    // Stock remains unchanged.
    $painting->update([
        'is_available' => $validated['is_available'],
    ]);

    return redirect()->back()
        ->with('success', 'Painting availability updated successfully.');
}
}
