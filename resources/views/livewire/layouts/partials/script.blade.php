<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<!-- feather icon js-->
<script src="{{ asset('assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- scrollbar js-->
<script src="{{ asset('assets/js/scrollbar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>
<!-- Sidebar jquery-->
<script src="{{ asset('assets/js/config.js') }}"></script>
<script src="{{ asset('assets/js/modalpage/custom-modal.js') }}"></script>
<!-- Plugins JS start-->
<script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>

<!-- tooltip JS Ends-->
<script src="{{ asset('assets/js/tooltip-init.js') }}"></script>

<script src="{{ asset('assets/js/script.js') }}"></script>
<script src="{{ asset('assets/js/password-toggle.js') }}"></script>

<script src="{{ asset('assets/js/sweetalert2/sweetalert2.js') }}"></script>

<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 10000,
        timerProgressBar: true,
        customClass: {
            title: 'swal2-title-custom', // class for the title text
        },
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    document.addEventListener('livewire:init', () => {
        Livewire.on('alert', ({
            status,
            message
        }) => {
            Toast.fire({
                icon: status, // 'success', 'error', 'info', 'warning'
                title: message
            });
        });
        Livewire.on('confirm-delete', ({
            id,
            message = 'Deleted item can\'t be recovered.'
        }) => {
            Swal.fire({
                title: 'Are you sure?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value) {
                    Livewire.dispatch('item-destroy', {
                        id: id
                    })
                }
            })
        })
    });
</script>

<style>
    .swal2-title-custom {
        font-size: 12px;
        font-weight: 500;
    }
</style>

@foreach (['success', 'error'] as $flashType)
    @if (session($flashType))
        <script>
            document.addEventListener('DOMContentLoaded', () => Toast.fire({
                icon: @json($flashType),
                title: @json(session($flashType))
            }));
        </script>
    @endif
@endforeach
