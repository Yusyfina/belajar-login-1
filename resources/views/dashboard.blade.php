<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-gray-800 text-xl leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto sm:px-6 lg:px-8 max-w-7xl">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 text-gray-900">


                    <p class="text-lg">
                        Selamat datang, <strong>{{ Auth::user()->name }}</strong>!
                    </p>
                    <p class="mt-1 text-gray-500 text-sm">
                        Role Anda:
                        <span class="font-semibold text-blue-600">
                            {{ Auth::user()->getRoleNames()->implode(', ') }}
                        </span>
                    </p>

                    @role('admin')
                        <div class="bg-blue-50 mt-6 p-4 rounded-lg">
                            <h3 class="mb-3 font-semibold text-blue-800">Menu Admin</h3>
                            <a href="{{ route('admin.users.index') }}"
                                class="inline-block bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded text-white">
                                Kelola User
                            </a>
                            <a href="{{ route('admin.roles.index') }}"
                                class="inline-block bg-blue-600 hover:bg-blue-700 ml-2 px-4 py-2 rounded text-white">
                                Kelola Role
                            </a>
                        </div>
                    @endrole

                    @role('manager')
                        <div class="bg-green-50 mt-6 p-4 rounded-lg">
                            <h3 class="mb-2 font-semibold text-green-800">Informasi Manager</h3>
                            <p class="text-green-700 text-sm">
                                Anda login sebagai Manager. Anda hanya dapat mengakses halaman dashboard.
                            </p>
                        </div>
                    @endrole

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
