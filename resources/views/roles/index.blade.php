{{-- ==========================================
     Challenge 1  Halaman Daftar Role
     ========================================== --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-800 text-xl leading-tight">
            Manajemen Role
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8 max-w-7xl">

            @if (session('success'))
                <div class="bg-green-100 mb-4 p-4 rounded text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 mb-4 p-4 rounded text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">

                <div class="flex justify-between items-center px-6 py-4 border-gray-200 border-b">
                    <h3 class="font-semibold text-gray-800 text-base">Role Management</h3>

                    <a href="{{ route('admin.roles.create') }}"
                        class="inline-flex items-center gap-1 bg-gray-800 hover:bg-gray-700 px-4 py-2 rounded-md font-semibold text-white text-xs uppercase tracking-widest transition duration-150 ease-in-out">
                        + Add Role
                    </a>
                </div>

                <div class="p-6">

                    @if ($roles->isEmpty())

                        <p class="py-8 text-gray-500 text-sm text-center">Belum ada role yang tersedia.</p>
                    @else
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-3 font-semibold text-gray-600">No</th>
                                    <th class="p-3 font-semibold text-gray-600">Role Name</th>
                                    <th class="p-3 font-semibold text-gray-600">Permissions</th>
                                    <th class="p-3 font-semibold text-gray-600 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roles as $role)
                                    <tr class="border-b">

                                        <td class="p-3 text-gray-500">
                                            {{ ($roles->currentPage() - 1) * $roles->perPage() + $loop->iteration }}
                                        </td>

                                        <td class="p-3 font-medium text-gray-800">
                                            {{ $role->name }}
                                        </td>

                                        <td class="p-3 text-gray-700">
                                            {{ $role->permissions_count }}
                                        </td>

                                        <td class="p-3 text-center">

                                            <a href="{{ route('admin.roles.edit', $role) }}"
                                                class="inline-flex items-center bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-white text-xs transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST"
                                                class="inline-block ml-1"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus role \'{{ $role->name }}\'?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-white text-xs transition">
                                                    Hapus
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $roles->links() }}
                        </div>

                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
