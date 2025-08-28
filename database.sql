-- Create database
CREATE DATABASE IF NOT EXISTS flora_db;

-- Use the database
USE flora_db;

-- Create categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    picture VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    category_id INT NOT NULL,
    care_instructions TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    delivery_address TEXT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    user_id INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS password_reset (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (email, token)
);

-- -- Insert sample admin user (password: admin123)
-- INSERT INTO users (username, email, password, first_name, last_name, is_admin) VALUES
-- ('admin', 'admin@flora.com', '$2y$10$8KQ0byr.fhwx1fsyNJoJuOBrCvyxZZnHPBZ.GdQPkKvyp8mzKTwea', 'Admin', 'User', 1);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Bouquets', 'Beautiful hand-crafted bouquets for any occasion'),
('Single Flowers', 'Individual flowers for that personal touch'),
('Arrangements', 'Artistic floral arrangements in decorative vases'),
('Plants', 'Long-lasting indoor and outdoor plants'),
('Seasonal', 'Special seasonal offerings and limited collections');

-- Bouquets products
INSERT INTO products (name, description, picture, price, stock, category_id, care_instructions) VALUES
('Romantic Rose Bouquet', 'A stunning bouquet of premium roses in various shades, perfect for expressing your love and affection. Each rose is carefully selected for its beauty and longevity.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fbouquets%2FBouquets%20(1).jpeg?alt=media&token=c54f1f0d-f5df-4684-8144-7a858f2ff048', 69.99, 25, (SELECT id FROM categories WHERE name = 'Bouquets'), 'Change water daily. Keep away from direct sunlight and heat sources. Trim stems at an angle every 2-3 days. Remove any leaves that fall below the water line.'),

('Pastel Dream Bouquet', 'A delicate arrangement of soft pastel blooms including roses, carnations, and chrysanthemums. This bouquet brings a gentle touch of elegance to any space.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fbouquets%2FBouquets%20(2).jpeg?alt=media&token=6d2bebd5-b0e0-434d-ab67-239ed815ce60', 54.99, 20, (SELECT id FROM categories WHERE name = 'Bouquets'), 'Place in a cool location away from fruits and direct sunlight. Change water every other day and trim stems regularly to maximize vase life.'),

('Vibrant Mixed Bouquet', 'A vibrant and cheerful arrangement featuring a variety of colorful blooms. This eye-catching bouquet is perfect for celebrations, birthdays, or simply brightening someone\'s day.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fbouquets%2FBouquets%20(3).jpeg?alt=media&token=50a79039-a8a2-41ce-ab22-850fa5fac879', 59.99, 15, (SELECT id FROM categories WHERE name = 'Bouquets'), 'Remove any wilted flowers to prolong the life of the remaining blooms. Change water every 2 days and add flower food if provided. Keep away from ripening fruits and drafty areas.'),

('Elegant White Bouquet', 'A sophisticated arrangement of white roses, lilies, and supporting blooms. This classic bouquet symbolizes purity and elegance, perfect for weddings or formal occasions.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fbouquets%2FBouquets%20(4).jpeg?alt=media&token=61e06eaf-1fc8-4d70-8aa6-b1e3ccbd9c66', 74.99, 12, (SELECT id FROM categories WHERE name = 'Bouquets'), 'Lilies can produce pollen that may stain. Gently remove the stamens as the flowers open. Change water every other day and trim stems at a 45-degree angle.'),

('Sunshine Yellow Bouquet', 'Brighten anyone\'s day with this radiant bouquet of sunflowers, yellow roses, and complementary blooms. A perfect choice to express warmth, happiness, and optimism.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fbouquets%2FBouquets%20(5).jpeg?alt=media&token=9a8947a7-e94b-4d40-8649-c86f705deb05', 64.99, 18, (SELECT id FROM categories WHERE name = 'Bouquets'), 'Sunflowers are thirsty flowers! Make sure to check water levels daily and refill as needed. Place in a location that receives indirect sunlight to maintain the flowers\' vibrant colors.'),

