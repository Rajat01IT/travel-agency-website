-- Travel Website Database Schema

CREATE DATABASE IF NOT EXISTS travel_db;
USE travel_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Packages table
CREATE TABLE packages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    location VARCHAR(100) NOT NULL,
    duration VARCHAR(50),
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    highlights TEXT,
    itinerary TEXT,
    inclusions TEXT,
    exclusions TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    package_id INT NOT NULL,
    booking_date DATE NOT NULL,
    travelers INT NOT NULL DEFAULT 1,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample admin user
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'suranarajat69@gmail.com', '$2y$10$jWEhwKmhWcLZA7fQG0XKA.d4l6/vvWMPtWlFo5NPvQFnvnwU9vQxK', 'admin');

-- Insert sample packages
INSERT INTO packages (title, description, location, duration, price, image, highlights, inclusions, exclusions) VALUES
('Swiss Alps Adventure', 'Experience the breathtaking beauty of the Swiss Alps with guided tours and luxury accommodations.', 'Switzerland', '7 Days', 1299.00, 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'Mountain hiking, Lake Geneva, Zurich city tour', 'Flights, Hotels, Meals, Guide, Entrance fees', 'Personal expenses, Travel insurance'),
('Tokyo Explorer', 'Discover the vibrant culture and modern wonders of Tokyo.', 'Japan', '5 Days', 899.00, 'https://images.unsplash.com/photo-1539635278303-d4002c07eae3', 'Shibuya, Mount Fuji, Traditional temples', 'Flights, Hotels, Meals, Guide', 'Personal expenses, Optional activities'),
('Bali Retreat', 'Relax in paradise with beach resorts and cultural experiences.', 'Indonesia', '6 Days', 749.00, 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963', 'Beach resorts, Rice terraces, Temple visits', 'Flights, Hotels, Meals, Spa', 'International flights, Travel insurance');

-- Insert 15 more sample packages for better UI population
INSERT INTO packages (title, description, location, duration, price, image, highlights, inclusions, exclusions) VALUES
('Parisian Romance', 'Experience the city of love with a romantic getaway to Paris.', 'France', '5 Days', 1499.00, 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34', 'Eiffel Tower, Louvre Museum, Seine Cruise', 'Flights, Hotel, Breakfast, Museum Pass', 'Lunch, Dinner, Personal Shopping'),
('Rome & Vatican History', 'Walk through the ancient ruins and spiritual heart of Rome.', 'Italy', '6 Days', 1250.00, 'https://images.unsplash.com/photo-1552832230-c0197dd311b5', 'Colosseum, Vatican City, Trevi Fountain', 'Flights, Hotel, Guided Tours, Breakfast', 'City Tax, Personal Expenses'),
('Santorini Sunsets', 'Relax on the white-washed islands of Greece.', 'Greece', '7 Days', 1800.00, 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff', 'Oia Sunset, Volcanic Beaches, Wine Tasting', 'Flights, Luxury Resort, Ferry, Breakfast', 'Water Sports, Lunch, Dinner'),
('Pyramids of Giza', 'Explore the mysteries of ancient Egypt.', 'Egypt', '5 Days', 950.00, 'https://images.unsplash.com/photo-1539650116455-8efdb4f853e1', 'Pyramids, Sphinx, Nile Cruise', 'Flights, Hotel, Guide, Entrance Fees', 'Tips, Personal Expenses, Visa'),
('Cape Town Safari', 'City sights and wildlife adventures in South Africa.', 'South Africa', '8 Days', 2100.00, 'https://images.unsplash.com/photo-1580060839134-75a5edca2e27', 'Table Mountain, Safari Game Drive, Cape Point', 'Flights, Hotel, Safari Lodge, Meals', 'Alcoholic Beverages, Souvenirs'),
('Dubai Luxury', 'Experience the futuristic skyline and desert dunes.', 'UAE', '5 Days', 1600.00, 'https://images.unsplash.com/photo-1512453979798-5ea904ac6605', 'Burj Khalifa, Desert Safari, Dubai Mall', 'Flights, 5-Star Hotel, Transfers, Safari Dinner', 'Personal Expenses, Optional Tours'),
('Maldives Honeymoon', 'Ultimate relaxation in overwater bungalows.', 'Maldives', '6 Days', 2500.00, 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8', 'Snorkeling, Private Beach, Spa', 'Flights, Water Villa, All-Inclusive Meals', 'Scuba Diving, Premium Alcohol'),
('Sydney Harbour', 'Discover the iconic landmarks of Australia.', 'Australia', '7 Days', 1950.00, 'https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9', 'Opera House, Bondi Beach, Blue Mountains', 'Flights, Hotel, Harbour Cruise, Breakfast', 'Visa, Personal Expenses'),
('New York City Lights', 'The city that never sleeps awaits you.', 'USA', '5 Days', 1350.00, 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9', 'Times Square, Statue of Liberty, Central Park', 'Flights, Hotel, City Pass', 'Meals, Subway Tickets'),
('Machu Picchu Trek', 'Hiking the Inca Trail to the lost city.', 'Peru', '8 Days', 1750.00, 'https://images.unsplash.com/photo-1587595431973-160d0d94add1', 'Inca Trail, Cusco, Machu Picchu', 'Flights, Camping Gear, Porters, Meals', 'Sleeping Bag, Tips'),
('Rio Carnival', 'Vibrant culture and stunning beaches in Brazil.', 'Brazil', '6 Days', 1400.00, 'https://images.unsplash.com/photo-1483729558449-99ef09a8c325', 'Copacabana, Christ the Redeemer, Sugarloaf', 'Flights, Hotel, Breakfast, City Tour', 'Carnival Tickets, Dinner'),
('Bangkok & Islands', 'Temples in the city and relaxation on the islands.', 'Thailand', '9 Days', 1100.00, 'https://images.unsplash.com/photo-1508009603885-50cf7c579365', 'Grand Palace, Floating Market, Phuket', 'Flights, Hotels, Internal Flights, Breakfast', 'Personal Expenses, Optional Activities'),
('Kyoto Cultural Walk', 'Immerse yourself in traditional Japan.', 'Japan', '6 Days', 1550.00, 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e', 'Fushimi Inari, Kinkaku-ji, Arashiyama', 'Flights, Ryokan Stay, Rail Pass, Tea Ceremony', 'Lunch, Dinner, Souvenirs'),
('Barcelona Architecture', 'Gaudi\'s masterpieces and Mediterranean vibes.', 'Spain', '5 Days', 1150.00, 'https://images.unsplash.com/photo-1583422409516-2895a77efded', 'Sagrada Familia, Park Guell, Las Ramblas', 'Flights, Hotel, Entrance Fees, Breakfast', 'City Tax, Lunch, Dinner'),
('Iceland Northern Lights', 'Chase the aurora borealis in the land of fire and ice.', 'Iceland', '6 Days', 1850.00, 'https://images.unsplash.com/photo-1476610182048-b716b8518aae', 'Blue Lagoon, Golden Circle, Aurora Hunt', 'Flights, Hotel, Tours, Breakfast', 'Lunch, Dinner, Swimwear Rental');

-- Indexes for better performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_packages_location ON packages(location);
CREATE INDEX idx_packages_status ON packages(status);
CREATE INDEX idx_bookings_user_id ON bookings(user_id);
CREATE INDEX idx_bookings_package_id ON bookings(package_id);
CREATE INDEX idx_bookings_status ON bookings(status);
