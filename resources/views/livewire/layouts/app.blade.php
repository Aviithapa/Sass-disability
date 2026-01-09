<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon"
        href="{{ auth()->user()->customer?->getFirstMediaUrl('logo') ?? asset('assets/images/logo.png') }}"
        type="image/x-icon" />
    <link rel="shortcut icon"
        href="{{ auth()->user()->customer?->getFirstMediaUrl('logo') ?? asset('assets/images/logo.png') }}"
        type="image/x-icon" />
    <title>
        {{ auth()->user()->customer?->name ?? config('app.name') }}
    </title>
    @stack('styles')
    @include('livewire.layouts.partials.style')

    @livewireStyles
</head>

<body>

    <!-- loader ends--><!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>

    <div class="page-wrapper compact-wrapper" id="pageWrapper">

        <!-- Page Header Start-->
        @include('livewire.layouts.partials.header')
        <!-- Page Header Ends                              --><!-- Page Body Start-->
        <div class="page-body-wrapper">
            <!-- Page Sidebar Start-->

            @include('livewire.layouts.partials.sidebar')


            <div class="page-body">

                <div class="container">
                    <div class="page-title">
                        <div class="grid grid-cols-12 mx-2 items-center">
                            <div class="col-span-6 sm:col-span-12">
                                <h3>{{ __($title) }} </h3>
                            </div>
                            <div class="col-span-6 sm:col-span-12">
                                {{-- <ol class="breadcrumb flex">
                                    <li class="breadcrumb-item"><a href="index.html">
                                            <svg class="stroke-icon">
                                                <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                            </svg></a></li>
                                    <li class="breadcrumb-item">Dashboard</li>
                                    <li class="breadcrumb-item active">Default </li>
                                </ol> --}}
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Page Sidebar Ends-->
                {{ $slot }}


            </div>

            <!-- footer start-->
            @include('livewire.layouts.partials.footer')

        </div>

    </div>

    @stack('scripts')
    @include('livewire.layouts.partials.script')

    <!-- Livewire Scripts -->
    @livewireScripts
</body>

</html>