('Rustic Garden Bouquet', 'A charming, garden-inspired bouquet featuring seasonal blooms in rustic tones with textural elements. This natural arrangement brings the beauty of a cottage garden indoors.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fbouquets%2FBouquets%20(6).jpeg?alt=media&token=00568d23-daef-4b25-866f-18f2d392a551', 49.99, 15, (SELECT id FROM categories WHERE name = 'Bouquets'), 'This bouquet contains various flower types with different vase lives. Remove individual stems as they fade to maintain the arrangement\'s beauty. Change water every 2 days and keep away from heat sources.');

-- Arrangements products
INSERT INTO products (name, description, picture, price, stock, category_id, care_instructions) VALUES
('Classic Rose Arrangement', 'An exquisite arrangement of premium roses in a stylish glass vase. This timeless design makes a perfect gift for anniversaries, romantic gestures, or to express deep appreciation.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FArrangements%2FArrangement%20(1).jpeg?alt=media&token=ce9280d9-69f2-4b6d-ba00-3bce51a5858a', 89.99, 10, (SELECT id FROM categories WHERE name = 'Arrangements'), 'Keep arrangement away from direct sunlight and heat sources. Add fresh water every 2-3 days, making sure the vase is filled to an appropriate level. Trim stems as needed if they become discolored.'),

('Modern Tropical Arrangement', 'A contemporary arrangement featuring exotic tropical flowers and lush greenery. The bold colors and unique shapes create a stunning focal point for any space.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FArrangements%2FArrangement%20(2).jpeg?alt=media&token=40fb6db8-7c59-4be7-85fa-c796ea0a06b6', 94.99, 8, (SELECT id FROM categories WHERE name = 'Arrangements'), 'Tropical flowers prefer warm environments but away from direct heat. Mist the blooms lightly with room-temperature water every few days to maintain humidity. Change water in the vase every 2-3 days.'),

('Elegant White and Green Arrangement', 'A sophisticated arrangement of white blooms and lush greenery in a ceramic container. This elegant design brings a sense of peace and tranquility to any environment.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FArrangements%2FArrangement%20(3).jpeg?alt=media&token=ab9b0558-b764-43d4-9c9d-e2e784825ecf', 79.99, 12, (SELECT id FROM categories WHERE name = 'Arrangements'), 'Change water every 2-3 days. Remove any yellowing leaves from the greenery promptly. If the arrangement includes lilies, remove the pollen stamens as they open to prevent staining.'),

('Spring Garden Arrangement', 'A cheerful and vibrant arrangement featuring the season\'s best spring flowers in a charming container. This arrangement captures the fresh, renewing spirit of springtime.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FArrangements%2FArrangement%20(4).jpeg?alt=media&token=8caa62c6-0e2c-4bf3-93ed-e71878ab67ac', 69.99, 15, (SELECT id FROM categories WHERE name = 'Arrangements'), 'Spring flowers are often sensitive to ethylene gas, so keep arrangement away from ripening fruit. Maintain water level daily and trim stems every few days to promote water uptake.'),

('Luxurious Purple Arrangement', 'A lavish arrangement showcasing rich purple blooms including hydrangeas, lisianthus, and complementary flowers. This stunning design exudes luxury and sophistication.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FArrangements%2FArrangement%20(5).jpeg?alt=media&token=065ae580-3b4b-480c-9acf-eb5e9a91bae3', 109.99, 6, (SELECT id FROM categories WHERE name = 'Arrangements'), 'Hydrangeas can be thirsty flowers. Check water level daily and refill as needed. If hydrangea blooms begin to droop, submerge the entire flower head in cool water for 30 minutes to revive.'),

('Rustic Wildflower Arrangement', 'A natural, meadow-inspired arrangement featuring wildflowers and textural elements in a rustic container. This arrangement brings the untamed beauty of nature indoors.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FArrangements%2FArrangement%20(6).jpeg?alt=media&token=04635ab7-64e0-46cf-b8cf-6649b9da624e', 64.99, 10, (SELECT id FROM categories WHERE name = 'Arrangements'), 'This arrangement contains various wildflowers with different vase lives. Remove individual stems as they fade. Keep water fresh by changing every other day, and keep away from direct sunlight to prevent wilting.');

