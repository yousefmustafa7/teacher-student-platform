<nav class="navbar bg-neutral text-neutral-content shadow-sm">
    <div class="flex-1">
        <a href="{{ route('welcome') }}" class="btn btn-ghost text-xl text-white">EduHub</a>
    </div>
    <div class="flex-none">
        <div class="flex items-center space-x-4">
            @if(!auth()->check() || auth()->user()->isStudent())
                <a href="{{ route('contact') }}" class="btn btn-ghost text-white">Contact</a>
            @endif
            @auth
                @if(auth()->user()->isTeacher())
                    <a href="{{ route('subjects.index') }}" class="btn btn-ghost text-white">My Subjects</a>
                    <a href="{{ route('subjects.create') }}" class="btn btn-ghost text-white">New Subject</a>
                @elseif(auth()->user()->isStudent())
                    <a href="{{ route('subjects.index') }}" class="btn btn-ghost text-white">My Subjects</a>
                    <a href="{{ route('subjects.available') }}" class="btn btn-ghost text-white font-bold">Take a Subject</a>
                @endif
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
                        <div class="w-10 rounded-full">
                            <img alt="User avatar" src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
                        </div>
                    </div>
                    <ul tabindex="0" class="menu menu-sm dropdown-content bg-neutral text-neutral-content rounded-box z-1 mt-3 w-52 p-2 shadow">
                        <li class="text-center mb-2">
                            <span class="text-sm font-semibold">{{ auth()->user()->name }}</span>
                            <span class="block text-xs {{ auth()->user()->isTeacher() ? 'text-blue-400' : 'text-green-400' }}">
                                {{ auth()->user()->isTeacher() ? 'Teacher' : 'Student' }}
                            </span>
                        </li>
                        <li>
                            <a href="{{ route('profile.edit') }}" class="justify-between">
                                Profile
                                <span class="badge">New</span>
                            </a>
                        </li>
                        <li><a href="{{ route('subjects.index') }}">My Subjects</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left hover:bg-neutral-focus">
                                    Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div class="space-x-2">
                    <a href="{{ route('login') }}" class="btn btn-primary">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
