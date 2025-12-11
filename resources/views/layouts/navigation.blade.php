<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-lg font-semibold">
                    The Orchid
                </a>


                @auth
                    <div class="flex items-center gap-4 text-sm">
                        <a href="{{ route('rooms.index') }}"
                           class="{{ request()->routeIs('rooms.*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                            Habitaciones
                        </a>

                        <a href="{{ route('room-types.index') }}"
                           class="{{ request()->routeIs('room-types.*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                            Tipos de habitación
                        </a>

                        <a href="{{ route('customers.index') }}"
                           class="{{ request()->routeIs('customers.*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                            Clientes
                        </a>

                        <a href="{{ route('reservations.index') }}"
                           class="{{ request()->routeIs('reservations.*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                            Reservas
                        </a>

                        <a href="{{ route('services.index') }}"
                           class="{{ request()->routeIs('services.*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                            Servicios
                        </a>

                        <a href="{{ route('invoices.index') }}"
                           class="{{ request()->routeIs('invoices.*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                            Facturas
                        </a>


                        <span class="text-gray-400 mx-2">|</span>

                        <a href="{{ route('client.reservations') }}"
                           class="{{ request()->routeIs('client.reservations*') ? 'font-semibold text-green-600' : 'text-gray-700' }}">
                            Mis reservas
                        </a>

                        <a href="{{ route('client.invoices') }}"
                           class="{{ request()->routeIs('client.invoices*') ? 'font-semibold text-green-600' : 'text-gray-700' }}">
                            Mis facturas
                        </a>
                    </div>
                @endauth
            </div>


            <div class="flex items-center gap-3">
                @auth
                    <span class="text-sm text-gray-700">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-sm text-red-600 hover:underline">
                            Cerrar sesión
                        </button>
                    </form>
                @else

                    <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:underline">
                        Iniciar sesión
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-sm text-gray-700 hover:underline">
                            Registrarse
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>
