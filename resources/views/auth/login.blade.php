<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container" style="max-width: 420px; margin-top: 100px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="text-center mb-4">Login Admin / Petugas</h4>

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            Verifikasi: berapa hasil <strong id="captchaQuestion">{{ $captcha }}</strong> ?
                        </label>
                        <div class="input-group has-validation">
                            <input type="text" name="captcha" inputmode="numeric" autocomplete="off"
                                   class="form-control @error('captcha') is-invalid @enderror" required>
                            <button type="button" id="refreshCaptcha" class="btn btn-outline-secondary" title="Ganti soal">
                                <i class="bi bi-arrow-repeat"></i>
                            </button>
                            @error('captcha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(function () {
            // jQuery (AJAX): ganti soal captcha tanpa reload halaman
            $('#refreshCaptcha').on('click', function () {
                $.getJSON('{{ route('public.captcha') }}', function (data) {
                    $('#captchaQuestion').text(data.question);
                    $('input[name=captcha]').val('').focus();
                });
            });
        });
    </script>
</body>
</html>