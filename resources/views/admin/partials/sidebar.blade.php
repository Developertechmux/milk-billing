<nav class="fixed top-0 z-50 w-full h-16 bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    <div class="px-3
    py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar"
                    type="button"
                    class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                        </path>
                    </svg>
                </button>
                <a href="https://flowbite.com" class="flex ms-2 md:me-24">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-8 me-3" alt="FlowBite Logo" />
                    <span
                        class="self-center text-xl font-semibold sm:text-2xl whitespace-nowrap dark:text-white">Flowbite</span>
                </a>
            </div>
            <div class="flex items-center">
                <div class="flex items-center ms-3">
                    <div>
                        <a href="#" class="text-white text-2xl"><i class="fa-solid fa-gear"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<aside id="logo-sidebar"
    class="fixed top-16 left-0 z-40 w-64 h-[calc(100%-4rem)] bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700"
    aria-label="Sidebar">
    <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-gray-800">
        <ul class="space-y-2 font-medium">
            <li>
                <a href="#"
                    class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                    <svg class="w-5 h-5 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                        <path
                            d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                        <path
                            d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                    </svg>
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>
            <li x-data="{ open: false }">
                <a href="{{ route('admin.customers.index') }}"
                    class="w-full flex items-center gap-3    p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-all group">

                    <i
                        class="fas fa-users text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white w-5"></i>
                    Customers

                </a>
            </li>
            <li x-data="{ open: false }">
                <a href="{{ route('admin.deliveries.index') }}"
                    class="w-full flex items-center gap-3 p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-all group">
                    <i
                        class="fas fa-cow text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white w-5"></i>Milk
                    Deliveries
                </a>
            </li>

            <li>
                <a
                    class="w-full flex items-center gap-3 p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-all group">
                    <i
                        class="fas fa-users-cog text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white w-5"></i>
                    Users
                </a>
            </li>

            <li x-data="{ open: false }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 transition-all group">
                    <div class="flex items-center">
                        <i
                            class="fas fa-file-invoice-dollar text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white w-5"></i>
                        <span class="ms-3">Milk Billing</span>
                    </div>
                    <svg :class="{ 'rotate-180': open }" class="w-4 h-4 transition-transform transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <ul x-show="open" x-transition.duration.300ms x-cloak
                    class="ml-8 mt-2 space-y-1 text-sm text-gray-700 dark:text-gray-300">
                    <li>
                        <a href="{{route('admin.bills.index')}}"
                            class="block px-3 py-1 rounded hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                            <i class="fa fa-file-invoice me-2 w-4"></i>Bills
                        </a>
                    </li>
                </ul>
            </li>


            <li>
                <a href="{{ route('admin.payments.index') }}"
                    class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                    <i
                        class="fas fa-credit-card text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white w-5"></i>
                    <span class="flex-1 ms-3 whitespace-nowrap">Payments</span>
                </a>
            </li>

            <li>
                <a href="#"
                    class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                    <i
                        class="fas fa-sign-out-alt text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white w-5"></i>
                    <span class="flex-1 ms-3 whitespace-nowrap">Log Out</span>
                </a>
            </li>

        </ul>
    </div>
</aside>
