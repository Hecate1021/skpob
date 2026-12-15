@extends('layouts.admin')

@section('header_title', 'Manage Projects & Events')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 sm:p-6 border-b border-gray-100">
            <div>
                <h3 class="font-bold text-gray-900 text-lg">Archived & Active Projects</h3>
                <p class="text-sm text-gray-500 mt-1">The status follows the event date: upcoming, ongoing, or completed.</p>
            </div>
            <button type="button" onclick="openModal('modal-create')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors shadow-sm text-sm">
                <i class="fas fa-plus"></i> Add New Project
            </button>
        </div>

        <!-- Projects List -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 sm:px-6 py-3 w-24">Photo</th>
                        <th class="px-5 sm:px-6 py-3">Project Details</th>
                        <th class="px-5 sm:px-6 py-3">Date & Status</th>
                        <th class="px-5 sm:px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($projects as $project)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 sm:px-6 py-4">
                                <img src="{{ asset($project->image_path) }}" alt="{{ $project->title }}"
                                    class="w-14 h-14 sm:w-16 sm:h-16 object-cover rounded-lg shadow-sm">
                            </td>
                            <td class="px-5 sm:px-6 py-4 max-w-[260px]">
                                <p class="font-bold text-gray-900 truncate">{{ $project->title }}</p>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2 whitespace-normal">{{ $project->description }}</p>
                            </td>
                            <td class="px-5 sm:px-6 py-4">
                                <p class="font-bold text-gray-700">{{ $project->event_date->format('M d, Y') }}</p>
                                <span class="inline-block mt-1 px-2 py-1 text-[10px] font-bold uppercase rounded-full
                                    {{ $project->status == 'completed' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $project->status == 'ongoing' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                    {{ $project->status == 'upcoming' ? 'bg-amber-100 text-amber-700' : '' }}">
                                    {{ $project->status }}
                                </span>
                                <p class="text-[10px] text-gray-500 mt-1">
                                    <i class="fas fa-clock mr-1"></i>{{ $project->registrationWindowLabel() }}
                                </p>
                                <p class="text-[10px] text-gray-500 mt-0.5">
                                    <i class="fas fa-user-check mr-1"></i>{{ $project->attended_count }} of {{ $project->registrations_count }} attended
                                </p>
                            </td>
                            <td class="px-5 sm:px-6 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.events.registrations', $project) }}" class="px-3 py-1.5 bg-gray-800 text-white rounded-lg hover:bg-black text-xs font-bold transition text-center">
                                        <i class="fas fa-users mr-1"></i>{{ $project->registrations_count }} Registered
                                    </a>
                                    <a href="{{ route('admin.events.attendance_report', $project) }}" target="_blank" class="px-3 py-1.5 bg-sk-green text-white rounded-lg hover:bg-sk-darkgreen text-xs font-bold transition text-center">
                                        <i class="fas fa-print mr-1"></i>Report
                                    </a>
                                    <button type="button"
                                        onclick="openEditProject({{ $project->id }}, @js($project->title), @js($project->description), @js($project->event_date->format('Y-m-d')), @js($project->registration_start?->format('Y-m-d')), @js($project->registration_end?->format('Y-m-d')), @js((string) $project->status))"
                                        class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 text-xs font-bold transition">
                                        <i class="fas fa-pen mr-1"></i>Edit
                                    </button>
                                    <button type="button"
                                        onclick="askDelete('{{ route('admin.projects.destroy', $project) }}', @js($project->title), 'This deletes the event, its photo, and its registrations.')"
                                        class="px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 text-xs font-bold transition">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">No projects recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Modal -->
    <x-modal id="modal-create" title="Add New Project" maxWidth="max-w-5xl">
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="_modal" value="modal-create">

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Project Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20" placeholder="e.g. Oplan Linis Barangay">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Event Date</label>
                    <input type="date" name="event_date" value="{{ old('event_date') }}" required
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                    @error('event_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Status</label>
                    <div class="w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600">
                        <i class="fas fa-magic text-sk-green mr-1"></i> Set from the event date
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Registration Start</label>
                    <input type="date" name="registration_start" value="{{ old('registration_start') }}" required
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                    @error('registration_start') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Registration End</label>
                    <input type="date" name="registration_end" value="{{ old('registration_end') }}" required
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                    @error('registration_end') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <p class="sm:col-span-2 text-[11px] text-gray-500">Youths can register only between these dates. A finished event takes no registrations.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Upload Photo</label>
                <input type="file" name="image" accept="image/*" required
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-sk-green hover:file:bg-green-100 border border-gray-200 rounded-md p-1">
                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="10" required
                    class="w-full min-h-[260px] rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20 leading-relaxed text-base" placeholder="Write the full details about the event...">{{ old('description') }}</textarea>
                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="closeModal('modal-create')" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm">Cancel</button>
                <button type="submit" class="px-5 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors text-sm">Save Project</button>
            </div>
        </form>
    </x-modal>

    <!-- Edit Modals -->
    @foreach($projects as $project)
        <x-modal id="modal-edit-{{ $project->id }}" title="Edit Project: {{ $project->title }}" maxWidth="max-w-5xl">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="modal-edit-{{ $project->id }}">

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Project Title</label>
                    <input type="text" name="title" id="edit-title-{{ $project->id }}" required
                        class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Event Date</label>
                        <input type="date" name="event_date" id="edit-date-{{ $project->id }}" required
                            class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Status</label>
                        <div class="w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600">
                            <i class="fas fa-magic text-sk-green mr-1"></i> {{ ucfirst($project->status) }} (set from the event date)
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Registration Start</label>
                        <input type="date" name="registration_start" id="edit-regstart-{{ $project->id }}" required
                            class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Registration End</label>
                        <input type="date" name="registration_end" id="edit-regend-{{ $project->id }}" required
                            class="w-full rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20">
                    </div>
                    <p class="sm:col-span-2 text-[11px] text-gray-500">Youths can register only between these dates. A finished event takes no registrations.</p>
                </div>

                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                    @if($project->image_path)
                        <img src="{{ asset($project->image_path) }}" alt="Current Photo" class="w-24 h-24 object-cover rounded-lg shadow-sm border border-gray-300 shrink-0">
                    @endif
                    <div class="flex-grow w-full">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Replace Photo (Optional)</label>
                        <p class="text-xs text-gray-500 mb-2">Leave empty to keep the current photo.</p>
                        <input type="file" name="image" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-sk-green hover:file:bg-green-100">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Description</label>
                    <textarea name="description" id="edit-description-{{ $project->id }}" rows="10" required
                        class="w-full min-h-[260px] rounded-md border-gray-300 focus:border-sk-green focus:ring focus:ring-sk-green/20 leading-relaxed text-base"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <button type="button" onclick="closeModal('modal-edit-{{ $project->id }}')" class="px-5 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition-colors text-sm">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-sk-green text-white font-bold rounded-lg hover:bg-sk-darkgreen transition-colors text-sm">Save Changes</button>
                </div>
            </form>
        </x-modal>
    @endforeach

    <!-- Delete Confirm Modal -->
    <x-modal id="modal-delete" title="Delete Project" maxWidth="max-w-md">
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
    // Grow the description box so the full text is visible without a small inner scroll
    function autoGrow(el) {
        el.style.height = 'auto';
        el.style.height = Math.max(260, el.scrollHeight) + 'px';
    }

    document.querySelectorAll('#modal-create textarea, textarea[id^="edit-description-"]').forEach(function (el) {
        el.addEventListener('input', function () { autoGrow(el); });
        autoGrow(el);
    });

    function openEditProject(id, title, description, eventDate, regStart, regEnd) {
        document.getElementById('edit-title-' + id).value = title || '';
        var desc = document.getElementById('edit-description-' + id);
        desc.value = description || '';
        document.getElementById('edit-date-' + id).value = eventDate || '';
        document.getElementById('edit-regstart-' + id).value = regStart || '';
        document.getElementById('edit-regend-' + id).value = regEnd || '';
        openModal('modal-edit-' + id);
        autoGrow(desc);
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
