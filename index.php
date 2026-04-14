<?php
require_once __DIR__ . '/config/init.php';

$page_title = 'Ghumo - Explore The World';
include 'templates/header.php';
include 'templates/navbar.php';

// Database connection for popular packages
$conn = null;
$popular_packages = [];
try {
    include 'config/db.php';
    if ($conn) {
        $stmt = $conn->prepare("SELECT * FROM packages WHERE status = 'active' ORDER BY id DESC LIMIT 3");
        if ($stmt) {
            $stmt->execute();
            $popular_packages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        }
    }
} catch (Exception $e) {
    error_log("DB Error on index: " . $e->getMessage());
}

// Fallback data if DB is empty so the design still looks premium
if (empty($popular_packages)) {
    $popular_packages = [
        ['id' => 1, 'title' => 'Bali Getaway', 'location' => 'Indonesia', 'duration' => '5 Days', 'price' => 25000, 'image' => 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80'],
        ['id' => 2, 'title' => 'Swiss Alps', 'location' => 'Switzerland', 'duration' => '7 Days', 'price' => 85000, 'image' => 'https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?auto=format&fit=crop&w=600&q=80'],
        ['id' => 3, 'title' => 'Maldives Resort', 'location' => 'Maldives', 'duration' => '4 Days', 'price' => 60000, 'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?auto=format&fit=crop&w=600&q=80']
    ];
}
?>

<section class="hero" style="height: 100vh; position: relative; display: flex; align-items: center; justify-content: center; background-image: url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(to bottom, rgba(15,23,42,0.3), rgba(15,23,42,0.8));"></div>
    
    <div class="container text-center" style="position: relative; z-index: 2; max-width: 800px; padding-top: 80px;">
        <span class="reveal" style="display: inline-block; padding: 8px 20px; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); color: white; border-radius: 30px; margin-bottom: 20px; font-weight: 500; letter-spacing: 1px;">✈️ ADVENTURE AWAITS</span>
        
        <h1 class="reveal delay-1" style="color: white; font-size: 4.5rem; font-weight: 800; line-height: 1.1; text-shadow: 0 10px 30px rgba(0,0,0,0.5); margin-bottom: 25px;">
            Discover Your Next <span style="color: var(--primary-light);">Perfect</span> Journey
        </h1>
        
        <p class="reveal delay-2" style="color: #e2e8f0; font-size: 1.2rem; margin-bottom: 40px; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
            Experience the world's most breathtaking destinations with our expertly curated travel packages. Your dream vacation starts here.
        </p>
        
        <div class="reveal delay-3" style="display: flex; justify-content: center; gap: 15px;">
            <a href="packages.php" class="btn btn-primary" style="padding: 15px 35px; font-size: 1.1rem; border-radius: 50px;">Explore Packages</a>
            <a href="#about" class="btn btn-outline" style="padding: 15px 35px; font-size: 1.1rem; border-radius: 50px; background: rgba(255,255,255,0.1); color: white; border-color: rgba(255,255,255,0.5); backdrop-filter: blur(10px);">Learn More</a>
        </div>
    </div>
</section>

<section id="about" style="padding: 100px 0; background: white;">
    <div class="container">
        <div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div class="reveal">
                <div style="position: relative; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                    <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Travel" style="width: 100%; height: auto; display: block;">
                    <div style="position: absolute; bottom: -20px; right: -20px; background: var(--primary); color: white; padding: 30px; border-radius: 24px; font-weight: bold; font-size: 1.5rem; border: 8px solid white;">
                        10+ Years<br><span style="font-size: 1rem; font-weight: normal;">Experience</span>
                    </div>
                </div>
            </div>
            
            <div class="reveal delay-1">
                <span style="color: var(--primary); font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">About Ghumo</span>
                <h2 style="font-size: 2.8rem; color: var(--dark); margin: 15px 0 25px; font-weight: 800; line-height: 1.2;">We Make Your Travel Dreams Come True</h2>
                <p style="color: var(--text); font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px;">
                    Whether you are seeking a tranquil beach retreat, a thrilling mountain expedition, or a deep dive into ancient cultures, we craft personalized itineraries that cater to your unique desires.
                </p>
                <ul style="list-style: none; padding: 0; margin-bottom: 30px;">
                    <li style="margin-bottom: 12px; font-size: 1.1rem; color: var(--dark);"><i class="fas fa-check-circle" style="color: var(--primary); margin-right: 10px;"></i> Handpicked Premium Hotels</li>
                    <li style="margin-bottom: 12px; font-size: 1.1rem; color: var(--dark);"><i class="fas fa-check-circle" style="color: var(--primary); margin-right: 10px;"></i> 24/7 Dedicated Support</li>
                    <li style="font-size: 1.1rem; color: var(--dark);"><i class="fas fa-check-circle" style="color: var(--primary); margin-right: 10px;"></i> Lowest Price Guarantee</li>
                </ul>
                <a href="contact.php" class="btn btn-primary" style="padding: 12px 30px;">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<section class="tours" style="padding: 100px 0; background: var(--light);">
    <div class="container">
        <div style="text-align: center; margin-bottom: 60px;">
            <span class="reveal" style="color: var(--primary); font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">Trending Now</span>
            <h2 class="reveal delay-1" style="font-size: 3rem; color: var(--dark); margin-top: 10px; font-weight: 800;">Popular Destinations</h2>
        </div>

        <div class="tours-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
            <?php foreach ($popular_packages as $index => $pkg): 
                $delay = ($index % 3) + 1;
                $img = !empty($pkg['image']) ? $pkg['image'] : 'assets/images/default.jpg';
            ?>
                <div class="tour-card reveal delay-<?php echo $delay; ?>" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.4s;">
                    <div class="tour-image" style="height: 240px; position: relative;">
                        <img src="<?php echo htmlspecialchars($img); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: 0.5s;" alt="Destination">
                        <div style="position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.9); padding: 5px 15px; border-radius: 20px; font-weight: 600; color: var(--primary); font-size: 0.9rem;">
                            <i class="fas fa-clock"></i> <?php echo htmlspecialchars($pkg['duration']); ?>
                        </div>
                    </div>
                    <div class="tour-content" style="padding: 25px;">
                        <h3 style="font-size: 1.5rem; margin-bottom: 10px; color: var(--dark);"><?php echo htmlspecialchars($pkg['title']); ?></h3>
                        <p style="color: #64748b; margin-bottom: 15px;"><i class="fas fa-map-marker-alt" style="color: var(--primary);"></i> <?php echo htmlspecialchars($pkg['location']); ?></p>
                        
                        <div class="tour-footer" style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px; margin-top: 15px;">
                            <div style="color: var(--text);">Starting at <br><span style="font-size: 1.4rem; font-weight: 700; color: var(--primary);">₹<?php echo number_format($pkg['price']); ?></span></div>
                            <a href="package_details.php?id=<?php echo $pkg['id']; ?>" class="btn btn-outline" style="padding: 8px 20px;">View</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="reveal delay-2" style="text-align: center; margin-top: 50px;">
            <a href="packages.php" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem; border-radius: 50px;">View All Packages <i class="fas fa-arrow-right" style="margin-left: 8px;"></i></a>
        </div>
    </div>
</section>

<section class="features" style="padding: 100px 0; background-image: url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-attachment: fixed; position: relative;">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(15,23,42,0.8);"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div style="text-align: center; margin-bottom: 60px;">
            <h2 class="reveal" style="font-size: 3rem; color: white; font-weight: 800;">Why Travel With Us?</h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
            <div class="card reveal delay-1" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); color: white; text-align: center; padding: 40px 20px;">
                <div style="font-size: 3rem; margin-bottom: 20px;">🗺️</div>
                <h3 style="color: white; margin-bottom: 15px;">Expert Guides</h3>
                <p style="color: rgba(255,255,255,0.8);">Our local experts ensure you experience the authentic essence of every destination.</p>
            </div>
            
            <div class="card reveal delay-2" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); color: white; text-align: center; padding: 40px 20px;">
                <div style="font-size: 3rem; margin-bottom: 20px;">🛡️</div>
                <h3 style="color: white; margin-bottom: 15px;">Safe Travel</h3>
                <p style="color: rgba(255,255,255,0.8);">Your security is our priority. We maintain the highest safety standards worldwide.</p>
            </div>

            <div class="card reveal delay-3" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.2); color: white; text-align: center; padding: 40px 20px;">
                <div style="font-size: 3rem; margin-bottom: 20px;">💎</div>
                <h3 style="color: white; margin-bottom: 15px;">Luxury Standard</h3>
                <p style="color: rgba(255,255,255,0.8);">Enjoy handpicked premium accommodations and world-class amenities.</p>
            </div>
        </div>
    </div>
</section>

<section class="newsletter-section" style="padding: 100px 0; background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover fixed; position: relative;">
    <div style="position: absolute; top:0; left:0; width:100%; height:100%; background: rgba(15, 23, 42, 0.85);"></div>
    <div class="container" style="position: relative; z-index: 2; max-width: 800px; text-align: center;">
        <h2 class="reveal" style="color: white; font-size: 3rem; font-weight: 800; margin-bottom: 20px;">Get Exclusive Travel Deals</h2>
        <p class="reveal delay-1" style="color: #cbd5e1; font-size: 1.2rem; margin-bottom: 40px;">Subscribe to our newsletter and receive handpicked vacation packages and secret discounts directly in your inbox.</p>
        
        <form class="reveal delay-2" style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; max-width: 600px; margin: 0 auto; background: rgba(255,255,255,0.1); padding: 10px; border-radius: 50px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2);">
            <input type="email" placeholder="Enter your email address..." style="flex: 1; min-width: 250px; padding: 15px 25px; border-radius: 40px; border: none; outline: none; background: transparent; color: white; font-size: 1.1rem;" required>
            <button type="submit" class="btn btn-primary" style="padding: 15px 40px; border-radius: 40px; font-size: 1.1rem; border: none; cursor: pointer;">Subscribe</button>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1, rootMargin: "0px 0px -50px 0px" });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
});
</script>

<?php include 'templates/footer.php'; ?>