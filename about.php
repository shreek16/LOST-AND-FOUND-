<?php
$pageTitle = 'About Us';
$currentPage = 'about';
require_once 'includes/header.php';
?>

<div class="about-container">
    <div class="about-hero">
        <h1>About I Found</h1>
        <p>Connecting people with their lost belongings since 2025</p>
    </div>

    <div class="about-mission">
        <div class="mission-content">
            <h2>Our Mission</h2>
            <p>At I Found, we believe in the power of community to help reunite people with their lost possessions. 
            Our mission is to provide a simple, efficient, and secure platform for reporting and finding lost items.</p>
        </div>
    </div>

    <div class="about-sections">
        <div class="about-section">
            <i class="fas fa-search"></i>
            <h3>Easy to Search</h3>
            <p>Our advanced search system makes it simple to find lost items or check if someone has found what you're looking for.</p>
        </div>

        <div class="about-section">
            <i class="fas fa-shield-alt"></i>
            <h3>Secure Platform</h3>
            <p>We prioritize the security of your personal information and provide safe communication channels between users.</p>
        </div>

        <div class="about-section">
            <i class="fas fa-users"></i>
            <h3>Community Driven</h3>
            <p>Our platform thrives on the active participation of community members helping each other recover lost items.</p>
        </div>
    </div>

    <div class="about-features">
        <h2>What We Offer</h2>
        <div class="features-grid">
            <div class="feature">
                <i class="fas fa-upload"></i>
                <h4>Easy Reporting</h4>
                <p>Report lost or found items quickly with our user-friendly interface.</p>
            </div>
            <div class="feature">
                <i class="fas fa-bell"></i>
                <h4>Instant Notifications</h4>
                <p>Get notified immediately when someone finds an item matching your description.</p>
            </div>
            <div class="feature">
                <i class="fas fa-map-marked-alt"></i>
                <h4>Location Tracking</h4>
                <p>Track where items were lost or found with precise location mapping.</p>
            </div>
            <div class="feature">
                <i class="fas fa-comments"></i>
                <h4>Secure Messaging</h4>
                <p>Communicate safely with other users through our built-in messaging system.</p>
            </div>
        </div>
    </div>

    <div class="about-team">
        <h2>Our Team</h2>
        <div class="team-members">
            <div class="team-member">
                <img src="assets/images/team1.jpg" alt="Team Member" onerror="this.src='https://via.placeholder.com/150'">
                <h4>John Doe</h4>
                <p>Founder & CEO</p>
            </div>
            <div class="team-member">
                <img src="assets/images/team2.jpg" alt="Team Member" onerror="this.src='https://via.placeholder.com/150'">
                <h4>Jane Smith</h4>
                <p>Head of Operations</p>
            </div>
            <div class="team-member">
                <img src="assets/images/team3.jpg" alt="Team Member" onerror="this.src='https://via.placeholder.com/150'">
                <h4>Mike Johnson</h4>
                <p>Technical Lead</p>
            </div>
        </div>
    </div>
</div>

<style>
.about-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
}

.about-hero {
    text-align: center;
    padding: 4rem 2rem;
    background: linear-gradient(rgba(74, 144, 226, 0.1), rgba(74, 144, 226, 0.1));
    border-radius: 8px;
    margin-bottom: 3rem;
}

.about-hero h1 {
    font-size: 2.5rem;
    color: var(--text-color);
    margin-bottom: 1rem;
}

.about-mission {
    text-align: center;
    margin-bottom: 3rem;
}

.mission-content {
    max-width: 800px;
    margin: 0 auto;
}

.about-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.about-section {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.about-section i {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.feature {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.feature i {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.team-members {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.team-member {
    text-align: center;
}

.team-member img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 1rem;
}

.about-features, .about-team {
    margin-top: 4rem;
    text-align: center;
}

@media (max-width: 768px) {
    .about-hero {
        padding: 2rem 1rem;
    }
    
    .about-sections {
        grid-template-columns: 1fr;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .team-members {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>