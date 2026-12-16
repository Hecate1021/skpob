
<!-- Document Selection Modal Overlay -->
<div id="selection-modal" class="fixed inset-0 z-[90] hidden flex items-center justify-center p-4">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" id="selection-backdrop"></div>

    <!-- Modal Content Box -->
    <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden animate-modal max-h-[90vh]">

        <!-- Modal Header -->
        <div class="flex justify-between items-center p-6 bg-gray-100 border-b border-gray-200">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-sk-green text-white flex items-center justify-center text-lg shrink-0">
                    <i class="fas fa-folder-open"></i>
                </div>

                <div>
                    <h3 id="selection-modal-title" class="font-bold text-gray-800 text-xl leading-tight">Document List</h3>
                    <p class="text-sm text-gray-500">Select a file to view</p>
                </div>
            </div>

            <button type="button" id="close-selection-btn" class="text-gray-500 hover:text-red-500 transition-colors w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-200 focus:outline-none shrink-0">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="flex-grow p-6 overflow-y-auto bg-gray-50">
            <div id="doc-list-container" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Buttons will be injected here dynamically -->
            </div>
        </div>

    </div>
</div>


<!-- PDF Modal Overlay -->
<div id="pdf-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 md:p-10 lg:p-20">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/90 backdrop-blur-sm transition-opacity" id="modal-backdrop"></div>

    <!-- Modal Content Box -->
    <div class="relative w-full h-full bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden animate-modal">

        <!-- Modal Header -->
        <div class="flex justify-between items-center p-4 bg-gray-100 border-b border-gray-200">
            <div class="flex items-center gap-3">

                <button type="button" id="back-to-docs-btn" class="flex items-center text-sm font-semibold text-gray-600 hover:text-sk-green transition-colors px-3 py-1.5 rounded-lg hover:bg-gray-200 mr-2 shrink-0">
                    <i class="fas fa-arrow-left mr-2"></i> Back
                </button>

                <div class="w-8 h-8 rounded bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <i class="fas fa-file-pdf"></i>
                </div>

                <div class="overflow-hidden">
                    <h3 id="pdf-modal-title" class="font-bold text-gray-800 leading-tight truncate">Document Viewer</h3>
                    <p class="text-xs text-gray-500">PDF Document</p>
                </div>

            </div>

            <button type="button" id="close-modal-btn" class="text-gray-500 hover:text-red-500 transition-colors w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-200 focus:outline-none shrink-0">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Modal Body (Iframe) -->
        <div class="flex-grow w-full h-full relative bg-gray-200">

            <!-- Fallback loading message -->
            <div class="absolute inset-0 flex items-center justify-center text-gray-400">
                <div class="flex flex-col items-center">
                    <i class="fas fa-spinner fa-spin text-3xl mb-2"></i>
                    <p>Loading PDF...</p>
                </div>
            </div>

            <!-- Actual iframe -->
            <iframe src="" class="absolute inset-0 w-full h-full z-10 border-0"></iframe>

        </div>
    </div>
</div>


