<nav class="overflow-x-auto bg-base-300 px-4 lg:px-8" aria-label="{{ __('Halduse menüü') }}">
    <ul class="menu menu-horizontal flex-nowrap">
        <li><a href="{{ route('admin.dashboard') }}" @class(['menu-active' => request()->routeIs('admin.dashboard')])>{{ __('Ülevaade') }}</a></li>
        <li><a href="{{ route('admin.classes.index') }}" @class(['menu-active' => request()->routeIs('admin.classes.*')])>{{ __('Tunnid') }}</a></li>
        <li><a href="{{ route('admin.instructors.index') }}" @class(['menu-active' => request()->routeIs('admin.instructors.*')])>{{ __('Juhendajad') }}</a></li>
        <li><a href="{{ route('admin.bookings.index') }}" @class(['menu-active' => request()->routeIs('admin.bookings.*')])>{{ __('Broneeringud') }}</a></li>
        <li><a href="{{ route('admin.messages.index') }}" @class(['menu-active' => request()->routeIs('admin.messages.*')])>{{ __('Sõnumid') }}</a></li>
        <li><a href="{{ route('admin.users.index') }}" @class(['menu-active' => request()->routeIs('admin.users.*')])>{{ __('Kasutajad') }}</a></li>
    </ul>
</nav>