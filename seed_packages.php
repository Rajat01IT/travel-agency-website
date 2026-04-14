<?php
// Seed script – should be removed once packages are inserted.
if (php_sapi_name() !== 'cli') {
    die('seed_packages.php is disabled. Please delete this file.');
}

include 'config/db.php';

echo "<h2>Seeding Packages...</h2>";

$packages = [
    ['Swiss Alps Adventure', 'Experience the breathtaking beauty of the Swiss Alps with guided tours and luxury accommodations.', 'Switzerland', '7 Days', 1299.00, 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'Mountain hiking, Lake Geneva, Zurich city tour', 'Flights, Hotels, Meals, Guide, Entrance fees', 'Personal expenses, Travel insurance'],
    ['Tokyo Explorer', 'Discover the vibrant culture and modern wonders of Tokyo.', 'Japan', '5 Days', 899.00, 'https://images.unsplash.com/photo-1539635278303-d4002c07eae3', 'Shibuya, Mount Fuji, Traditional temples', 'Flights, Hotels, Meals, Guide', 'Personal expenses, Optional activities'],
    ['Bali Retreat', 'Relax in paradise with beach resorts and cultural experiences.', 'Indonesia', '6 Days', 749.00, 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963', 'Beach resorts, Rice terraces, Temple visits', 'Flights, Hotels, Meals, Spa', 'International flights, Travel insurance'],
    ['Parisian Romance', 'Experience the city of love with a romantic getaway to Paris.', 'France', '5 Days', 1499.00, 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34', 'Eiffel Tower, Louvre Museum, Seine Cruise', 'Flights, Hotel, Breakfast, Museum Pass', 'Lunch, Dinner, Personal Shopping'],
    ['Rome & Vatican History', 'Walk through the ancient ruins and spiritual heart of Rome.', 'Italy', '6 Days', 1250.00, 'https://images.unsplash.com/photo-1552832230-c0197dd311b5', 'Colosseum, Vatican City, Trevi Fountain', 'Flights, Hotel, Guided Tours, Breakfast', 'City Tax, Personal Expenses'],
    ['Santorini Sunsets', 'Relax on the white-washed islands of Greece.', 'Greece', '7 Days', 1800.00, 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff', 'Oia Sunset, Volcanic Beaches, Wine Tasting', 'Flights, Luxury Resort, Ferry, Breakfast', 'Water Sports, Lunch, Dinner'],
    ['Pyramids of Giza', 'Explore the mysteries of ancient Egypt.', 'Egypt', '5 Days', 950.00, 'https://images.unsplash.com/photo-1539650116455-8efdb4f853e1', 'Pyramids, Sphinx, Nile Cruise', 'Flights, Hotel, Guide, Entrance Fees', 'Tips, Personal Expenses, Visa'],
    ['Cape Town Safari', 'City sights and wildlife adventures in South Africa.', 'South Africa', '8 Days', 2100.00, 'https://images.unsplash.com/photo-1580060839134-75a5edca2e27', 'Table Mountain, Safari Game Drive, Cape Point', 'Flights, Hotel, Safari Lodge, Meals', 'Alcoholic Beverages, Souvenirs'],
    ['Dubai Luxury', 'Experience the futuristic skyline and desert dunes.', 'UAE', '5 Days', 1600.00, 'https://images.unsplash.com/photo-1512453979798-5ea904ac6605', 'Burj Khalifa, Desert Safari, Dubai Mall', 'Flights, 5-Star Hotel, Transfers, Safari Dinner', 'Personal Expenses, Optional Tours'],
    ['Maldives Honeymoon', 'Ultimate relaxation in overwater bungalows.', 'Maldives', '6 Days', 2500.00, 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8', 'Snorkeling, Private Beach, Spa', 'Flights, Water Villa, All-Inclusive Meals', 'Scuba Diving, Premium Alcohol'],
    ['Sydney Harbour', 'Discover the iconic landmarks of Australia.', 'Australia', '7 Days', 1950.00, 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9', 'Opera House, Bondi Beach, Blue Mountains', 'Flights, Hotel, Harbour Cruise, Breakfast', 'Visa, Personal Expenses'],
    ['New York City Lights', 'The city that never sleeps awaits you.', 'USA', '5 Days', 1350.00, 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9', 'Times Square, Statue of Liberty, Central Park', 'Flights, Hotel, City Pass', 'Meals, Subway Tickets'],
    ['Machu Picchu Trek', 'Hiking the Inca Trail to the lost city.', 'Peru', '8 Days', 1750.00, 'https://images.unsplash.com/photo-1587595431973-160d0d94add1', 'Inca Trail, Cusco, Machu Picchu', 'Flights, Camping Gear, Porters, Meals', 'Sleeping Bag, Tips'],
    ['Rio Carnival', 'Vibrant culture and stunning beaches in Brazil.', 'Brazil', '6 Days', 1400.00, 'https://images.unsplash.com/photo-1483729558449-99ef09a8c325', 'Copacabana, Christ the Redeemer, Sugarloaf', 'Flights, Hotel, Breakfast, City Tour', 'Carnival Tickets, Dinner'],
    ['Bangkok & Islands', 'Temples in the city and relaxation on the islands.', 'Thailand', '9 Days', 1100.00, 'https://images.unsplash.com/photo-1508009603885-50cf7c579365', 'Grand Palace, Floating Market, Phuket', 'Flights, Hotels, Internal Flights, Breakfast', 'Personal Expenses, Optional Activities'],
    ['Kyoto Cultural Walk', 'Immerse yourself in traditional Japan.', 'Japan', '6 Days', 1550.00, 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e', 'Fushimi Inari, Kinkaku-ji, Arashiyama', 'Flights, Ryokan Stay, Rail Pass, Tea Ceremony', 'Lunch, Dinner, Souvenirs'],
    ['Barcelona Architecture', 'Gaudi\'s masterpieces and Mediterranean vibes.', 'Spain', '5 Days', 1150.00, 'https://images.unsplash.com/photo-1583422409516-2895a77efded', 'Sagrada Familia, Park Guell, Las Ramblas', 'Flights, Hotel, Entrance Fees, Breakfast', 'City Tax, Lunch, Dinner'],
    ['Iceland Northern Lights', 'Chase the aurora borealis in the land of fire and ice.', 'Iceland', '6 Days', 1850.00, 'https://images.unsplash.com/photo-1476610182048-b716b8518aae', 'Blue Lagoon, Golden Circle, Aurora Hunt', 'Flights, Hotel, Tours, Breakfast', 'Lunch, Dinner, Swimwear Rental']
];

$stmt = $conn->prepare("INSERT INTO packages (title, description, location, duration, price, image, highlights, inclusions, exclusions) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

$count = 0;
foreach ($packages as $pkg) {
    // Check if exists to avoid duplicates
    $check = $conn->prepare("SELECT id FROM packages WHERE title = ?");
    $check->bind_param("s", $pkg[0]);
    $check->execute();
    if ($check->get_result()->num_rows == 0) {
        $stmt->bind_param("ssssdssss", $pkg[0], $pkg[1], $pkg[2], $pkg[3], $pkg[4], $pkg[5], $pkg[6], $pkg[7], $pkg[8]);
        if ($stmt->execute()) {
            $count++;
            echo "Inserted: " . htmlspecialchars($pkg[0]) . "<br>";
        } else {
            echo "Error inserting " . htmlspecialchars($pkg[0]) . ": " . $stmt->error . "<br>";
        }
    } else {
        echo "Skipped (already exists): " . htmlspecialchars($pkg[0]) . "<br>";
    }
    $check->close();
}

$stmt->close();
echo "<h3>Done! Inserted $count new packages.</h3>";
echo "<a href='packages.php'>Go to Packages</a>";
?>