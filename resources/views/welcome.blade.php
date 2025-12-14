<x-app-layout>
    <div class="hero min-h-screen" style="background-image: url('/images/students.jpg'); background-size: cover; background-position: center;">
        <div class="hero-overlay bg-opacity-30"></div>
        <div class="hero-content text-neutral-content text-center">
            <div class="max-w-md">
                <h1 class="mb-5 text-5xl font-bold">Welcome to EduHub</h1>
                <p class="mb-5">
                    A learning management system made to help teachers and students work together in a school setting
                </p>
                @auth
                    <a href="{{ route('subjects.index') }}" class="btn btn-primary">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Get Started</a>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
