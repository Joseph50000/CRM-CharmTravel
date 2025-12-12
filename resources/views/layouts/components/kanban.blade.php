@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-main-body">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
            <h6 class="font-semibold mb-0 dark:text-white">Kanban</h6>
            <ul class="flex items-center gap-[6px]">
            <li class="font-medium">
                <a href="index.html" class="flex items-center gap-2 hover:text-primary-600 dark:text-white">
                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                Dashboard
                </a>
            </li>
            <li class="dark:text-white">-</li>
            <li class="font-medium dark:text-white">Kanban</li>
            </ul>
        </div>
        <div class="grid grid-cols-12">
            <div class="col-span-12">
                <div class="overflow-x-auto scroll-sm pb-8">
                    <div class="kanban-wrapper min-w-[1560px]">
                        <div class="flex items-start gap-6" id="sortable-wrapper">
                            <div class="w-[25%] kanban-item rounded-xl progress-card">
                                <div class="card p-0 rounded-xl overflow-hidden shadow-none border-0">
                                    <div class="card-body p-0 pb-6">
                                        <div class="flex items-center gap-2 justify-between ps-6 pt-6 pe-6">
                                            <h6 class="text-lg font-semibold mb-0">In Progress</h6>
                                            <div class="flex items-center gap-3 justify-between mb-0">
                                                <button type="button" class="text-2xl hover-text-primary add-task-button flex" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                    <iconify-icon icon="ph:plus-circle" class="icon"></iconify-icon>
                                                </button>
                                                <div class="dropdown">
                                                    <button data-dropdown-toggle="dropdown1" class="text-neutral-800 flex text-lg dark:text-white" type="button">
                                                        <i class="ri-more-2-fill"></i>
                                                    </button>

                                                    <div id="dropdown1" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg border border-neutral-100 dark:border-neutral-600 w-44 dark:bg-gray-700">
                                                        <ul class="p-2 text-sm text-gray-700 dark:text-gray-200">
                                                            <li>
                                                                <button type="submit" class="w-full text-start px-4 py-2.5 hover:bg-gray-100 dark:hover:bg-gray-600 rounded dark:hover:text-white flex items-center gap-2 duplicate-button">
                                                                    <iconify-icon class="text-xl" icon="humbleicons:duplicate"></iconify-icon>
                                                                    Duplicate
                                                                </button>
                                                            </li>
                                                            <li>
                                                                <button type="button" class="w-full text-start px-4 py-2.5 hover:bg-danger-100 dark:hover:bg-danger-600/25 rounded hover:text-danger-500 dark:hover:text-danger-600 flex items-center gap-2 delete-button">
                                                                    <iconify-icon class="text-xl" icon="mingcute:delete-2-line"></iconify-icon>
                                                                    Delete
                                                                </button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="connectedSortable ps-6 pt-6 pe-6" id="sortable1">
                                            <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="kanban-1">
                                                <div class="rounded-lg mb-3 max-h-[350px] overflow-hidden">
                                                    <img src="{{ asset('assets/images/kanban/kanban-1.png') }}" alt="" class="w-full h-full object-fit-cover">
                                                </div>
                                                <h6 class="kanban-title text-lg font-semibold mb-2">Creating a new website</h6>
                                                <p class="kanban-desc text-secondary-light">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore</p>
                                                <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                                                    <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                                                    <span class="kanban-tag font-semibold">UI Design</span>
                                                </button>
                                                <div class="mt-3 flex items-center justify-between gap-2.5">
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                                        <span class="start-date text-secondary-light">25 Aug 2024</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <button type="button" class="card-edit-button text-success-600" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                            <iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                        <button type="button" class="card-delete-button text-danger-600">
                                                            <iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="kanban-2">
                                                <div class="rounded-lg mb-3 max-h-[350px] overflow-hidden">
                                                    <img src="{{ asset('assets/images/kanban/kanban-2.png') }}" alt="" class="w-full h-full object-fit-cover">
                                                </div>
                                                <h6 class="kanban-title text-lg font-semibold mb-2">Creating a new website</h6>
                                                <p class="kanban-desc text-secondary-light">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore</p>
                                                <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                                                    <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                                                    <span class="kanban-tag font-semibold">UI Design</span>
                                                </button>
                                                <div class="mt-3 flex items-center justify-between gap-2.5">
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                                        <span class="start-date text-secondary-light">25 Aug 2024</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <button type="button" class="card-edit-button text-success-600" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                            <iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                        <button type="button" class="card-delete-button text-danger-600">
                                                            <iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Add Task Button -->
                                        <button type="button" class="flex items-center gap-2 font-medium w-full text-primary-600 justify-center text-hover-primary-800 add-task-button" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                            <iconify-icon icon="ph:plus-circle" class="icon text-xl"></iconify-icon>
                                            Add Task
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="w-[25%] kanban-item rounded-xl pending-card">
                                <div class="card p-0 rounded-xl overflow-hidden shadow-none border-0">
                                    <div class="card-body p-0 pb-6">
                                        <div class="flex items-center gap-2 justify-between ps-6 pt-6 pe-6">
                                            <h6 class="text-lg font-semibold mb-0">Pending</h6>
                                            <div class="flex items-center gap-3 justify-between mb-0">
                                                <button type="button" class="text-2xl hover-text-primary add-task-button flex" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                    <iconify-icon icon="ph:plus-circle" class="icon"></iconify-icon>
                                                </button>
                                                <div class="dropdown">
                                                    <button data-dropdown-toggle="dropdown2" class="text-neutral-800 flex text-lg dark:text-white" type="button">
                                                        <i class="ri-more-2-fill"></i>
                                                    </button>

                                                    <div id="dropdown2" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg border border-neutral-100 dark:border-neutral-600 w-44 dark:bg-gray-700">
                                                        <ul class="p-2 text-sm text-gray-700 dark:text-gray-200">
                                                            <li>
                                                                <button type="submit" class="w-full text-start px-4 py-2.5 hover:bg-gray-100 dark:hover:bg-gray-600 rounded dark:hover:text-white flex items-center gap-2">
                                                                    <iconify-icon class="text-xl" icon="humbleicons:duplicate"></iconify-icon>
                                                                    Duplicate
                                                                </button>
                                                            </li>
                                                            <li>
                                                                <button type="button" class="w-full text-start px-4 py-2.5 hover:bg-danger-100 dark:hover:bg-danger-600/25 rounded hover:text-danger-500 dark:hover:text-danger-600 flex items-center gap-2">
                                                                    <iconify-icon class="text-xl" icon="mingcute:delete-2-line"></iconify-icon>
                                                                    Delete
                                                                </button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="connectedSortable ps-6 pt-6 pe-6" id="sortable2">
                                            <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="kanban-3">
                                                <h6 class="kanban-title text-lg font-semibold mb-2">Creating a new website</h6>
                                                <p class="kanban-desc text-secondary-light">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore</p>
                                                <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                                                    <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                                                    <span class="kanban-tag font-semibold">UI Design</span>
                                                </button>
                                                <div class="mt-3 flex items-center justify-between gap-2.5">
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                                        <span class="start-date text-secondary-light">25 Aug 2024</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <button type="button" class="card-edit-button text-success-600" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                            <iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                        <button type="button" class="card-delete-button text-danger-600">
                                                            <iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="kanban-4">
                                                <div class="rounded-lg mb-3 max-h-[350px] overflow-hidden">
                                                    <img src="{{ asset('assets/images/kanban/kanban-2.png') }}" alt="" class="w-full h-full object-fit-cover">
                                                </div>
                                                <h6 class="kanban-title text-lg font-semibold mb-2">Creating a new website</h6>
                                                <p class="kanban-desc text-secondary-light">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore</p>
                                                <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                                                    <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                                                    <span class="kanban-tag font-semibold">UI Design</span>
                                                </button>
                                                <div class="mt-3 flex items-center justify-between gap-2.5">
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                                        <span class="start-date text-secondary-light">25 Aug 2024</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <button type="button" class="card-edit-button text-success-600" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                            <iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                        <button type="button" class="card-delete-button text-danger-600">
                                                            <iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Add Task Button -->
                                        <button type="button" class="flex items-center gap-2 font-medium w-full text-primary-600 justify-center text-hover-primary-800 add-task-button" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                            <iconify-icon icon="ph:plus-circle" class="icon text-xl"></iconify-icon>
                                            Add Task
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="w-[25%] kanban-item rounded-xl done-card">
                                <div class="card p-0 rounded-xl overflow-hidden shadow-none border-0">
                                    <div class="card-body p-0 pb-6">
                                        <div class="flex items-center gap-2 justify-between ps-6 pt-6 pe-6">
                                            <h6 class="text-lg font-semibold mb-0">Done</h6>
                                            <div class="flex items-center gap-3 justify-between mb-0">
                                                <button type="button" class="text-2xl hover-text-primary add-task-button flex" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                    <iconify-icon icon="ph:plus-circle" class="icon"></iconify-icon>
                                                </button>
                                                <div class="dropdown">
                                                    <button data-dropdown-toggle="dropdown3" class="text-neutral-800 flex text-lg dark:text-white" type="button">
                                                        <i class="ri-more-2-fill"></i>
                                                    </button>

                                                    <div id="dropdown3" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg border border-neutral-100 dark:border-neutral-600 w-44 dark:bg-gray-700">
                                                        <ul class="p-2 text-sm text-gray-700 dark:text-gray-200">
                                                            <li>
                                                                <button type="submit" class="w-full text-start px-4 py-2.5 hover:bg-gray-100 dark:hover:bg-gray-600 rounded dark:hover:text-white flex items-center gap-2">
                                                                    <iconify-icon class="text-xl" icon="humbleicons:duplicate"></iconify-icon>
                                                                    Duplicate
                                                                </button>
                                                            </li>
                                                            <li>
                                                                <button type="button" class="w-full text-start px-4 py-2.5 hover:bg-danger-100 dark:hover:bg-danger-600/25 rounded hover:text-danger-500 dark:hover:text-danger-600 flex items-center gap-2">
                                                                    <iconify-icon class="text-xl" icon="mingcute:delete-2-line"></iconify-icon>
                                                                    Delete
                                                                </button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="connectedSortable ps-6 pt-6 pe-6" id="sortable3">
                                            <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="kanban-5">
                                                <h6 class="kanban-title text-lg font-semibold mb-2">Creating a new website</h6>
                                                <p class="kanban-desc text-secondary-light">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore</p>
                                                <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                                                    <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                                                    <span class="kanban-tag font-semibold">UI Design</span>
                                                </button>
                                                <div class="mt-3 flex items-center justify-between gap-2.5">
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                                        <span class="start-date text-secondary-light">25 Aug 2024</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <button type="button" class="card-edit-button text-success-600" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                            <iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                        <button type="button" class="card-delete-button text-danger-600">
                                                            <iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="kanban-6">
                                                <h6 class="kanban-title text-lg font-semibold mb-2">Creating a new website</h6>
                                                <p class="kanban-desc text-secondary-light">Lorem ipsum dolor sit amet, consectetur </p>
                                                <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                                                    <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                                                    <span class="kanban-tag font-semibold">UI Design</span>
                                                </button>
                                                <div class="mt-3 flex items-center justify-between gap-2.5">
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                                        <span class="start-date text-secondary-light">25 Aug 2024</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <button type="button" class="card-edit-button text-success-600" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                            <iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                        <button type="button" class="card-delete-button text-danger-600">
                                                            <iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="kanban-7">
                                                <div class="rounded-lg mb-3 max-h-[350px] overflow-hidden">
                                                    <img src="{{ asset('assets/images/kanban/kanban-2.png') }}" alt="" class="w-full h-full object-fit-cover">
                                                </div>
                                                <h6 class="kanban-title text-lg font-semibold mb-2">Creating a new website</h6>
                                                <p class="kanban-desc text-secondary-light">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore</p>
                                                <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                                                    <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                                                    <span class="kanban-tag font-semibold">UI Design</span>
                                                </button>
                                                <div class="mt-3 flex items-center justify-between gap-2.5">
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                                        <span class="start-date text-secondary-light">25 Aug 2024</span>
                                                    </div>
                                                    <div class="flex items-center justify-between gap-2.5">
                                                        <button type="button" class="card-edit-button text-success-600" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                                            <iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                        <button type="button" class="card-delete-button text-danger-600">
                                                            <iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Add Task Button -->
                                        <button type="button" class="flex items-center gap-2 font-medium w-full text-primary-600 justify-center text-hover-primary-800 add-task-button" data-modal-target="default-modal" data-modal-toggle="default-modal">
                                            <iconify-icon icon="ph:plus-circle" class="icon text-xl"></iconify-icon>
                                            Add Task
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="w-[25%] kanban-item rounded-xl overflow-hidden">
                                <div class="card p-0 rounded-xl overflow-hidden shadow-none border-0">
                                    <div class="card-body p-6">
                                        <button type="button" data-modal-target="default-modal" data-modal-toggle="default-modal" class="add-kanban flex items-center gap-2 font-medium w-full text-primary-600 justify-center text-hover-primary-800 line-height-1">
                                            <iconify-icon icon="ph:plus-circle" class="icon text-xl flex"></iconify-icon>
                                            Add Task
                                        </button>
                                        <!-- Modal toggle -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $( function() {
            $( "#sortable-wrapper" ).sortable();
        });

        $( function() {
            $( "#sortable1, #sortable2, #sortable3" ).sortable({
                connectWith: ".connectedSortable"
            }).disableSelection();
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Initialize Flowbite modal instance
            const modalElement = document.getElementById('default-modal');
            const modalInstance = new Modal(modalElement);

            // Handle Add Task button click
            document.querySelectorAll('.add-kanban, .add-task-button').forEach(button => {
                button.addEventListener('click', function () {
                    document.getElementById('editTaskId').value = ''; // Reset form
                    document.getElementById('taskTitle').value = '';
                    document.getElementById('taskDescription').value = '';
                    document.getElementById('taskTag').value = '';
                    document.getElementById('startDate').value = '';
                    document.getElementById('taskImage').value = '';
                    document.getElementById('taskImagePreview').style.display = 'none';
                    modalInstance.show();  // Open the modal
                });
            });

            // Handle Save button click
            document.getElementById('saveTaskButton').addEventListener('click', function () {
                const title = document.getElementById('taskTitle').value;
                const description = document.getElementById('taskDescription').value;
                const tag = document.getElementById('taskTag').value;
                const date = document.getElementById('startDate').value;
                const editTaskId = document.getElementById('editTaskId').value;
                const imageSrc = document.getElementById('taskImagePreview').src;

                if (title === "" || description === "") {
                    alert("Title and Description cannot be empty");
                    return;
                }

                const kanbanCardHTML = `
                    <div class="kanban-card bg-neutral-50 dark:bg-dark-3 p-4 rounded-lg mb-6" id="${editTaskId ? editTaskId : 'kanban-' + new Date().getTime()}">
                        ${imageSrc ? `<div class="rounded-lg mb-3 max-h-[350px] overflow-hidden"><img src="${imageSrc}" alt="" class="w-full h-full object-cover"></div>` : ''}
                        <h6 class="kanban-title text-lg font-semibold mb-2">${title}</h6>
                        <p class="kanban-desc text-secondary-light">${description}</p>
                        <button type="button" class="btn text-primary-600 border rounded border-primary-600 bg-hover-primary-600 text-hover-white flex items-center gap-2 my-3">
                            <iconify-icon icon="lucide:tag" class="icon"></iconify-icon>
                            <span class="kanban-tag font-semibold">${tag}</span>
                        </button>
                        <div class="mt-3 flex items-center justify-between gap-2.5">
                            <div class="flex items-center justify-between gap-2.5">
                                <iconify-icon icon="solar:calendar-outline" class="text-neutral-600 dark:text-neutral-200"></iconify-icon>
                                <span class="start-date text-secondary-light">${date}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2.5">
                                <button type="button" class="card-edit-button text-success-600"><iconify-icon icon="lucide:edit" class="icon text-lg line-height-1"></iconify-icon></button>
                                <button type="button" class="card-delete-button text-danger-600"><iconify-icon icon="fluent:delete-24-regular" class="icon text-lg line-height-1"></iconify-icon></button>
                            </div>
                        </div>
                    </div>
                `;

                if (editTaskId) {
                    // Edit existing card
                    const editCard = document.getElementById(editTaskId);
                    if (editCard) {
                        editCard.outerHTML = kanbanCardHTML;
                    }
                } else {
                    // Add new card
                    const targetKanbanItem = document.querySelector('.kanban-item');
                    if (targetKanbanItem) {
                        const firstKanbanCard = targetKanbanItem.querySelector('.card-body .kanban-card');
                        if (firstKanbanCard) {
                            firstKanbanCard.insertAdjacentHTML('beforebegin', kanbanCardHTML);
                        } else {
                            targetKanbanItem.querySelector('.card-body').insertAdjacentHTML('afterbegin', kanbanCardHTML);
                        }
                    }
                }

                modalInstance.hide(); // Close the modal
            });

            // Handle Edit/Delete events
            document.addEventListener('click', function (e) {
                if (e.target.closest('.card-edit-button')) {
                    const card = e.target.closest('.kanban-card');
                    document.getElementById('taskTitle').value = card.querySelector('.kanban-title').textContent;
                    document.getElementById('taskDescription').value = card.querySelector('.kanban-desc').textContent;
                    document.getElementById('taskTag').value = card.querySelector('.kanban-tag').textContent;
                    document.getElementById('startDate').value = card.querySelector('.start-date').textContent;
                    document.getElementById('editTaskId').value = card.id;

                    const img = card.querySelector('img');
                    if (img) {
                        document.getElementById('taskImagePreview').src = img.src;
                        document.getElementById('taskImagePreview').style.display = 'block';
                    } else {
                        document.getElementById('taskImagePreview').style.display = 'none';
                    }

                    modalInstance.show();  // Open modal for editing
                }

                if (e.target.closest('.card-delete-button')) {
                    const card = e.target.closest('.kanban-card');
                    card.remove();  // Delete the kanban card
                }
            });
        });


        $('#saveTaskButton').on('click', function () {
            $('.fixed.inset-0').addClass('hidden')
        });
    </script>
@endsection
