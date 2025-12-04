<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Suppliers
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gray-800/50 border border-gray-700 rounded-xl shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-white">All Suppliers</h3>
                    <a href="{{ route('suppliers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">Add Supplier</a>
                </div>

                <table class="min-w-full bg-gray-900 text-white rounded-lg">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">Phone</th>
                            <th class="px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suppliers as $supplier)
                            <tr class="border-b border-gray-700">
                                <td class="px-4 py-2">{{ $supplier->name }}</td>
                                <td class="px-4 py-2">{{ $supplier->email }}</td>
                                <td class="px-4 py-2">{{ $supplier->phone }}</td>
                                <td class="px-4 py-2">
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="text-blue-400 hover:underline">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-2 text-center text-gray-400">No suppliers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $suppliers->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
