<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon" />
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon" />
    <title>
        {{ __('Disability Management System') }}
    </title>
    @stack('styles')
    @include('portal.layout.style')
</head>

<body>
    <div class="col-span-12 p-0">
        <div class="flex justify-end items-center p-4">
            <div class="flex gap-2 text-sm bg-gray-100 rounded-full p-1 shadow-sm">
                <!-- English -->
                <a href="{{ route('lang.switch', 'en') }}"
                    class="px-4 py-1 rounded-full font-medium transition-colors duration-200
                            {{ app()->getLocale() === 'en' ? 'bg-primary text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-200' }}">
                    EN
                </a>

                <!-- Nepali -->
                <a href="{{ route('lang.switch', 'np') }}"
                    class="px-4 py-1 rounded-full font-medium transition-colors duration-200
                            {{ app()->getLocale() === 'np' ? 'bg-primary text-white shadow' : 'bg-white text-primary hover:bg-gray-200' }}">
                    नेपाली
                </a>
            </div>
        </div>

    </div>

    @yield('content')

    @stack('scripts')
    @include('portal.layout.script')

</body>

</html>
