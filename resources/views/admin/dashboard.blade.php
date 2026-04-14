<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Access Control') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3 rounded">
                        {{ session('status') }}
                    </div>
                @endif

                <h3 class="text-lg font-bold mb-4">Manage User Device Access</h3>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border-b p-4">User</th>
                            <th class="border-b p-4">Main Light Access</th>
                            <th class="border-b p-4">Fan Access</th>
                            <th class="border-b p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="border-b p-4">
                                <div class="font-bold">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                            </td>
                            
                            <form method="POST" action="{{ route('admin.permissions.update', $user->id) }}">
                                @csrf
                                <td class="border-b p-4">
                                    <input type="checkbox" name="can_use_device1" class="rounded text-indigo-600 focus:ring-indigo-500 w-5 h-5" {{ $user->can_use_device1 ? 'checked' : '' }}>
                                </td>
                                <td class="border-b p-4">
                                    <input type="checkbox" name="can_use_device2" class="rounded text-indigo-600 focus:ring-indigo-500 w-5 h-5" {{ $user->can_use_device2 ? 'checked' : '' }}>
                                </td>
                                <td class="border-b p-4">
                                    <x-primary-button>Save Updates</x-primary-button>
                                </td>
                            </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>