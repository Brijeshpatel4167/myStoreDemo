<nav class="navbar navbar-dark bg-dark">

    <div class="container-fluid">

        <a class="navbar-brand" href="#">MyStore Admin</a>

        <div>

            <form method="POST" action="{{route('logout')}}">
                @csrf
                <button class="btn btn-danger">Logout</button>
            </form>

        </div>

    </div>

</nav>