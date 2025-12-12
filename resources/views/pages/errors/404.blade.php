@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-main-body">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
            <h6 class="font-semibold mb-0 dark:text-white">404</h6>
            <ul class="flex items-center gap-[6px]">
            <li class="font-medium">
                <a href="index.html" class="flex items-center gap-2 hover:text-primary-600 dark:text-white">
                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                Dashboard
                </a>
            </li>
            <li class="dark:text-white">-</li>
            <li class="font-medium dark:text-white">404</li>
            </ul>
        </div>

        <div class="card basic-data-table border-0 overflow-hidden">
            <div class="card-body py-10 lg:py-[60px] xl:py-[80px] px-8 text-center">
            <img src="{{ asset('assets/images/error-img.png') }}" alt="" class="mb-6 mx-auto">
            <h6 class="mb-4">Page not Found</h6>
            <p class="text-secondary-light">Sorry, the page you are looking for doesn't exist </p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary-600 rounded-lg px-5 py-[11px] mt-10">Back to Home</a>
            </div>
        </div>
    </div>
@endsection

