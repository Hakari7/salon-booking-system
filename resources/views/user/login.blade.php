<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    {{-- Bootstrap Css --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    {{-- Custom Css --}}
    <link rel="stylesheet" href="css/style.css">
    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>
    <div>
        <div class="d-flex justify-content-center align-items-center vh-100" style="background-color: var(--secondary-color)">
            <div>
                <img src="img/nailSalonLogo.png" class="pe-4" alt="" style="width:350px;">
            </div>
            <form action="{{route('login')}}" method="post" class="p-5 bg-light rounded shadow-lg" style="width: 400px;">
                @csrf
                <h5>Sign In or Sign Up</h5>
                <br>
            <input type="text" class="form-control @error('email')
                is-invalid
            @enderror" name="email"  id="" placeholder="Enter Email">
            @error('email')
                <small class="text-danger">{{$message}}</small>
            @enderror
            <br>
            <input type="password" class="form-control @error('password')
                is-invalid
            @enderror" name="password" id="" placeholder="Enter Password">
            @error('password')
                <small class="text-danger">{{$message}}</small>
            @enderror
            <button class="btn btn-primary w-100 mt-3" type="submit">Enter</button>


            <a href="{{route('socialRedirect','google')}}" class="text-decoration-none"><div class="mt-5 p-2 text-center rounded" style="width:100%; box-shadow:0px 0px 8px var(--other-color);"><img src="img/google.png" alt="" style="width:20px;"> Sign in with Google</div></a>
        </form>
        </div>

    </div>



{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
{{-- jQuery (required by the custom carousel script) --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-3gJwYp5q1f0y7g+6k3k1Qy0k3Yk2k3Yk2k3Yk2k3Yk=" crossorigin="anonymous"></script>

</body>
</html>
