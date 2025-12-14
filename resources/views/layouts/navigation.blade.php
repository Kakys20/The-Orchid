<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            
            <div class="flex items-center gap-8">
                <span class="text-lg font-semibold text-gray-900 cursor-default">
                        The Orchid
                </span>


                
                <div class="flex items-center gap-4 text-sm">

                    @auth
                        @if (auth()->user()->role === 'admin')
                            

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

                        @elseif (auth()->user()->role === 'client')
                            <a href="{{ route('client.reservations') }}"
                               class="{{ request()->routeIs('client.reservations*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                                Mis reservas
                            </a>

                            <a href="{{ route('client.reservations.create') }}"
                               class="{{ request()->routeIs('client.reservations.create') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                                Nueva reserva
                            </a>

                            <a href="{{ route('client.invoices') }}"
                               class="{{ request()->routeIs('client.invoices*') ? 'font-semibold text-blue-600' : 'text-gray-700' }}">
                                Mis facturas
                            </a>
                        @endif
                    @endauth

                    @guest
                        <a href="{{ route('login') }}" class="text-gray-700 hover:underline">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="text-gray-700 hover:underline">
                            Register
                        </a>
                    @endguest

                </div>
            </div>

            
            <div class="flex items-center gap-3">
                @auth
                    <span class="text-sm text-gray-700">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-600 hover:underline">
                            Cerrar sesión
                        </button>
                    </form>
                @endauth
            </div>

        </div>
    </div>
</nav>
