<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $subject->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Subject Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600">Description:</p>
                                <p class="mb-4">{{ $subject->description }}</p>
                                <p class="text-gray-600">Code:</p>
                                <p class="mb-4">{{ $subject->code }}</p>
                                <p class="text-gray-600">Credit Value:</p>
                                <p class="mb-4">{{ $subject->credit_value }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Created:</p>
                                <p class="mb-4">{{ $subject->created_at->format('Y-m-d H:i') }}</p>
                                <p class="text-gray-600">Last Updated:</p>
                                <p class="mb-4">{{ $subject->updated_at->format('Y-m-d H:i') }}</p>
                                <p class="text-gray-600">Number of Students:</p>
                                <p class="mb-4">{{ $subject->students->count() }}</p>
                            </div>
                        </div>
                    </div>

                    @if(auth()->user()->isTeacher() && auth()->user()->id === $subject->teacher_id)
                        <div class="mb-6 flex items-center space-x-4">
                            <a href="{{ route('subjects.edit', $subject) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Edit Subject
                            </a>
                            <form action="{{ route('subjects.destroy', $subject) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-800 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200" onclick="return confirm('Are you sure you want to delete this subject?')">
                                    <span class="font-bold">Delete Subject</span>
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Tasks</h3>
                        @if(auth()->user()->isTeacher() && auth()->user()->id === $subject->teacher_id)
                            <a href="{{ route('tasks.create', $subject) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                                Create New Task
                            </a>
                        @endif

                        @if($subject->tasks->isEmpty())
                            <p class="text-gray-600">No tasks available for this subject.</p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($subject->tasks as $task)
                                    <div class="bg-white border rounded-lg shadow-sm p-4">
                                        <div class="flex justify-between items-center">
                                            <h4 class="text-lg font-semibold">
                                                <a href="{{ route('tasks.show', $task) }}" class="text-blue-600 hover:text-blue-800">
                                                    {{ $task->name }}
                                                </a>
                                            </h4>
                                            <span class="text-sm font-medium text-gray-600">{{ $task->points }} points</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-2">Enrolled Students</h3>
                        @if($subject->students->isEmpty())
                            <p class="text-gray-600">No students enrolled in this subject.</p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($subject->students as $student)
                                    <div class="bg-white border rounded-lg shadow-sm p-4">
                                        <p class="font-semibold">{{ $student->name }}</p>
                                        <p class="text-gray-600">{{ $student->email }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 