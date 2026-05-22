  <nav class="navbar navbar-expand-lg navbar-custom">
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto fw-semibold">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                        </li>
                    </ul>
                     <!-- Sidebar Search -->
                    <form class="d-flex mb-3" role="search">
                        <input class="form-control me-2" type="search" placeholder="Search projects..." aria-label="Search">
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse show">
                <div class="p-3">
                   

                    <ul class="nav flex-column">

                        <!-- Organization -->
                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" 
                               data-bs-toggle="collapse" href="#organizationMenu" role="button">
                                <span><i class="bi bi-building me-2"></i> Organization</span>
                                <i class="bi bi-caret-down-fill"></i>
                            </a>
                            <div class="collapse" id="organizationMenu">
                                <ul class="nav flex-column ms-3">
                                    <li><a href="{{ route('organization.overview') }}" class="nav-link">Overview</a></li>
                                    <li><a href="{{ route('departments.index') }}" class="nav-link">Departments</a></li>
                                    <li><a href="{{ route('teams.index') }}" class="nav-link">Teams</a></li>
                                    <li><a href="{{ route('roles.index') }}" class="nav-link">Roles</a></li>
                                   


                                </ul>
                            </div>
                        </li>

                        <!-- Projects -->
                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" 
                               data-bs-toggle="collapse" href="#projectsMenu" role="button">
                                <span><i class="bi bi-kanban-fill me-2"></i> Projects</span>
                                <i class="bi bi-caret-down-fill"></i>
                            </a>
                            <div class="collapse" id="projectsMenu">
                                <ul class="nav flex-column ms-3">
                                    <li><a href="{{ route('projects.index') }}" class="nav-link">All Projects</a></li>
                                    <li><a href="{{ route('projects.create') }}" class="nav-link">Create Project</a></li>
                                    @isset($projects)
                                        @foreach($projects as $project)
                                            <li><a href="{{ route('projects.show', $project->id) }}" class="nav-link">{{ $project->name }}</a></li>
                                        @endforeach
                                    @endisset
                                </ul>
                            </div>
                        </li>

                        <!-- Phases -->
                        <li class="nav-item">
                            <a href="{{ route('phases.index') }}" class="nav-link"><i class="bi bi-diagram-3-fill me-2"></i> Phases</a>
                        </li>

                        <!-- Reports -->
                        <li class="nav-item">
                            <a href="{{ route('reports.index') }}" class="nav-link"><i class="bi bi-bar-chart-fill me-2"></i> Reports</a>
                        </li>

                        <!-- Auth -->
                        @auth
                            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-link nav-link"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item"><a href="{{ route('login') }}" class="nav-link"><i class="bi bi-box-arrow-in-right me-2"></i> Login</a></li>
                            <li class="nav-item"><a href="{{ route('register') }}" class="nav-link"><i class="bi bi-pencil-square me-2"></i> Register</a></li>
                        @endauth
                    </ul>
                </div>
            </nav>