-- Single Flowers products
INSERT INTO products (name, description, picture, price, stock, category_id, care_instructions) VALUES
('Premium Long-Stem Rose', 'A single, exquisite long-stem rose of the highest quality, perfect for expressing affection or appreciation in a simple yet meaningful way.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fflowers%2FFlowers%20(1).jpeg?alt=media&token=a1a74450-3446-432a-bdbf-0292da699878', 12.99, 50, (SELECT id FROM categories WHERE name = 'Single Flowers'), 'Trim the stem at a 45-degree angle and place in fresh, room-temperature water with flower food. Change water every other day and keep away from direct sunlight.'),

('Exotic Orchid Stem', 'A stunning single orchid stem featuring multiple blooms. This exotic beauty adds a touch of sophistication and elegance to any space.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fflowers%2FFlowers%20(2).jpeg?alt=media&token=eeee2dea-162e-4f2f-af8f-634b79843e13', 16.99, 30, (SELECT id FROM categories WHERE name = 'Single Flowers'), 'Orchids prefer indirect light and moderate humidity. If placed in a vase, change water every 3 days. To maximize bloom longevity, keep away from ripening fruits and cold drafts.'),

('Sunflower Stem', 'A large, vibrant sunflower guaranteed to brighten any space with its cheerful presence. Each sunflower is carefully selected for its size and quality.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fflowers%2FFlowers%20(3).jpeg?alt=media&token=f0701522-f93d-4fee-abf7-4eb1606e5d56', 9.99, 40, (SELECT id FROM categories WHERE name = 'Single Flowers'), 'Sunflowers are thirsty! Check water levels daily and refill as needed. Trim stem every few days to promote water uptake. Sunflowers track the sun, so rotate the vase daily for even growth.'),

('Elegant Lily Stem', 'A magnificent lily stem featuring multiple buds, ensuring a long-lasting display as each bloom opens in succession.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fflowers%2FFlowers%20(4).jpeg?alt=media&token=ff443bf2-2c33-49c6-9d4d-f1b56455bf5e', 14.99, 35, (SELECT id FROM categories WHERE name = 'Single Flowers'), 'Remove the pollen-bearing anthers as the lily opens to prevent staining and extend the bloom\'s life. Change water every 2 days and keep away from drafts and heat sources.'),

('Delicate Peony Stem', 'A lush, fragrant peony stem in full bloom. Known as the "king of flowers," peonies are beloved for their large, romantic blooms and captivating fragrance.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fflowers%2FFlowers%20(5).jpeg?alt=media&token=cecbf312-aacd-4cdd-8b0e-4046ae6b2799', 18.99, 25, (SELECT id FROM categories WHERE name = 'Single Flowers'), 'Cut stems at an angle and place in cool water. Peonies prefer cool environments, so keep away from heat sources. Change water every other day to maintain freshness.');

-- Plants products
INSERT INTO products (name, description, picture, price, stock, category_id, care_instructions) VALUES
('Peace Lily Plant', 'A popular, easy-care houseplant known for its lush green leaves and elegant white blooms. The peace lily purifies air and thrives in low-light conditions, making it perfect for indoor spaces.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fplants%2FPlants%20(1).jpeg?alt=media&token=6ae9d069-b4df-44ad-a76d-72bd0c55f9ad', 39.99, 20, (SELECT id FROM categories WHERE name = 'Plants'), 'Water when the top inch of soil feels dry. Peace lilies prefer bright, indirect light but will tolerate low light conditions. Mist occasionally to increase humidity. Feed with houseplant fertilizer every 6-8 weeks during growing season.'),

('Elegant Orchid Plant', 'A stunning phalaenopsis orchid in a decorative pot. With proper care, this exotic beauty will bloom for months, adding a touch of sophistication to any interior.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fplants%2FPlants%20(2).jpeg?alt=media&token=12c3aeb5-c360-436b-b3a7-eb90134c9c59', 49.99, 15, (SELECT id FROM categories WHERE name = 'Plants'), 'Water sparingly, allowing the orchid to dry out between waterings. Place in bright, indirect light - never direct sunlight. Feed with orchid fertilizer monthly and increase humidity by misting or using a pebble tray.'),

