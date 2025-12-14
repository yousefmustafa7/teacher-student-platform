<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Evaluate Solution') }}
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
                                <p class="text-gray-600">Task:</p>
                                <p class="mb-4">{{ $solution->task->name }}</p>
                                <p class="text-gray-600">Description:</p>
                                <p class="mb-4">{{ $solution->task->description }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600">Subject:</p>
                                <p class="mb-4">{{ $solution->task->subject->name }}</p>
                                <p class="text-gray-600">Points:</p>
                                <p class="mb-4">{{ $solution->task->points }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Student's Solution</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600">{{ $solution->content }}</p>
                        </div>
                    </div>

                    <form action="{{ route('solutions.update-evaluation', $solution) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="points" class="block text-sm font-medium text-gray-700">Points</label>
                            <input type="number" name="points" id="points" value="{{ old('points') }}" required
                                min="0" max="{{ $solution->task->points }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <p class="mt-1 text-sm text-gray-500">Maximum points: {{ $solution->task->points }}</p>
                            @error('points')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('tasks.show', $solution->task) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">
                                Cancel
                            </a>
                            <button type="submit" style="background-color: #4CAF50; color: white; font-weight: bold; padding: 10px 20px; border-radius: 4px; border: none; cursor: pointer; font-size: 16px;">
                                Submit Evaluation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 