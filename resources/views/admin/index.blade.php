<x-admin-layout>
    {{-- <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <p class="text-gray-700">Welcome to the admin dashboard. You have full access to manage the
                        website.</p>
                </div>
            </div>
        </div>
    </div> --}}

    <div id="dashboard" class="account-tab-content">
                        <div class="bg-white border rounded p-6">
                            <h4 class="text-xl font-bold mb-4">Dashboard</h4>
                            <div class="bg-blue-50 border-l-4 border-primary p-4 mb-6">
                                <p>Hello, <strong>{{ Auth::user()->name }}</strong> (If Not <strong>{{ Auth::user()->name }}  !</strong> <a href="{{ route('login') }}" class="text-primary hover:underline">Logout</a>)</p>
                            </div>
                            <p class="text-gray-600 leading-relaxed">
                                From your account dashboard, you can easily check & view your recent orders, manage your shipping and billing addresses, and edit your password and account details.
                            </p>
                        </div>
                    </div>
</x-admin-layout>