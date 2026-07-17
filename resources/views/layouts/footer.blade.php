<!-- Main Footer -->
<footer class="main-footer">
    <div class="float-right d-none d-sm-inline">
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
    <strong>Copyright &copy; 2024 <a href="#">MyHouseCare</a>.</strong> All rights reserved.
</footer>