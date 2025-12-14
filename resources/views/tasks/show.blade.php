<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $task->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Task Details</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-600">Description:</p>
                                <p class="mb-4">{{ $task->description }}</p>
                                <p class="text-gray-600">Points:</p>
                                <p class="mb-4">{{ $task->points }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Subject:</p>
                                <p class="mb-4">{{ $task->subject->name }}</p>
                                <p class="text-gray-600">Created:</p>
                                <p class="mb-4">{{ $task->created_at->format('Y-m-d H:i') }}</p>
                                @if(auth()->user()->isTeacher() && auth()->user()->id === $task->subject->teacher_id)
                                    @php
                                        $totalSolutions = $task->solutions->count();
                                        $evaluatedSolutions = $task->solutions->whereNotNull('evaluated_at')->count();
                                    @endphp
                                    <p class="text-gray-600">Solution Statistics:</p>
                                    <p class="mb-4">
                                        <span class="font-medium">Total Submissions:</span> {{ $totalSolutions }}<br>
                                        <span class="font-medium">Evaluated:</span> {{ $evaluatedSolutions }}<br>
                                        <span class="font-medium">Pending Evaluation:</span> {{ $totalSolutions - $evaluatedSolutions }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(auth()->user()->isTeacher() && auth()->user()->id === $task->subject->teacher_id)
                        <div class="mb-6">
                            <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                                Edit Task
                            </a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure you want to delete this task?')">
                                    Delete Task
                                </button>
                            </form>
                        </div>
                    @endif

                    @if(auth()->user()->isStudent())
                        <div class="mb-6">
                            @php
                                $userSolutions = $task->solutions()->where('user_id', auth()->id())->get();
                                $latestSolution = $userSolutions->sortByDesc('created_at')->first();
                            @endphp

                            @if($userSolutions->isNotEmpty())
                                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                                    <strong class="font-bold">Your Submissions</strong>
                                    <div class="mt-2">
                                        @foreach($userSolutions->sortByDesc('created_at') as $solution)
                                            <div class="mb-2">
                                                <span class="block sm:inline">Submitted on {{ $solution->created_at->format('Y-m-d H:i') }}</span>
                                                @if($solution->isEvaluated())
                                                    <span class="block sm:inline">Points: {{ $solution->points }}/{{ $task->points }}</span>
                                                @else
                                                    <span class="text-yellow-600">Pending evaluation</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <a href="{{ route('solutions.create', $task) }}" class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                Submit New Solution
                            </a>
                        </div>
                    @endif

                    <div>
                        <h3 class="text-lg font-semibold mb-2">Solutions</h3>
                        @if($task->solutions->isEmpty())
                            <p class="text-gray-600">No solutions submitted yet.</p>
                        @else
                            <div class="space-y-4">
                                @foreach($task->solutions as $solution)
                                    <div class="bg-white border rounded-lg shadow-sm p-4">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <p class="font-semibold">{{ $solution->student->name }}</p>
                                                <p class="text-sm text-gray-500">{{ $solution->created_at->format('Y-m-d H:i') }}</p>
                                            </div>
                                            @if($solution->isEvaluated())
                                                <div class="text-right">
                                                    <p class="font-semibold">Points: {{ $solution->points }}/{{ $task->points }}</p>
                                                    <p class="text-sm text-gray-500">Evaluated: {{ $solution->evaluated_at->format('Y-m-d H:i') }}</p>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                            <p class="text-gray-600">{{ $solution->content }}</p>
                                        </div>
                                        @if(auth()->user()->isTeacher() && auth()->user()->id === $task->subject->teacher_id && !$solution->isEvaluated())
                                            <div class="mt-4">
                                                <a href="{{ route('solutions.evaluate', $solution) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                                    Evaluate Solution
                                                </a>
                                            </div>
                                        @endif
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