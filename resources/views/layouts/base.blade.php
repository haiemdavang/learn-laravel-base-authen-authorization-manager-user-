<!-- filepath: /home/haidev/Desktop/lavarel/RoleAuthProject/resources/views/layouts/base.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    
    @stack('styles')
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            timeOut: 3000,
            positionClass: "toast-bottom-right",
        };
    </script>
</head>
<body>
    @yield('body')

    @if (session('error') || session('success') || session('warning') || session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof toastr === 'undefined') {
                return;
            }

            @if (session('success'))
                toastr.success(@json(session('success')));
            @endif

            @if (session('error'))
                toastr.error(@json(session('error')));
            @endif

            @if (session('warning'))
                toastr.warning(@json(session('warning')));
            @endif

            @if (session('info'))
                toastr.info(@json(session('info')));
            @endif
        });
    </script>
    @endif

    @stack('scripts')
</body>
</html>