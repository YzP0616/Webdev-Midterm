<nav class="navbar navbar-expand-sm bg-body-tertiary border-bottom">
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
                <ul class="navbar-nav ms-auto align-items-sm-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>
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
                    <li class="nav-item dropdown theme-switcher ms-sm-2">
                        <button
                            class="btn btn-link nav-link dropdown-toggle d-flex align-items-center gap-1 theme-switcher-btn"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Toggle theme (System)">
                            <i class="bi bi-circle-half theme-icon-active"></i>
                            <span class="theme-label-active d-sm-none">System</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-sm-end">
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-bs-theme-value="light" aria-pressed="false">
                                    <i class="bi bi-sun-fill"></i>
                                    <span>Light</span>
                                    <i class="bi bi-check2 ms-auto theme-check-icon invisible"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-bs-theme-value="dark" aria-pressed="false">
                                    <i class="bi bi-moon-stars-fill"></i>
                                    <span>Dark</span>
                                    <i class="bi bi-check2 ms-auto theme-check-icon invisible"></i>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-bs-theme-value="auto" aria-pressed="false">
                                    <i class="bi bi-circle-half"></i>
                                    <span>System</span>
                                    <i class="bi bi-check2 ms-auto theme-check-icon invisible"></i>
                                </button>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
