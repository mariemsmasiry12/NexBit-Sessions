
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EDUVANCE - Learn without limits. Grow without boundaries.">
    <title>EDUVANCE | Learn Beyond Limits</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<header class="navbar">
    <a href="#" class="logo">EDU<span>VANCE</span><i>.</i></a>

    <nav class="nav-links">
        <a href="#home" class="active">Home</a>
        <a href="#categories">Categories</a>
        <a href="#courses">Courses</a>
        <a href="#about">About Us</a>
    </nav>

    <div class="nav-actions">
        <a href="#" class="login-link">Log in</a>
        <a href="#" class="btn btn-small">Get Started <span>↗</span></a>
    </div>
</header>

<main>
    <section class="hero" id="home">
        <div class="hero-content">
            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                YOUR FUTURE STARTS HERE
            </div>

            <h1>
                Learn Today.<br>
                <span>Lead Tomorrow.</span>
            </h1>

            <p class="hero-description">
                Unlock your potential with expert-led courses,
                practical skills, and a learning experience designed
                to move your future forward.
            </p>

            <div class="hero-buttons">
                <a href="#courses" class="btn">Explore Courses <span>↗</span></a>
                <a href="#about" class="text-link">Discover EDUVANCE <span>→</span></a>
            </div>

            <div class="hero-stats">
                <div>
                    <strong>10K<span>+</span></strong>
                    <small>Active Learners</small>
                </div>
                <div>
                    <strong>250<span>+</span></strong>
                    <small>Expert Courses</small>
                </div>
                <div>
                    <strong>50<span>+</span></strong>
                    <small>Professional Mentors</small>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-image">
                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1000"
                    alt="Students learning together"
                >
                <div class="image-overlay"></div>

                <div class="floating-card learning-card">
                    <div class="card-icon">✦</div>
                    <div>
                        <strong>Keep Growing</strong>
                        <small>Your journey starts here</small>
                    </div>
                </div>

                <div class="floating-card progress-card">
                    <div class="progress-number">85%</div>
                    <div>
                        <strong>Learning Progress</strong>
                        <small>Keep it up!</small>
                    </div>
                </div>
            </div>
            <div class="hero-decoration"></div>
        </div>
    </section>

    <section class="trust-section">
        <p>LEARNING THAT MOVES YOU FORWARD</p>
        <div class="trust-items">
            <span>✦ Learn</span>
            <span>✦ Practice</span>
            <span>✦ Create</span>
            <span>✦ Achieve</span>
        </div>
    </section>

    <section class="section categories-section" id="categories">
        <div class="section-heading">
            <div>
                <span class="section-label">EXPLORE & DISCOVER</span>
                <h2>Find your <span>passion.</span></h2>
                <p>Explore learning paths designed around your goals.</p>
            </div>
            <a href="#courses" class="text-link">View all categories →</a>
        </div>

        <div class="category-grid">
            <a href="#courses" class="category-card">
                <div class="category-icon">⌘</div>
                <h3>Technology</h3>
                <p>Programming, AI & more</p>
                <span class="category-arrow">↗</span>
            </a>

            <a href="#courses" class="category-card">
                <div class="category-icon">◈</div>
                <h3>Business</h3>
                <p>Management & marketing</p>
                <span class="category-arrow">↗</span>
            </a>

            <a href="#courses" class="category-card">
                <div class="category-icon">✎</div>
                <h3>Creative Arts</h3>
                <p>Design & creativity</p>
                <span class="category-arrow">↗</span>
            </a>

            <a href="#courses" class="category-card">
                <div class="category-icon">◎</div>
                <h3>Personal Growth</h3>
                <p>Skills & development</p>
                <span class="category-arrow">↗</span>
            </a>
        </div>
    </section>

    <section class="section courses-section" id="courses">
        <div class="section-heading">
            <div>
                <span class="section-label">LEARN SOMETHING NEW</span>
                <h2>Featured <span>courses.</span></h2>
                <p>Handpicked courses to help you reach your next level.</p>
            </div>
            <a href="#" class="text-link">Explore all courses →</a>
        </div>

        <div class="course-grid">
            <article class="course-card">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700" alt="Programming course">
                <div class="course-body">
                    <span class="course-tag">TECHNOLOGY</span>
                    <h3>Web Development: From Zero to Pro</h3>
                    <p>Build modern websites and develop real-world skills.</p>
                    <div class="course-footer">
                        <span>◷ 12 Weeks</span>
                        <span>★ 4.9</span>
                    </div>
                    <a href="#" class="course-link">Explore Course ↗</a>
                </div>
            </article>

            <article class="course-card">
                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=700" alt="Data science course">
                <div class="course-body">
                    <span class="course-tag">DATA SCIENCE</span>
                    <h3>Data Science & Artificial Intelligence</h3>
                    <p>Discover insights and build intelligent solutions.</p>
                    <div class="course-footer">
                        <span>◷ 10 Weeks</span>
                        <span>★ 5.0</span>
                    </div>
                    <a href="#" class="course-link">Explore Course ↗</a>
                </div>
            </article>

            <article class="course-card">
                <img src="https://images.unsplash.com/photo-1558655146-9f40138edfeb?w=700" alt="Graphic design course">
                <div class="course-body">
                    <span class="course-tag">DESIGN</span>
                    <h3>Creative Graphic Design Masterclass</h3>
                    <p>Turn your creative ideas into beautiful designs.</p>
                    <div class="course-footer">
                        <span>◷ 8 Weeks</span>
                        <span>★ 4.8</span>
                    </div>
                    <a href="#" class="course-link">Explore Course ↗</a>
                </div>
            </article>
        </div>
    </section>

    <section class="about-section" id="about">
        <div class="about-content">
            <span class="section-label">WHY EDUVANCE?</span>
            <h2>Education that<br>opens <span>new doors.</span></h2>
            <p>
                We believe education should empower everyone.
                That's why we're building a learning environment
                that combines knowledge, practical experience,
                and opportunities for growth.
            </p>
            <a href="#" class="btn">Discover Our Story ↗</a>
        </div>
        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=1000" alt="Collaborative learning">
            <div class="about-badge">
                <strong>Learn.</strong>
                <strong>Grow.</strong>
                <strong>Achieve.</strong>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <span class="section-label">YOUR NEXT CHAPTER STARTS NOW</span>
        <h2>Ready to invest in <span>your future?</span></h2>
        <p>Start learning today and become the person you aspire to be.</p>
        <a href="#" class="btn">Start Your Journey ↗</a>
    </section>
</main>

<footer class="footer">
    <a href="#" class="logo">EDU<span>VANCE</span><i>.</i></a>
    <p>Learn without limits. Grow without boundaries.</p>
    <div class="footer-bottom">
        <span>© 2026 EDUVANCE. All rights reserved.</span>
        <span>Built for a brighter future.</span>
    </div>
</footer>

</body>
</html>
