<footer>
    <div class="container">
        <div class="footer-content">
            {{-- About Section --}}
            <div class="footer-section">
                <h3>EduConnect</h3>
                <p>
                    Empowering learners worldwide through quality online education.
                </p>
            </div>
            
            {{-- Quick Links --}}
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}">About</a>
                    </li>
                    <li>
                        <a href="{{ route('courses.index') }}">Courses</a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
            
            {{-- Contact Info --}}
            <div class="footer-section">
                <h4>Contact Us</h4>
                <p>Email: info@educonnect.com</p>
                <p>Phone: +84 123 456 789</p>
                <p>Address: Ho Chi Minh City, Vietnam</p>
            </div>
        </div>
        
        {{-- Copyright --}}
        <div class="footer-bottom">
            <p>
                &copy; {{ date('Y') }} EduConnect. All rights reserved.
            </p>
        </div>
    </div>
</footer>

<style>
    footer {
        background: #1F2937;
        color: white;
        padding: 3rem 2rem 1rem;
        margin-top: 4rem;
    }
    
    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .footer-section h3,
    .footer-section h4 {
        color: white;
        margin-bottom: 1rem;
    }
    
    .footer-section ul {
        list-style: none;
        padding: 0;
    }
    
    .footer-section ul li {
        margin-bottom: 0.5rem;
    }
    
    .footer-section a {
        color: #93C5FD;
        text-decoration: none;
    }
    
    .footer-section a:hover {
        text-decoration: underline;
    }
    
    .footer-bottom {
        border-top: 1px solid #374151;
        padding-top: 1rem;
        text-align: center;
        font-size: 0.9rem;
        color: #D1D5DB;
    }
</style>
