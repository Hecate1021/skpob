@extends('layouts.admin')

@section('header_title', 'Manage Public Disclosures')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 sm:p-6 border-b border-gray-100">
            <div>
                <h3 class="font-bold text-gray-900 text-lg">Uploaded Documents</h3>
                <p class="text-sm text-gray-500 mt-1">Public documents youth and residents can view.</p>
            </div>
            <button type="button" onclick="openModal('modal-create')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors shadow-sm text-sm">
                <i class="fas fa-upload"></i> Upload Document
            </button>
        </div>

        <!-- Documents List -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 sm:px-6 py-3">Year</th>
                        <th class="px-5 sm:px-6 py-3">Title</th>
                        <th class="px-5 sm:px-6 py-3">Category</th>
                        <th class="px-5 sm:px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($documents as $doc)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 sm:px-6 py-4 font-bold text-gray-900">{{ $doc->year }}</td>
                            <td class="px-5 sm:px-6 py-4 max-w-[260px] truncate" title="{{ $doc->title }}">{{ $doc->title }}</td>
                            <td class="px-5 sm:px-6 py-4 uppercase text-xs font-semibold text-gray-500">
                                {{ $doc->category ? $doc->category->name : 'Uncategorized' }}
                            </td>
                            <td class="px-5 sm:px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ asset($doc->file_path) }}" target="_blank"
                                        class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 text-xs font-bold transition">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </a>
                                    <button type="button"
                                        onclick="openEditDocument({{ $doc->id }}, @js($doc->title), @js($doc->disclosure_category_id), @js($doc->year))"
                                        class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 text-xs font-bold transition">
                                        <i class="fas fa-pen mr-1"></i>Edit
                                    </button>
                                    <button type="button"
                                        onclick="askDelete('{{ route('admin.disclosure.destroy', $doc) }}', @js($doc->title), 'This deletes the document and its PDF file.')"
                                        class="px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 text-xs font-bold transition">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">No documents uploaded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upload Modal -->
    <x-modal id="modal-create" title="Upload New Document">
        <form action="{{ route('admin.disclosure.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-create">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Document Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20" placeholder="e.g. 2026 Annual Budget">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Book Category</label>
                <select name="disclosure_category_id" required class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                    <option value="" disabled selected>-- Select a Book --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('disclosure_category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('disclosure_category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Year</label>
                <input type="number" name="year" value="{{ old('year', date('Y')) }}" required
                    class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                @error('year') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">PDF File</label>
                <input type="file" name="document" accept=".pdf" required
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-sk-green hover:file:bg-green-100">
                @error('document') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeModal('modal-create')" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm">Cancel</button>
                <button type="submit" class="px-5 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors text-sm">Upload Document</button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals -->
    @foreach($documents as $doc)
        <x-modal id="modal-edit-{{ $doc->id }}" title="Edit Document: {{ $doc->title }}">
            <form action="{{ route('admin.disclosure.update', $doc) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modal-edit-{{ $doc->id }}">

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Document Title</label>
                    <input type="text" name="title" id="edit-title-{{ $doc->id }}" required
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Book Category</label>
                    <select name="disclosure_category_id" id="edit-category-{{ $doc->id }}" required class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Year</label>
                    <input type="number" name="year" id="edit-year-{{ $doc->id }}" required
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Replace PDF (Optional)</label>
                    <p class="text-xs text-gray-500 mb-2">Leave empty to keep the current file.</p>
                    <input type="file" name="document" accept=".pdf"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-sk-green hover:file:bg-green-100">
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="closeModal('modal-edit-{{ $doc->id }}')" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors text-sm">Save Changes</button>
                </div>
            </form>
        </x-modal>
    @endforeach

    <!-- Delete Confirm Modal -->
    <x-modal id="modal-delete" title="Delete Document" maxWidth="max-w-md">
        <p class="text-sm text-gray-600">Are you sure you want to delete <span id="delete-name" class="font-bold text-gray-900"></span>?</p>
        <p id="delete-note" class="text-xs text-red-600 mt-1"></p>
        <form id="delete-form" method="POST" class="flex justify-end gap-3 mt-6">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('modal-delete')" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm">Cancel</button>
            <button type="submit" class="px-5 py-2.5 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-colors text-sm">Delete</button>
        </form>
    </x-modal>
@endsection

@push('scripts')
<script>
    function openEditDocument(id, title, categoryId, year) {
        document.getElementById('edit-title-' + id).value = title || '';
        document.getElementById('edit-category-' + id).value = categoryId;
        document.getElementById('edit-year-' + id).value = year;
        openModal('modal-edit-' + id);
    }

    function askDelete(action, name, note) {
        document.getElementById('delete-form').action = action;
        document.getElementById('delete-name').textContent = name;
        document.getElementById('delete-note').textContent = note || '';
        openModal('modal-delete');
    }

    @if ($errors->any())
        openModal(@json(old('_modal', 'modal-create')));
    @endif
</script>
@endpush
