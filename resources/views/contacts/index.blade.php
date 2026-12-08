@extends('layouts.main')

@section('title', 'Contact App | All Contacts')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex items-center justify-between bg-slate-700 px-5 py-4 text-white">
            <h2 class="text-lg font-semibold">All Contacts</h2>
            <a href="{{ route('contacts.create') }}" class="inline-flex items-center gap-1 rounded-md bg-emerald-600 px-3 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                <svg aria-hidden="true" class="inline-block size-4 shrink-0 align-middle" fill="currentColor" focusable="false" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                </svg>
                Add New
            </a>
        </div>

        <div class="p-5">
            @include('contacts._company-filter')

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b-2 border-gray-200 bg-gray-50 text-gray-700">
                            <th class="px-3 py-3 font-semibold">#</th>
                            <th class="px-3 py-3 font-semibold">Name</th>
                            <th class="px-3 py-3 font-semibold">Gender</th>
                            <th class="px-3 py-3 font-semibold">Email</th>
                            <th class="px-3 py-3 font-semibold">Phone</th>
                            <th class="px-3 py-3 font-semibold">Company</th>
                            <th class="px-3 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @each('contacts._contact', $data, 'contact', 'contacts._empty')
                    </tbody>
                </table>
            </div>

            <nav aria-label="Pagination" class="mt-4 flex justify-center">
                <ul class="inline-flex items-center -space-x-px text-sm">
                    <li>
                        <a href="#" class="rounded-l-md border border-gray-300 bg-white px-3 py-2 text-gray-400 pointer-events-none">Previous</a>
                    </li>
                    <li>
                        <a href="#" class="border border-gray-300 bg-blue-600 px-3 py-2 font-medium text-white">1</a>
                    </li>
                    <li>
                        <a href="#" class="border border-gray-300 bg-white px-3 py-2 text-gray-700 hover:bg-gray-50">2</a>
                    </li>
                    <li>
                        <a href="#" class="border border-gray-300 bg-white px-3 py-2 text-gray-700 hover:bg-gray-50">3</a>
                    </li>
                    <li>
                        <a href="#" class="rounded-r-md border border-gray-300 bg-white px-3 py-2 text-gray-700 hover:bg-gray-50">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection
