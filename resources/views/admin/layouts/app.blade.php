<!DOCTYPE html>
<html>

<head>

    <title>MyStore Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    @include('admin.layouts.navbar')

    <div class="container-fluid">

        <div class="row">

            @include('admin.layouts.sidebar')

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>