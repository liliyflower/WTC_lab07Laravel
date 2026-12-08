@extends('layouts.main')

@section('title', 'Contact App | Add New Contact')

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="bg-slate-700 px-5 py-4 text-white">
            <h2 class="text-lg font-semibold">Add New Contact</h2>
        </div>

        <form class="p-6 space-y-4">
            <div class="grid grid-cols-1 items-center gap-2 sm:grid-cols-12">
                <label for="name" class="text-sm font-medium text-gray-700 sm:col-span-3">Name</label>
                <div class="sm:col-span-9">
                    <input id="name" name="name" type="text" class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-2 sm:grid-cols-12">
                <label for="gender" class="text-sm font-medium text-gray-700 sm:col-span-3">Gender</label>
                <div class="sm:col-span-9">
                    <select id="gender" name="gender" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-2 sm:grid-cols-12">
                <label for="email" class="text-sm font-medium text-gray-700 sm:col-span-3">Email</label>
                <div class="sm:col-span-9">
                    <input id="email" name="email" type="email" class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-2 sm:grid-cols-12">
                <label for="phone" class="text-sm font-medium text-gray-700 sm:col-span-3">Phone</label>
                <div class="sm:col-span-9">
                    <input id="phone" name="phone" type="text" class="block w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                </div>
            </div>

            <div class="grid grid-cols-1 items-center gap-2 sm:grid-cols-12">
                <label for="company_id" class="text-sm font-medium text-gray-700 sm:col-span-3">Company</label>
                <div class="sm:col-span-9">
                    <select id="company_id" name="company_id" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                        <option value="">Select Company</option>
                        @foreach (($companies_data ?? \App\Services\Data::$companies_data) as $id => $company)
                            <option value="{{ $id }}">{{ $company['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="border-gray-200">

            <div class="flex items-center gap-2 pt-2 sm:pl-[25%]">
                <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save</button>
                <a href="{{ route('contacts.index') }}" class="rounded-md border border-gray-400 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Back to contacts</a>
            </div>
        </form>
    </div>
</div>
@endsection
