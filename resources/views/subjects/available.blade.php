<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Available Subjects') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif
                    
                    @if($availableSubjects->isEmpty())
                        <p class="text-gray-600">No available subjects to enroll in.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($availableSubjects as $subject)
                                <div class="bg-white border rounded-lg shadow-sm p-6 relative group">
                                    <h3 class="text-xl font-semibold mb-2">
                                        {{ $subject->name }}
                                    </h3>
                                    <p class="text-gray-600 mb-2">{{ $subject->description }}</p>
                                    <div class="text-sm text-gray-500 mb-4">
                                        <p>Code: {{ $subject->code }}</p>
                                        <p>Credits: {{ $subject->credit_value }}</p>
                                        <p>Teacher: {{ $subject->teacher->name }}</p>
                                    </div>
                                    
                                    <!-- SUPER BRIGHT ENROLLMENT BUTTON -->
                                    <div class="mt-4 border-t-2 border-yellow-400 pt-4">
                                        <form action="{{ route('subjects.enroll', $subject) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-black font-bold py-3 px-4 rounded-lg text-center flex items-center justify-center text-lg shadow-lg transform transition hover:scale-105">
                                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                                CLICK HERE TO ENROLL!
                                            </button>
                                        </form>
                                    </div>
                                    
                                    <div class="mt-2 text-center">
                                        <a href="{{ route('subjects.show', $subject) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                            View Details →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6">
                        <a href="{{ route('subjects.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to My Subjects
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 