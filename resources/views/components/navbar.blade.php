<nav>
    <div class="nav-container">
        {{-- Logo --}}
        <a href="{{ route('home') }}" class="nav-logo">
            <strong>EduConnect</strong>
        </a>
        
        {{-- Navigation Links --}}
        <div class="nav-links">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Home
            </a>
            
            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'active' : '' }}">
                About
            </a>
            
            <a href="{{ route('courses.index') }}"
               class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>
            
            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                Contact
            </a>
        </div>
        
        {{-- Auth Links (placeholder for future labs) --}}
        <div class="nav-auth">
            <a href="#" class="btn btn-primary">Login</a>
        </div>
    </div>
</nav>

<style>
    nav {
        background: #0f172a;
        padding: 1rem 0;
    }

    .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 1rem;
    }
    
    .nav-logo {
        font-size: 1.5rem;
        color: white;
        text-decoration: none;
    }
    
    .nav-links {
        display: flex;
        gap: 1rem;
    }
    
    .nav-links a {
        color: #cbd5f5;
        text-decoration: none;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
    }
    
    .nav-links a.active {
        background: #2563eb;
        color: white;
    }
    
    .nav-auth {
        display: flex;
        gap: 1rem;
    }
    
    @media (max-width: 768px) {
        .nav-container {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>
