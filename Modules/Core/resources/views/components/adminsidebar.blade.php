<div
  class="flex flex-col w-64 h-screen px-4 py-8 bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700">
  <h2 class="text-3xl font-semibold text-center text-gray-800 dark:text-white">Admin</h2>

  <div class="flex flex-col justify-between flex-1 mt-6">
    <nav>
      @foreach ($menus as $menu)
        @if ($menu->permission_name && !auth()->user()->can($menu->permission_name))
          @continue
        @endif

        <div class="relative group">
          @if ($menu->children->isNotEmpty())
            <div x-data="{ open: false }">
              <button @click="open = !open"
                class="flex items-center justify-between w-full px-4 py-2 mt-2 text-gray-600 transition-colors duration-200 transform rounded-md dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-700 dark:hover:text-gray-200">
                <span class="flex items-center">
                  @if ($menu->icon)
                    <i class="{{ $menu->icon }} w-5 h-5"></i>
                  @endif
                  <span class="mx-4 font-medium">{{ $menu->title }}</span>
                </span>
                <svg class="w-4 h-4 transition-transform transform" :class="{ 'rotate-180': open }"
                  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div x-show="open" class="mt-2 space-y-1 pl-11" style="display: none;">
                @foreach ($menu->children as $child)
                  @if ($child->permission_name && !auth()->user()->can($child->permission_name))
                    @continue
                  @endif
                  <a class="block px-4 py-2 text-sm text-gray-500 transition-colors duration-200 transform rounded-md dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"
                    href="{{ $child->url ? url($child->url) : ($child->route ? route($child->route) : '#') }}">
                    {{ $child->title }}
                  </a>
                @endforeach
              </div>
            </div>
          @else
            <a class="flex items-center px-4 py-2 mt-2 text-gray-600 transition-colors duration-200 transform rounded-md dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 hover:text-gray-700 dark:hover:text-gray-200"
              href="{{ $menu->url ? url($menu->url) : ($menu->route ? route($menu->route) : '#') }}">
              @if ($menu->icon)
                <i class="{{ $menu->icon }} w-5 h-5"></i>
              @endif
              <span class="mx-4 font-medium">{{ $menu->title }}</span>
            </a>
          @endif
        </div>
      @endforeach
    </nav>

    <div class="flex items-center px-4 -mx-2">
      <!-- User Profile Link or Logout -->
      <form method="POST" action="{{ route('logout') }}" class="w-full">
        @csrf
        <button type="submit"
          class="flex items-center justify-center w-full px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">
          Logout
        </button>
      </form>
    </div>
  </div>
</div>