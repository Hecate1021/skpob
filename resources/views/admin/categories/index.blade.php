@extends('layouts.admin')

@section('header_title', 'Manage Disclosure Books')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 sm:p-6 border-b border-gray-100">
            <div>
                <h3 class="font-bold text-gray-900 text-lg">Disclosure Books</h3>
                <p class="text-sm text-gray-500 mt-1">Organize public disclosures into books by topic.</p>
            </div>
            <button type="button" onclick="openModal('modal-create')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors shadow-sm text-sm">
                <i class="fas fa-plus"></i> Add New Book
            </button>
        </div>

        <!-- Categories List -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 sm:px-6 py-3">Book Name</th>
                        <th class="px-5 sm:px-6 py-3 hidden md:table-cell">Description</th>
                        <th class="px-5 sm:px-6 py-3">Color</th>
                        <th class="px-5 sm:px-6 py-3">Files Inside</th>
                        <th class="px-5 sm:px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 sm:px-6 py-4 font-bold text-gray-900">
                                @php
                                    $iconColor = [
                                        'emerald' => 'text-emerald-600',
                                        'blue' => 'text-blue-600',
                                        'amber' => 'text-amber-600',
                                        'purple' => 'text-purple-600',
                                        'red' => 'text-red-600',
                                        'gray' => 'text-gray-600',
                                    ][$category->theme_color] ?? 'text-gray-600';
                                @endphp
                                <i class="fas {{ $category->icon }} mr-2 {{ $iconColor }}"></i>
                                {{ $category->name }}
                            </td>
                            <td class="px-5 sm:px-6 py-4 text-gray-500 hidden md:table-cell max-w-[240px] truncate">{{ $category->description ?: '—' }}</td>
                            <td class="px-5 sm:px-6 py-4 uppercase text-xs font-semibold text-gray-500">{{ $category->theme_color }}</td>
                            <td class="px-5 sm:px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full bg-gray-100 text-gray-700 font-bold text-xs">{{ $category->documents_count }} files</span>
                            </td>
                            <td class="px-5 sm:px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    <button type="button"
                                        onclick="openEditCategory({{ $category->id }}, @js($category->name), @js($category->description), @js($category->icon), @js($category->theme_color))"
                                        class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 text-xs font-bold transition">
                                        <i class="fas fa-pen mr-1"></i>Edit
                                    </button>
                                    <button type="button"
                                        onclick="askDelete('{{ route('admin.categories.destroy', $category) }}', @js($category->name), 'Deleting this book will also delete all PDFs inside it.')"
                                        class="px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 text-xs font-bold transition">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">No books created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @php
        $iconOptions = [
            'fa-folder-open' => 'Folder (Default)',
            'fa-coins' => 'Coins (Budget)',
            'fa-chart-pie' => 'Chart (Financials)',
            'fa-sitemap' => 'Sitemap (Planning)',
            'fa-trophy' => 'Trophy (Accomplishments)',
            'fa-gavel' => 'Gavel (Resolutions)',
        ];
        $colorOptions = [
            'emerald' => 'Emerald Green',
            'blue' => 'Royal Blue',
            'amber' => 'Amber Yellow',
            'purple' => 'Deep Purple',
            'red' => 'Crimson Red',
            'gray' => 'Slate Gray',
        ];
    @endphp

    <!-- Create Modal -->
    <x-modal id="modal-create" title="Create New Book">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-create">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Book Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20" placeholder="e.g. Resolutions">
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Short Description</label>
                <input type="text" name="description" value="{{ old('description') }}"
                    class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20" placeholder="e.g. Approved SK Resolutions">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Icon</label>
                    <select name="icon" required class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                        @foreach($iconOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('icon') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Theme Color</label>
                    <select name="theme_color" required class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                        @foreach($colorOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('theme_color') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeModal('modal-create')" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm">Cancel</button>
                <button type="submit" class="px-5 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors text-sm">Save Book</button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals -->
    @foreach($categories as $category)
        <x-modal id="modal-edit-{{ $category->id }}" title="Edit Book: {{ $category->name }}">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modal-edit-{{ $category->id }}">

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Book Name</label>
                    <input type="text" name="name" id="edit-name-{{ $category->id }}" required
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Short Description</label>
                    <input type="text" name="description" id="edit-description-{{ $category->id }}"
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Icon</label>
                        <select name="icon" id="edit-icon-{{ $category->id }}" required class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                            @foreach($iconOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Theme Color</label>
                        <select name="theme_color" id="edit-color-{{ $category->id }}" required class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                            @foreach($colorOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="closeModal('modal-edit-{{ $category->id }}')" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors text-sm">Save Changes</button>
                </div>
            </form>
        </x-modal>
    @endforeach

    <!-- Delete Confirm Modal -->
    <x-modal id="modal-delete" title="Delete Book" maxWidth="max-w-md">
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
    function openEditCategory(id, name, description, icon, color) {
        document.getElementById('edit-name-' + id).value = name || '';
        document.getElementById('edit-description-' + id).value = description || '';
        document.getElementById('edit-icon-' + id).value = icon;
        document.getElementById('edit-color-' + id).value = color;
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
