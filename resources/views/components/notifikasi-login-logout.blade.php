{{-- Notifikasi sukses login/logout --}}
@if (session('create_success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('create_success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        });
    </script>
@endif


{{-- Error validasi form login --}}
{{-- @if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let messages = `{!! implode('<br>', $errors->all()) !!}`;
            Swal.fire({
                icon: 'error',
                title: 'Gagal Login',
                html: messages,
                confirmButtonColor: '#d33'
            });
        });
    </script>
@endif --}}



{{-- @if (session('create_success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('create_success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        });
    </script>
@endif --}}
