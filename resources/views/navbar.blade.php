<nav id="dynavbar" class="navbar navbar-light fixed-top" style="z-index: 999;">
    <div class="container-fluid">
        <span class="navbar-text">
            Hello, {{ Auth::user()->name }}
        </span>
        <a href="{{ route('logout') }}" class="btn btn-secondary ml-auto">Logout</a>
    </div>
</nav>

<style>
    #dynavbar {
        background-color: #33d1ff !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 0 0 10px 10px;
        padding: 5px 10px;
    }

    #dynavbar .navbar-text {
        font-size: 18px;
        font-weight: bold;
        color: white;
    }

    #dynavbar .btn-secondary {
        background-color: #ffffff !important;
        color: blue !important;
        border: 1px solid blue !important;
    }

    #dynavbar .btn-secondary:hover {
        background-color: blue !important;
        color: white !important;
    }
</style>
