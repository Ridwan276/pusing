<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {{-- Student Section --}}
                        <div class="flex flex-col items-center p-6 bg-gray-50 rounded-lg shadow-md">
                            <img src="{{ asset('images/student.png') }}" alt="Student" class="w-32 h-32 mb-4">
                            <h3 class="text-xl font-semibold mb-2">Student</h3>
                            <p class="text-center text-gray-700">Account accessing material learning</p>
                        </div>

                        {{-- Instructor Section --}}
                        <div class="flex flex-col items-center p-6 bg-gray-50 rounded-lg shadow-md">
                            <img src="{{ asset('images/instructor.png') }}" alt="Instructor" class="w-32 h-32 mb-4">
                            <h3 class="text-xl font-semibold mb-2">Instructor</h3>
                            <p class="text-center text-gray-700">Maintain material</p>
                        </div>

                        {{-- System Admin Section --}}
                        <div class="flex flex-col items-center p-6 bg-gray-50 rounded-lg shadow-md">
                            <img src="{{ asset('images/admin.png') }}" alt="System Admin" class="w-32 h-32 mb-4">
                            <h3 class="text-xl font-semibold mb-2">System Admin</h3>
                            <p class="text-center text-gray-700">Potails assistent online</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>