('Succulent Garden', 'A charming arrangement of various succulents in a decorative container. These drought-tolerant plants are known for their unique shapes and textures, creating a living artwork that\'s easy to maintain.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fplants%2FPlants%20(3).jpeg?alt=media&token=44a3a263-ad30-4139-9bb6-59c15bd1d8bc', 34.99, 25, (SELECT id FROM categories WHERE name = 'Plants'), 'Water sparingly, allowing soil to dry completely between waterings. Provide plenty of bright, indirect light. Succulents do best in well-draining soil and pots with drainage holes. Fertilize lightly during spring and summer.'),

('Lush Fern Plant', 'A vibrant, lush fern in a decorative pot. With its graceful, arching fronds, this classic houseplant brings a touch of the forest into your home, creating a peaceful, natural atmosphere.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2Fplants%2FPlants%20(4).jpeg?alt=media&token=e4a69ffa-ecd7-4ff5-b4aa-f6229aef36bb', 29.99, 18, (SELECT id FROM categories WHERE name = 'Plants'), 'Keep soil consistently moist but not soggy. Ferns love humidity - mist frequently or place on a pebble tray with water. Position in bright, indirect light away from drafts. Feed monthly with diluted houseplant fertilizer during growing season.');

-- Seasonal products
INSERT INTO products (name, description, picture, price, stock, category_id, care_instructions) VALUES
('Spring Tulip Medley', 'A fresh and colorful arrangement featuring seasonal tulips in various hues. This cheerful arrangement captures the essence of spring and renewal.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FSeasonal%2FSeasonal%20(1).jpeg?alt=media&token=6c79292e-f069-41f8-ad3b-d398e39f0495', 49.99, 20, (SELECT id FROM categories WHERE name = 'Seasonal'), 'Tulips continue to grow in the vase and are sensitive to heat. Keep in cool location away from direct sunlight and heat sources. Change water every other day and trim stems as needed.'),

('Summer Garden Arrangement', 'A vibrant arrangement featuring the season\'s best summer blooms in bright, cheerful colors. This arrangement brings the joy and warmth of summer gardens into any space.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FSeasonal%2FSeasonal%20(2).jpeg?alt=media&token=130326c0-9ab0-4bc8-b525-0e3ea1c1d365', 59.99, 15, (SELECT id FROM categories WHERE name = 'Seasonal'), 'Summer flowers appreciate cool water and locations away from direct sun and heat. Change water every 2 days and trim stems at an angle to maximize water uptake.'),

('Autumn Harvest Bouquet', 'A rich, textural arrangement showcasing the warm colors and unique elements of fall. With chrysanthemums, autumn foliage, and seasonal accents, this bouquet celebrates the harvest season.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FSeasonal%2FSeasonal%20(3).jpeg?alt=media&token=278ba7d7-70cd-424b-8670-73003d7686d7', 64.99, 12, (SELECT id FROM categories WHERE name = 'Seasonal'), 'This arrangement includes various elements with different vase lives. Remove any wilting flowers or foliage promptly. Change water every 2-3 days and keep away from ripening fruits and vegetables.'),

('Winter Wonderland Arrangement', 'An elegant arrangement featuring white blooms, evergreen accents, and subtle shimmer elements. This sophisticated design brings the serene beauty of winter indoors.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FSeasonal%2FSeasonal%20(4).jpeg?alt=media&token=afd6248d-dd06-4f03-afa8-1cf5d7ea0ddd', 69.99, 10, (SELECT id FROM categories WHERE name = 'Seasonal'), 'Keep arrangement away from heat sources and radiators, which can cause premature wilting. Change water every other day. Evergreen elements may last longer than flower blooms - feel free to refresh the arrangement by removing spent flowers.'),

('Holiday Celebration Centerpiece', 'A festive centerpiece featuring traditional holiday colors, seasonal greens, and celebratory accents. This arrangement is perfect for holiday dining tables or as a special seasonal gift.', 'https://firebasestorage.googleapis.com/v0/b/agrarian-pantry.appspot.com/o/flora-images%2FSeasonal%2FSeasonal.jpeg?alt=media&token=fa76e924-9a1f-4d87-b86b-c41a4a5b5c1e', 79.99, 8, (SELECT id FROM categories WHERE name = 'Seasonal'), 'Keep away from candles and heat sources. Check water level daily as evergreens can be thirsty. This centerpiece contains various elements with different vase lives - remove fading blooms as needed while keeping longer-lasting greens.');