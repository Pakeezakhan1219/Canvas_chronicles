@extends('layouts.admin')

@section('content')
    <div class="space-y-8">

        {{-- Page Heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-serif text-[#292522]">Paintings</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Manage your artwork collection.
                </p>
            </div>

            <a href="{{ route('admin.paintings.create') }}"
                class="inline-flex items-center justify-center bg-[#45513D] text-white px-6 py-3 rounded-lg hover:bg-[#80613B] transition">
                + Add New Painting
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Paintings Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-[#EEE5D7] overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">

                    <thead class="bg-[#F8F4EC] text-[#45513D] uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">Image</th>
                            <th class="px-6 py-4">Painting</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Price</th>
                            <th class="px-6 py-4">Stock</th>
                            <th class="px-6 py-4">Availability</th>
                            <th class="px-6 py-4">Publication</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EEE5D7]">

                        @forelse($paintings as $painting)
                            @php
                                $displayImage = $painting->primaryImage ?? $painting->images->first();
                            @endphp

                            <tr class="hover:bg-[#FCFAF6]">

                                {{-- Image --}}
                                <td class="px-6 py-4">
                                    @if ($displayImage)
                                        <img src="{{ asset('storage/' . $displayImage->image_path) }}"
                                            class="w-16 h-16 object-cover rounded-lg"
                                            alt="{{ $displayImage->alt_text ?? $painting->title }}">
                                    @else
                                        <div
                                            class="w-16 h-16 bg-[#EEE5D7] rounded-lg flex items-center justify-center text-xs text-gray-500">
                                            No image
                                        </div>
                                    @endif
                                </td>

                                {{-- Painting Name --}}
                                <td class="px-6 py-4">
                                    <span class="font-medium text-[#292522]">
                                        {{ $painting->title }}

                                    </span>
                                </td>

                                {{-- Category --}}
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $painting->category->name ?? 'Uncategorized' }}
                                </td>

                                {{-- Price --}}
                                <td class="px-6 py-4 text-gray-700 whitespace-nowrap">
                                    Rs. {{ number_format($painting->price, 2) }}
                                </td>

                                {{-- Stock --}}
                                <td class="px-6 py-4">
                                    @if ($painting->stock > 0)
                                        <span class="text-[#45513D] font-medium">
                                            {{ $painting->stock }}
                                        </span>
                                    @else
                                        <span class="text-red-600 font-medium">
                                            0
                                        </span>
                                    @endif
                                </td>

                                {{-- Availability --}}
                                <td class="px-6 py-4">

                                    <form action="{{ route('admin.paintings.availability', $painting) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <select name="is_available" onchange="this.form.submit()"
                                            class="border border-[#EEE5D7] rounded-lg px-3 py-2 text-xs font-medium focus:ring-[#45513D] focus:border-[#45513D]
                                        {{ $painting->is_available ? 'text-[#45513D] bg-green-50' : 'text-red-600 bg-red-50' }}">
                                            <option value="1" {{ $painting->is_available ? 'selected' : '' }}>
                                                Available
                                            </option>

                                            <option value="0" {{ !$painting->is_available ? 'selected' : '' }}>
                                                Not Available
                                            </option>
                                        </select>

                                    </form>

                                </td>

                                {{-- Publication Status --}}
                                <td class="px-6 py-4">

                                    <span
                                        class="px-3 py-1 rounded-full text-xs
                                    {{ $painting->status === 'published'
                                        ? 'bg-green-100 text-green-700'
                                        : ($painting->status === 'archived'
                                            ? 'bg-gray-100 text-gray-600'
                                            : 'bg-yellow-100 text-yellow-700') }}">

                                        {{ ucfirst($painting->status) }}

                                    </span>

                                </td>

                                {{-- Actions --}}
                                <td class="px-6 py-4">

                                    <div class="grid items-center gap-3">

                                        <a href="{{ route('admin.paintings.show', $painting) }}" title="View Painting"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg
          text-[#45513D] hover:bg-[#E9DFC9] transition">
                                            Show
                                        </a>
                                        <a href="{{ route('admin.paintings.edit', $painting) }}"
                                            class="text-[#45513D] hover:text-[#80613B] font-medium">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.paintings.destroy', $painting) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this painting?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                                Delete
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    No paintings found. Add your first painting!
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-6 py-4 border-t border-[#EEE5D7]">
                {{ $paintings->links() }}
            </div>

        </div>

    </div>
@endsection
