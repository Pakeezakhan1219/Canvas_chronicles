
@extends('layouts.admin')

@section('title', 'Manage FAQs')
@section('page-heading', 'Frequently Asked Questions')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold text-[#292522]">All FAQs</h2>
            <p class="text-sm text-gray-500 mt-1">
                Manage the questions and answers displayed on your website.
            </p>
        </div>

        <a href="{{ route('admin.faqs.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg bg-[#45513D] text-white text-sm font-medium hover:bg-[#343E2E] transition">
            <span>+</span>
            Add New FAQ
        </a>
    </div>

    {{-- FAQ Table --}}
    <div class="bg-white rounded-xl border border-[#EEE5D7] shadow-sm overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left">
                <thead class="bg-[#F8F4EC] border-b border-[#EEE5D7]">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Order</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Question & Answer</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Created</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#EEE5D7]">
                    @forelse($faqs as $faq)
                        <tr class="hover:bg-[#FCFAF6] transition">
                            <td class="px-6 py-5 text-sm font-medium text-[#45513D]">
                                {{ $faq->sort_order }}
                            </td>

                            <td class="px-6 py-5 max-w-md">
                                <p class="font-semibold text-[#292522]">
                                    {{ $faq->question }}
                                </p>
                                <p class="text-sm text-gray-500 mt-1 line-clamp-2">
                                    {{ $faq->answer }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                @if($faq->is_active)
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-5 text-sm text-gray-500 whitespace-nowrap">
                                {{ $faq->created_at?->format('d M Y') }}
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.faqs.edit', $faq) }}"
                                       class="text-sm font-medium text-[#80613B] hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.faqs.destroy', $faq) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this FAQ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-sm font-medium text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="text-4xl mb-3">?</div>
                                <h3 class="font-semibold text-[#292522]">No FAQs yet</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Start by adding your first frequently asked question.
                                </p>
                                <a href="{{ route('admin.faqs.create') }}"
                                   class="inline-block mt-4 text-sm font-semibold text-[#80613B] hover:underline">
                                    Add your first FAQ
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($faqs->hasPages())
            <div class="px-6 py-4 border-t border-[#EEE5D7]">
                {{ $faqs->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
