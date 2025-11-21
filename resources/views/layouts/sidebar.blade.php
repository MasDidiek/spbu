<aside :class="sidebarOpen ? 'block' : 'hidden'"
       class="w-64 bg-gray-800 text-white min-h-screen flex flex-col md:block z-50">
        <div class="p-4 text-xl font-bold flex justify-between items-center">
              <!-- Logo -->
                 
            {{-- Logo --}}
            {{-- <div class="flex items-center justify-center p-4 border-b border-gray-700">
                <a href="{{ route('dashboard') }}">
                    <x-application-logo class="h-9 w-auto text-white" />
                </a>
              
            </div> --}}
                     MyApp
             

              <button class="md:hidden" @click="sidebarOpen = false">
                    <!-- X icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                
        </div>

        <nav class="mt-6 flex flex-col space-y-2 pl-4">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6"></path>
                </svg>
                {{ __('Dashboard') }}
            </x-nav-link>

            <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5.121 17.804A12.073 12.073 0 0112 15c2.95 0 5.655 1.06 7.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                {{ __('Users') }}
            </x-nav-link>

            <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 13V7a2 2 0 00-2-2h-6l-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2z"></path>
                </svg>
                {{ __('Products') }}
            </x-nav-link>

            <x-nav-link :href="route('category.index')" :active="request()->routeIs('category.*')">
                <svg class="w-5 h-5 mr-2 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                {{ __('Category') }}
            </x-nav-link>
        </nav>


    </aside>
