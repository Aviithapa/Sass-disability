<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon" />
    <link rel="shortcut icon" href="../assets/images/favicon.png" type="image/x-icon" />
    <title>
        {{ config('app.name') }}
    </title>
    @stack('styles')
    @include('livewire.layouts.partials.style')

    @livewireStyles
</head>

<body>

    <!-- loader ends--><!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>

    <div class="page-wrapper compact-wrapper" id="pageWrapper">

        <div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenter1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="modal-toggle-wrapper">
                            <ul class="modal-img">
                                <li> <img src="../assets/images/gif/danger.gif" alt="error"></li>
                            </ul>
                            <h4 class="text-center pb-2">Ohh! Something went wrong!</h4>
                            <p class="text-center c-light">Attackers on malicious activity may trick you into doing
                                something
                                Dangerous like installing software or revealing your personal Information.</p>
                            <button class="btn btn-secondary flex m-auto" type="button"
                                data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
