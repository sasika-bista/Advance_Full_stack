
<nav class="bg-[#C8B6FF] relative w-full flex flex-row justify-between items-center px-10 py-5 rounded-b-2xl">
    <a href="{{ url('/') }}" class="font-bold text-[20px] text-[#5B21B6]">
        Training Institute
    </a>

    <div class="relative">

        <!-- Hamburger menu -->
        <div onclick="toggleMenu()" class="flex md:hidden flex-col gap-1 w-5 cursor-pointer">
            <div class="border-2"></div>
            <div class="border-2"></div>
            <div class="border-2"></div>
        </div>

        <!-- Dropdown menu -->
        <div id="dropdown"
            class="hidden md:hidden absolute flex-col justify-between right-0 top-8 border-2 w-35 h-45 rounded-lg bg-[#E7C6FF] p-3">

            @guest
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                    class="font-medium text-lg hover:text-[#FFD6FF] {{ request()->routeIs('students.*') ? 'text-white underline' : 'text-[#711479]' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                    class="font-medium text-lg hover:text-[#FFD6FF] {{ request()->routeIs('courses.*') ? 'text-white underline' : 'text-[#711479]' }}">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[#C8B6FF] bg-[#5B21B6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer">Log Out</button>
                </form>
            @endauth

        </div>
    </div>

    <div class=" hidden md:flex items-center gap-5 ">
        @guest
            <a href="{{ route('register') }}"
                class="{{ request()->routeIs('register') ? 'active' : '' }}">
                Register
            </a>

            <a href="{{ route('login') }}"
                class="{{ request()->routeIs('login') ? 'active' : '' }}">
                Login
            </a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}"
                class="font-medium text-lg hover:text-[#FFD6FF] {{ request()->routeIs('students.*') ? 'text-white underline' : 'text-[#711479]' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
                class="font-medium text-lg hover:text-[#FFD6FF] {{ request()->routeIs('courses.*') ? 'text-white underline' : 'text-[#711479]'}}">
                Courses
            </a>

            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf

                <button type="submit" class="text-[#C8B6FF] bg-[#5B21B6] flex items-center border-2 border-[#A78BFA] px-5 py-1 rounded-lg hover:bg-[#4C1D95] hover:text-white cursor-pointer" >Log Out</button>
            </form>
        @endauth
    </div>
    
</nav>
<script>
    function toggleMenu() {
        const menu = document.getElementById('dropdown');

        menu.classList.toggle('hidden');
        menu.classList.toggle('flex');
    }
</script>