<!-- Project Details Modal Overlay -->
<div id="project-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-2 sm:p-4">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm transition-opacity" id="project-backdrop"></div>

    <!-- Expanded Modal Content Box -->
    <div class="relative w-full max-w-6xl h-[calc(100dvh-2rem)] max-h-[1100px] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden animate-modal">

        <!-- Floating Close Button -->
        <button type="button" id="close-project-btn"
            class="absolute top-3 right-3 z-20 w-10 h-10 bg-white/95 border border-gray-200 text-gray-800 rounded-full flex items-center justify-center shadow-lg hover:bg-gray-100 hover:text-red-500 transition-colors focus:outline-none">
            <i class="fas fa-times text-lg"></i>
        </button>

        <!-- Modal Main Content -->
        <div class="min-h-0 flex-grow flex flex-col md:flex-row overflow-y-auto">

            <!-- Image Section (40% width on desktop) -->
            <div class="md:w-2/5 h-52 sm:h-72 md:h-auto relative bg-gray-50 flex-shrink-0 border-b md:border-b-0 md:border-r border-gray-200">

                <img id="project-modal-image"
                    src=""
                    alt="Project Image"
                    class="absolute inset-0 w-full h-full object-contain p-3 sm:p-4">

                <!-- Fallback icon if no image -->
                <div id="project-modal-no-image" class="absolute inset-0 flex items-center justify-center text-gray-300 hidden">
                    <i class="fas fa-image text-5xl"></i>
                </div>

            </div>


            <!-- Content Section (60% width on desktop) -->
            <div class="p-6 sm:p-8 md:p-10 md:w-3/5 flex flex-col justify-center">

                <!-- Status and Date -->
                <div class="flex flex-wrap items-center gap-3 mb-4 sm:mb-6">

                    <span id="project-modal-status"
                        class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full shadow-sm text-white">
                    </span>

                    <div class="flex items-center text-sm text-gray-500 font-semibold">
                        <i class="far fa-calendar-alt text-sk-green mr-2"></i>
                        <span id="project-modal-date"></span>
                    </div>

                </div>


                <!-- Project Title -->
                <h3 id="project-modal-title"
                    class="font-bold text-gray-900 text-xl sm:text-2xl md:text-3xl leading-tight mb-4 sm:mb-6">
                </h3>


                <!-- Project Description (Expanded - No Internal Scrollbar) -->
                <p id="project-modal-desc"
                    class="text-gray-700 text-base sm:text-lg leading-relaxed whitespace-pre-wrap break-words pr-2">
                </p>


                <!-- Event Registration Block -->
                <div id="project-modal-reg-block" class="mt-6 pt-5 border-t border-gray-100">

                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">
                        Event Registration
                    </h4>

                    <p id="project-modal-reg-window" class="text-sm font-bold text-gray-800"></p>


                    <!-- Registration Form -->
                    <form id="project-modal-reg-form" method="POST" action="" class="mt-3 hidden">
                        @csrf

                        <button type="submit"
                            class="w-full py-3.5 px-4 bg-sk-green text-white font-bold text-sm sm:text-base rounded-xl hover:bg-sk-darkgreen transition-colors shadow-sm flex items-center justify-center gap-2">

                            <i class="fas fa-check-circle"></i>
                            Register for this Event

                        </button>
                    </form>


                    <!-- Login Notice -->
                    <p id="project-modal-reg-login" class="hidden mt-3 text-sm text-gray-600">

                        <i class="fas fa-lock mr-1 text-gray-400"></i>
                        You must log in to register.

                        <a href="{{ route('login') }}" class="font-bold text-sk-green hover:underline">
                            Log in or create an account
                        </a>

                    </p>


                    <!-- Already Registered Notice -->
                    <p id="project-modal-reg-registered" class="hidden mt-3 text-sm font-bold text-emerald-600">

                        <i class="fas fa-check-circle mr-1"></i>
                        You are already registered for this event.

                    </p>


                    <!-- Registration Closed Notice -->
                    <p id="project-modal-reg-closed" class="hidden mt-3 text-sm font-bold text-red-500">

                        <i class="fas fa-lock mr-1"></i>
                        Registration for this event is closed.

                    </p>

                </div>

            </div>
        </div>
    </div>
</div>


<!-- Project Modal Registration Logic -->
<script>
    // Fill the registration block each time a project modal opens
    document.addEventListener('click', function (event) {

        const button = event.target.closest('.read-more-btn');

        if (!button) return;

        const isOpen = button.dataset.regOpen === '1';
        const isRegistered = button.dataset.regRegistered === '1';
        const isLoggedIn = button.dataset.regAuth === '1';

        const windowLabel = button.dataset.regWindow || '';
        const action = button.dataset.regAction || '';

        const windowEl = document.getElementById('project-modal-reg-window');
        const form = document.getElementById('project-modal-reg-form');

        const loginNote = document.getElementById('project-modal-reg-login');
        const registeredNote = document.getElementById('project-modal-reg-registered');
        const closedNote = document.getElementById('project-modal-reg-closed');

        const regBlock = document.getElementById('project-modal-reg-block');

        if (!windowEl || !form) return;


        // A completed event shows no registration block
        if (regBlock) {
            regBlock.classList.toggle('hidden', button.dataset.status === 'completed');
        }


        // Display registration period
        windowEl.textContent = windowLabel
            ? ('Registration: ' + windowLabel)
            : 'No registration period set for this event.';


        // Reset registration notices
        form.classList.add('hidden');
        loginNote.classList.add('hidden');
        registeredNote.classList.add('hidden');
        closedNote.classList.add('hidden');


        // Determine registration status
        if (isRegistered) {

            registeredNote.classList.remove('hidden');

        } else if (!isOpen) {

            closedNote.classList.remove('hidden');

        } else if (!isLoggedIn) {

            loginNote.classList.remove('hidden');

        } else if (action) {

            form.action = action;
            form.classList.remove('hidden');

        } else {

            closedNote.classList.remove('hidden');

        }

    });
</script>
