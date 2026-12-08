@extends('layouts.main')

@section('title', 'Contact App | Contact Details')

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="bg-slate-700 px-5 py-4 text-white">
            <h2 class="text-lg font-semibold">Contact Details</h2>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
                <div class="text-sm font-semibold text-gray-600 sm:col-span-3">Name</div>
                <div class="text-sm text-gray-900 sm:col-span-9">{{ $data['name'] }}</div>
            </div>

            <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
                <div class="text-sm font-semibold text-gray-600 sm:col-span-3">Gender</div>
                <div class="text-sm text-gray-900 sm:col-span-9">{{ $data['gender'] }}</div>
            </div>

            <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
                <div class="text-sm font-semibold text-gray-600 sm:col-span-3">Email</div>
                <div class="text-sm text-gray-900 sm:col-span-9">{{ $data['email'] }}</div>
            </div>

            <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
                <div class="text-sm font-semibold text-gray-600 sm:col-span-3">Phone</div>
                <div class="text-sm text-gray-900 sm:col-span-9">{{ $data['phone'] }}</div>
            </div>

            <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
                <div class="text-sm font-semibold text-gray-600 sm:col-span-3">Company</div>
                <div class="text-sm text-gray-900 sm:col-span-9">{{ $data['company'] }}</div>
            </div>

            <hr class="border-gray-200">

            <div class="flex items-center gap-2 pt-2">
                <a href="#" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                <a href="#" class="rounded-md border border-red-600 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-600 hover:text-white">Delete</a>
                <a href="{{ route('contacts.index') }}" class="rounded-md border border-gray-400 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Back to contacts</a>
            </div>
        </div>
    </div>
</div>
@endsection
