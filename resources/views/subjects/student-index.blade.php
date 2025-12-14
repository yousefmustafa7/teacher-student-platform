<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Subjects') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($subjects->isEmpty())
                        <p class="text-gray-600">You haven't enrolled in any subjects yet.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($subjects as $subject)
                                <div class="bg-white border rounded-lg shadow-sm p-6">
                                    <h3 class="text-xl font-semibold mb-2">
                                        <a href="{{ route('subjects.show', $subject) }}" class="text-blue-600 hover:text-blue-800">
                                            {{ $subject->name }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 mb-2">{{ $subject->description }}</p>
                                    <div class="text-sm text-gray-500">
                                        <p>Code: {{ $subject->code }}</p>
                                        <p>Credits: {{ $subject->credit_value }}</p>
                                        <p>Teacher: {{ $subject->teacher->name }}</p>
                                    </div>
                                    <form action="{{ route('subjects.leave', $subject) }}" method="POST" class="mt-4" onsubmit="return confirm('Are you sure you want to drop this subject?');">
                                        @csrf
                                        <button type="submit" class="w-full !bg-red-600 hover:!bg-red-700 text-white font-bold py-2 px-4 rounded border-2 border-red-700 shadow-md hover:shadow-lg transition duration-200">
                                            Drop Subject
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 