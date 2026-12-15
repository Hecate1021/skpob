@props(['id', 'title' => '', 'maxWidth' => 'max-w-lg'])

<div id="{{ $id }}" data-modal onclick="closeModal('{{ $id }}')"
    class="fixed inset-0 z-[100] hidden items-center justify-center p-3 sm:p-4 bg-gray-900/60 backdrop-blur-sm overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full {{ $maxWidth }} my-6 max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 border-b border-gray-100 shrink-0">
            <h3 class="font-bold text-gray-900 text-base sm:text-lg truncate">{{ $title }}</h3>
            <button type="button" onclick="closeModal('{{ $id }}')" aria-label="Close"
                class="w-8 h-8 shrink-0 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-5 sm:p-6 overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>
