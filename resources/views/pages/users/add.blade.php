@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-main-body">
      <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
        <h6 class="font-semibold mb-0 dark:text-white">Add User</h6>
        <ul class="flex items-center gap-[6px]">
          <li class="font-medium">
            <a href="index.html" class="flex items-center gap-2 hover:text-primary-600 dark:text-white">
              <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
              Dashboard
            </a>
          </li>
          <li class="dark:text-white">-</li>
          <li class="font-medium dark:text-white">Add User</li>
        </ul>
      </div>

      <div class="card h-full p-0 rounded-xl border-0 overflow-hidden">
          <div class="card-body p-6">
              <div class="grid grid-cols-1 lg:grid-cols-12 justify-center">
                  <div class="col-span-12 lg:col-span-10 xl:col-span-8 2xl:col-span-6 2xl:col-start-4">
                      <div class="card border border-neutral-200 dark:border-neutral-600">
                          <div class="card-body">
                              <h6 class="text-base text-neutral-600 dark:text-neutral-200 mb-4">Profile Image</h6>

                              <!-- Upload Image Start -->
                              <div class="mb-6 mt-4">
                                  <div class="avatar-upload">
                                      <div class="avatar-edit absolute bottom-0 end-0 me-6 mt-4 z-[1] cursor-pointer ">
                                          <input type='file' id="imageUpload" accept=".png, .jpg, .jpeg" hidden="">
                                          <label for="imageUpload" class="w-8 h-8 flex justify-center items-center bg-primary-50 dark:bg-primary-600/25 text-primary-600 dark:text-primary-400 border border-primary-600 hover:bg-primary-100 text-lg rounded-full">
                                              <iconify-icon icon="solar:camera-outline" class="icon"></iconify-icon>
                                          </label>
                                      </div>
                                      <div class="avatar-preview">
                                          <div id="imagePreview"> </div>
                                      </div>
                                  </div>
                              </div>
                              <!-- Upload Image End -->

                              <form action="#">
                                  <div class="mb-5">
                                      <label for="name" class="inline-block font-semibold text-neutral-600 dark:text-neutral-200 text-sm mb-2">Full Name <span class="text-danger-600">*</span></label>
                                      <input type="text" class="form-control rounded-lg" id="name" placeholder="Enter Full Name">
                                  </div>
                                  <div class="mb-5">
                                      <label for="email" class="inline-block font-semibold text-neutral-600 dark:text-neutral-200 text-sm mb-2">Email <span class="text-danger-600">*</span></label>
                                      <input type="email" class="form-control rounded-lg" id="email" placeholder="Enter email address">
                                  </div>
                                  <div class="mb-5">
                                      <label for="number" class="inline-block font-semibold text-neutral-600 dark:text-neutral-200 text-sm mb-2">Phone</label>
                                      <input type="email" class="form-control rounded-lg" id="number" placeholder="Enter phone number">
                                  </div>
                                  <div class="mb-5">
                                      <label for="depart" class="inline-block font-semibold text-neutral-600 dark:text-neutral-200 text-sm mb-2">Department <span class="text-danger-600">*</span> </label>
                                      <select class="form-control rounded-lg form-select" id="depart">
                                          <option>Enter Event Title </option>
                                          <option>Enter Event Title One </option>
                                          <option>Enter Event Title Two</option>
                                      </select>
                                  </div>
                                  <div class="mb-5">
                                      <label for="desig" class="inline-block font-semibold text-neutral-600 dark:text-neutral-200 text-sm mb-2">Designation <span class="text-danger-600">*</span> </label>
                                      <select class="form-control rounded-lg form-select" id="desig">
                                          <option>Enter Designation Title </option>
                                          <option>Enter Designation Title One </option>
                                          <option>Enter Designation Title Two</option>
                                      </select>
                                  </div>
                                  <div class="mb-5">
                                      <label for="desc" class="inline-block font-semibold text-neutral-600 dark:text-neutral-200 text-sm mb-2">Description</label>
                                      <textarea name="#0" class="form-control rounded-lg" id="desc" placeholder="Write description..."></textarea>
                                  </div>
                                  <div class="flex items-center justify-center gap-3">
                                      <button type="button" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-base px-14 py-[11px] rounded-lg">
                                          Cancel
                                      </button>
                                      <button type="submit" class="btn btn-primary border border-primary-600 text-base px-14 py-3 rounded-lg">
                                          Save
                                      </button>
                                  </div>
                              </form>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </div>
@endsection


