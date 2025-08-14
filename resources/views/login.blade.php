<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Food Supply Monitoring System</title>
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <link rel="stylesheet" href="{{ url('css/dashboard.css') }}">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link rel="stylesheet" href="{{ url('css/toastr.min.css') }}">
    <script src="{{ url('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ url('js/toastr.min.js') }}"></script>
</head>
<style>
    .captcha-box canvas {
        border: 1px solid #ced4da;
        background-color: #f8f9fa;
        cursor: default;
        padding: 5px;
        font-weight: bold;
        font-family: monospace;
    }



    #refreshCaptchaBtn:hover {
        background-color: #f1f1f1;
    }
</style>

<body>
    <div class="container-fluid">
        <div class="row h-100">
            <!-- Left Section -->
            <div class="col-md-6 left-section">
                <div class="bg-white rounded d-flex justify-content-around align-items-center header-container">

                    @if (!empty($site) && $site->loginsitelogo)
                        <img src="{{ asset('storage/' . $site->loginsitelogo) }}" alt="Gov Logo" class="snp-snpblack" />
                    @else
                        <img src="{{ url('imgs/snpblack.png') }}" alt="Gov Logo" class="snp-snpblack" />
                    @endif

                    <img src="{{ url('imgs/logo-symbol.png') }}" alt="Gov Logo" class="snp-assam-german-cooperation" />
                    <img src="{{ url('imgs/german-cooperation.png') }}" alt="Gov Logo" class="snp-assam-login" />
                    <img src="{{ url('imgs/giz.png') }}" alt="Gov Logo" class="snp-assam-giz" />
                </div>
                <img src="{{ url('imgs/fsms.png') }}" alt="FSMS Logo" class="mb-4" style="width: 60%;" />
                @if (isset($site))
                    <p class="Office-commisionrate m-0">
                        {{ $site->address }}
                    </p>
                @endif
            </div>

            <!-- Right Section -->
            <div class="col-md-6 right-section">
                <div class="login-box">
                    <div class="text-center mb-4">
                        <img src="{{ url('imgs/icds_logo_light.png') }}" style="width: 120px;" />
                    </div>
                    @if ($errors->any())
                        <div>
                            <script>
                                toastr.error("{{ $errors->first() }}");
                            </script>
                        </div>
                    @endif
                    <!-- ...rest of your HTML... -->

                    <form id="loginForm" action="{{ route('sign.in') }}" method="POST">
                        @csrf
                        <label class="mt-3 mb-2">Login Id (User)</label>
                        <input type="text" class="form-control" name="email" placeholder="Enter your User ID"
                            required />

                        <label class="mb-2">Password</label>
                        <input type="password" class="form-control" name="password" id="password"
                            placeholder="Enter your Password" required />

                        <!-- NEW SIMPLE CAPTCHA ONLY -->
                        <div class="mb-3 mt-3">
                            <label class="form-label fw-semibold">Captcha</label>
                            <div class="captcha-box d-flex align-items-center mb-2">
                                <canvas id="captchaCanvas" width="150" height="45"
                                    class="rounded shadow-sm"></canvas>
                                <button type="button" id="refreshCaptchaBtn"
                                    class="btn btn-outline-secondary btn-sm ms-2" title="Refresh Captcha">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <input type="text" name="captcha" id="captchaInput" class="form-control"
                                placeholder="Enter captcha here" required>
                            <div id="captchaMessage" class="mt-2 text-danger small"></div>
                        </div>


                        <div class="d-flex justify-content-center">
                            <button type="submit" class="text-decoration-none sign-in mt-2">Sign in</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

</body>
<script>
    // document.getElementById('reload').addEventListener('click', function() {
    //     fetch('/reload-captcha')
    //         .then(res => res.json())
    //         .then(data => {
    //             document.querySelector('span').innerHTML = data.captcha;
    //         });
    // });

    // document.getElementById('reload').addEventListener('click', function () {
    //     fetch('/refresh-captcha')
    //         .then(res => res.json())
    //         .then(data => {
    //             document.querySelector('span').innerHTML = data.captcha;
    //         });
    // });
</script>
<script>
    // $(document).ready(function() {
    //     toastr.options = {
    //         "closeButton": true,
    //         "progressBar": true,
    //         "positionClass": "toast-center-center",
    //         "timeOut": "8000"
    //     };
    // });
</script>
<script>
    $(document).ready(function() {
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('info'))
            toastr.info("{{ session('info') }}");
        @endif

        @if (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif


    });
</script>
<script>
    let generatedCaptcha = '';

    function generateCaptcha() {
        const canvas = document.getElementById('captchaCanvas');
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        generatedCaptcha = Math.random().toString(36).substring(2, 8).toUpperCase();
        ctx.font = '24px Arial';
        ctx.fillStyle = '#333';
        ctx.fillText(generatedCaptcha, 20, 30);
    }

    document.getElementById('refreshCaptchaBtn').addEventListener('click', generateCaptcha);

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const userInput = document.getElementById('captchaInput').value.trim().toUpperCase();
        const messageDiv = document.getElementById('captchaMessage');

        if (userInput !== generatedCaptcha) {
            e.preventDefault();
            messageDiv.textContent = '❌ Captcha does not match!';
            messageDiv.classList.remove('text-success');
            messageDiv.classList.add('text-danger');
            generateCaptcha();
        } else {
            messageDiv.textContent = '';
        }
    });

    window.onload = generateCaptcha;
</script>



</html>
