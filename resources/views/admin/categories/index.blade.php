
@extends('layouts.admin')

@section('title', 'Categories')
@section('page-heading', 'Manage Categories')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold text-[#292522]">All Categories</h2>
            <p class="text-sm text-gray-500 mt-1">
                Organize your artwork into different categories.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-[#45513D] text-white rounded-lg hover:bg-[#35402F] transition">
            + Add New Category
        </a>
    </div>

    <div class="bg-white rounded-xl border border-[#EEE5D7] overflow-hidden">
        @if($categories->count())
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#F8F4EC] text-[#45513D] text-sm">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Category</th>
                            <th class="px-6 py-4 font-semibold">Slug</th>
                            <th class="px-6 py-4 font-semibold">Paintings</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEE5D7]">
                        @foreach($categories as $category)
                            <tr class="hover:bg-[#F8F4EC]/60 transition">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3 min-w-[200px]">
                                        @if($category->image)
                                            <img
                                                src="{{ asset('storage/' . $category->image) }}"
                                                alt="{{ $category->name }}"
                                                class="w-14 h-14 rounded-lg object-cover"
                                            >
                                        @else
                                            <div class="w-14 h-14 rounded-lg bg-[#EEE5D7] flex items-center justify-center text-[#80613B]">
                                                <span class="text-xl">🎨</span>
                                            </div>
                                        @endif

                                        <div>
                                            <p class="font-semibold text-[#292522]">
                                                {{ $category->name }}
                                            </p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Category #{{ $category->id }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $category->slug }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-sm font-medium text-[#45513D]">
                                        {{ $category->paintings_count }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    @if($category->is_active)
                                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="text-[#80613B] hover:text-[#45513D] font-medium text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 font-medium text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-[#EEE5D7]">
                {{ $categories->links() }}
            </div>
        @else
            <div class="text-center py-16 px-6">
                <div class="text-4xl mb-4">🎨</div>
                <h3 class="text-lg font-semibold text-[#292522]">
                    No categories yet
                </h3>
                <p class="text-sm text-gray-500 mt-2">
                    Start by creating your first artwork category.
                </p>
                <a href="{{ route('admin.categories.create') }}"
                   class="inline-block mt-5 px-5 py-3 bg-[#45513D] text-white rounded-lg hover:bg-[#35402F]">
                    Add Category
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
