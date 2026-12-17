<nav class="navbar navbar-expand-sm navbar-light bg-light border-bottom">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="{{ route('blogs.index') }}">
            MyBlog
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1"
            id="navbarNav"
            aria-labelledby="navbarNavLabel">

            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="navbarNavLabel">
                    Menu
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close">
                </button>
            </div>

            <div class="offcanvas-body">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.list', 'users.*', 'blogusers') ? 'active fw-semibold' : '' }}" href="{{ route('user.list') }}">
                            Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blogs.index', 'blogs.show', 'blogs.edit', 'bloguser.list') ? 'active fw-semibold' : '' }}" href="{{ route('blogs.index') }}">
                            Blogs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blogs.create') ? 'active fw-semibold' : '' }}" href="{{ route('blogs.create') }}">
                            New Blog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('trash.*') ? 'active fw-semibold' : '' }}" href="{{ route('trash.index') }}">
                            Trash
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
