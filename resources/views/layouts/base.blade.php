<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Kas UKM') - Kas UKM</title>
<link rel="stylesheet" href="{{ asset('assets/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/app.css') }}">
</head>
<body>
@yield('body')
<script src="{{ asset('assets/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/lucide.min.js') }}"></script>
<script>
lucide.createIcons();
@if (session('success'))
Swal.fire({icon: 'success', text: {{ Js::from(session('success')) }}});
@endif
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
    e.preventDefault();
    Swal.fire({icon: 'warning', text: f.dataset.confirm, showCancelButton: true, confirmButtonText: 'Ya', cancelButtonText: 'Batal'})
        .then(r => r.isConfirmed && f.submit());
}));
</script>
@stack('scripts')
</body>
</html>
