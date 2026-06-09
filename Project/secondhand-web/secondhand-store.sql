-- phpMyAdmin SQL Dump
-- version 3.4.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 09, 2024 at 03:04 PM
-- Server version: 5.5.20
-- PHP Version: 5.3.10

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `secondhand-store`
--
CREATE DATABASE `secondhand-store` DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE `secondhand-store`;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

DROP TABLE IF EXISTS `tbl_users`;
CREATE TABLE IF NOT EXISTS `tbl_users` (
  `UserID` int(10) NOT NULL,
  `FullName` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `Avatar` varchar(200) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'avatar.jpg',
  `UserName` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `Password` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `Role` tinyint(1) NOT NULL,
  `Key` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

ALTER TABLE tbl_users 
MODIFY UserID INT(10) NOT NULL AUTO_INCREMENT,
ADD PRIMARY KEY (UserID);

ALTER TABLE tbl_users 
ADD Email VARCHAR(100) AFTER FullName,
ADD Phone VARCHAR(20) AFTER Email,
ADD Address TEXT AFTER Phone;



--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`UserID`, `FullName`, `UserName`, `Password`, `Role`, `Key`) VALUES
(1, 'Huỳnh Quốc Huy', 'huangguohui', 'e10adc3949ba59abbe56e057f20f883e', 1, 0),
(2, 'Nguyễn Phước Huy', 'nguyenphuochuy', 'e10adc3949ba59abbe56e057f20f883e 	', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_categories`
--

DROP TABLE IF EXISTS `tbl_categories`;
CREATE TABLE IF NOT EXISTS `tbl_categories` (
  `CategoryID` int(20) NOT NULL AUTO_INCREMENT,
  `CategoryName` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`CategoryID`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=7 ;

--
-- Dumping data for table `tbl_categories`
--

INSERT INTO `tbl_categories` (`CategoryID`, `CategoryName`) VALUES
(1, 'Clothing'),
(2, 'Electronics'),
(3, 'Furniture'),
(4, 'Book'),
(5, 'Toys'),
(6, 'Sports');
-- --------------------------------------------------------

--
-- Table structure for table `tbl_products`
--

DROP TABLE IF EXISTS `tbl_products`;
CREATE TABLE IF NOT EXISTS `tbl_products` (
  `ProductID` int(10) NOT NULL AUTO_INCREMENT,
  `ProductCode` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `ProductName` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `CategoryID` int(20) NOT NULL,
  `Price` int(10) NOT NULL,
  `Quantity` int(10) NOT NULL,

  `Discount` int(4) NOT NULL,
  `Description` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `Image` varchar(200) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'product_default.jpg',
  `Config` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `View` int(11) NOT NULL,
  `PurchaseDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `PurchaseCount` int(11) NOT NULL DEFAULT '0',
  `FavoriteCount` int(11) NOT NULL DEFAULT '0',
  `Status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1 = Còn hàng, 0 = Hết hàng',
  PRIMARY KEY (`ProductID`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=46 ;

--
-- Dumping data for table `tbl_products`
--


CREATE TABLE tbl_orders (
    OrderID INT AUTO_INCREMENT PRIMARY KEY,
    OrderDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    UserID INT,
    Address TEXT,
    Status VARCHAR(50) DEFAULT 'Pending',
    TotalAmount DECIMAL(12, 2),   
    FOREIGN KEY (UserID) REFERENCES tbl_users(UserID)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);


CREATE TABLE tbl_order_items (
    OrderItemID INT AUTO_INCREMENT PRIMARY KEY,
    OrderID INT,
    ProductID INT(10),
    ProductName VARCHAR(255),
    Price DECIMAL(12, 2),
    Quantity INT,
    FOREIGN KEY (OrderID) REFERENCES tbl_orders(OrderID),
    FOREIGN KEY (ProductID) REFERENCES tbl_products(ProductID)
        ON UPDATE CASCADE ON DELETE SET NULL
);


--
-- Table structure for table `tbl_products`
--
INSERT INTO tbl_products (ProductCode, ProductName, Description, Price, Quantity, Image, CategoryID) VALUES
('CL001', 'Vintage Denim Jacket', 'Classic blue denim jacket, slightly faded, size M.', 25.00, 5, 'denim_jacket.jpg', 1),
('CL002', 'Casual Cotton T-Shirt', 'Soft cotton t-shirt in white, size L, barely worn.', 8.00, 10, 'cotton_tshirt.jpg', 1),
('CL003', 'Leather Biker Jacket', 'Black faux leather jacket with zippered pockets, size M.', 30.00, 2, 'leather_jacket.jpg', 1),
('CL004', 'Floral Summer Dress', 'Lightweight floral dress, size S, perfect for warm weather.', 15.00, 3, 'summer_dress.jpg', 1),
('CL005', 'Woolen Cardigan', 'Thick wool cardigan in gray, size L.', 20.00, 4, 'wool_cardigan.jpg', 1),
('CL006', 'Plaid Flannel Shirt', 'Red and black plaid flannel shirt, size M.', 12.00, 6, 'flannel_shirt.jpg', 1),
('CL007', 'High-Waisted Jeans', 'Dark blue jeans, high-rise fit, size 28.', 18.00, 7, 'highwaist_jeans.jpg', 1),
('CL008', 'Sport Hoodie', 'Comfortable gray hoodie with front pocket, size XL.', 22.00, 3, 'sport_hoodie.jpg', 1),
('CL009', 'Cargo Pants', 'Beige cargo pants with multiple pockets, size 32.', 17.00, 5, 'cargo_pants.jpg', 1),
('CL010', 'Basic Black Leggings', 'Stretchy black leggings, suitable for gym or casual wear.', 10.00, 8, 'black_leggings.jpg', 1),
('CL011', 'Knitted Scarf', 'Long woolen scarf, handmade, in navy blue.', 7.00, 12, 'knitted_scarf.jpg', 1),
('CL012', 'Oversized Sweatshirt', 'Thick oversized sweatshirt in pastel pink.', 14.00, 4, 'oversized_sweatshirt.jpg', 1),
('CL013', 'Trench Coat', 'Beige trench coat with belt, size M.', 35.00, 2, 'trench_coat.jpg', 1),
('CL014', 'Graphic Print Tee', 'Black t-shirt with retro graphic design.', 9.00, 6, 'graphic_tee.jpg', 1),
('CL015', 'Slim Fit Blazer', 'Navy blue blazer for casual or formal wear.', 28.00, 3, 'slim_blazer.jpg', 1),
('CL016', 'Jogger Pants', 'Gray jogger pants with drawstring waist.', 13.00, 5, 'jogger_pants.jpg', 1),
('CL017', 'Boho Maxi Skirt', 'Flowy maxi skirt with floral bohemian print.', 16.00, 4, 'boho_skirt.jpg', 1),
('CL018', 'Puffer Jacket', 'Warm puffer jacket in olive green, size L.', 29.00, 2, 'puffer_jacket.jpg', 1),
('CL019', 'Denim Overalls', 'Vintage blue denim overalls, size M.', 24.00, 3, 'denim_overalls.jpg', 1),
('CL020', 'Striped Polo Shirt', 'Navy and white striped polo, size L.', 11.00, 7, 'striped_polo.jpg', 1);
-- -------------------------------------------------------

INSERT INTO tbl_products (ProductCode, ProductName, Description, Price, Quantity, Image, CategoryID) VALUES
('EL001', 'Wireless Bluetooth Speaker', 'Portable speaker with deep bass and 8-hour battery life.', 35.00, 5, 'bluetooth_speaker.jpg', 2),
('EL002', 'Smartphone Samsung Galaxy S9', 'Used Samsung Galaxy S9, 64GB, minor scratches.', 120.00, 2, 'galaxy_s9.jpg', 2),
('EL003', 'Noise Cancelling Headphones', 'Over-ear headphones with ANC and mic.', 60.00, 4, 'headphones.jpg', 2),
('EL004', 'LED Monitor 24 Inch', 'Full HD LED monitor, excellent condition.', 75.00, 3, 'monitor_24inch.jpg', 2),
('EL005', 'Smartwatch Series 3', 'Apple Watch Series 3, 42mm, refurbished.', 90.00, 2, 'smartwatch.jpg', 2),
('EL006', 'External Hard Drive 1TB', 'Seagate USB 3.0 external hard disk.', 45.00, 6, 'external_hdd.jpg', 2),
('EL007', 'Digital Camera Canon IXUS', 'Compact 16MP digital camera, good for travel.', 55.00, 3, 'canon_camera.jpg', 2),
('EL008', 'USB-C Power Bank 10000mAh', 'Fast-charging power bank with dual ports.', 20.00, 7, 'powerbank.jpg', 2),
('EL009', 'Gaming Mouse RGB', 'Ergonomic gaming mouse with adjustable DPI.', 18.00, 10, 'gaming_mouse.jpg', 2),
('EL010', 'Laptop Lenovo ThinkPad X250', 'Used ThinkPad, i5 processor, 8GB RAM, 256GB SSD.', 180.00, 2, 'thinkpad_x250.jpg', 2),
('EL011', 'Smart TV 32 Inch', 'Full HD smart TV with remote control.', 130.00, 2, 'smart_tv.jpg', 2),
('EL012', 'Wireless Keyboard & Mouse', 'Combo with long battery life and silent keys.', 25.00, 5, 'keyboard_mouse.jpg', 2),
('EL013', 'Tablet Samsung Galaxy Tab A', 'Android tablet, 10-inch screen, lightly used.', 110.00, 3, 'tablet_tabA.jpg', 2),
('EL014', 'LED Desk Lamp USB Rechargeable', 'Adjustable lamp with touch control and dimmer.', 15.00, 6, 'desk_lamp.jpg', 2),
('EL015', 'GoPro Hero 5', 'Waterproof action camera with accessories.', 140.00, 2, 'gopro_hero5.jpg', 2),
('EL016', 'VR Headset', 'Entry-level VR headset compatible with Android.', 30.00, 4, 'vr_headset.jpg', 2),
('EL017', 'Mini Projector', 'Portable projector with HDMI input.', 55.00, 3, 'mini_projector.jpg', 2),
('EL018', 'Wireless Router TP-Link', 'Dual-band Wi-Fi router, like new.', 28.00, 4, 'router_tplink.jpg', 2),
('EL019', 'Digital Alarm Clock', 'LED display clock with USB charging.', 12.00, 5, 'alarm_clock.jpg', 2),
('EL020', 'Smart Plug Wi-Fi', 'Remote control smart socket via mobile app.', 10.00, 8, 'smart_plug.jpg', 2);
-- -------------------------------------------------------

INSERT INTO tbl_products (ProductCode, ProductName, Description, Price, Quantity, Image, CategoryID) VALUES
('FU001', 'Wooden Coffee Table', 'Solid oak coffee table, slightly used.', 60.00, 2, 'coffee_table.jpg', 3),
('FU002', 'Office Chair Ergonomic', 'Adjustable chair with lumbar support.', 45.00, 3, 'office_chair.jpg', 3),
('FU003', 'Bookshelf 5 Tiers', 'Tall wooden bookshelf with 5 shelves.', 40.00, 2, 'bookshelf.jpg', 3),
('FU004', 'Dining Table Set', 'Round table with 4 chairs, dark brown.', 120.00, 1, 'dining_set.jpg', 3),
('FU005', 'Sofa Bed Convertible', 'Gray fabric sofa that converts into a bed.', 150.00, 1, 'sofa_bed.jpg', 3),
('FU006', 'Bedside Table', 'Compact nightstand with drawer.', 25.00, 4, 'bedside_table.jpg', 3),
('FU007', 'Wardrobe 2 Doors', 'Spacious wooden wardrobe with mirror.', 90.00, 1, 'wardrobe.jpg', 3),
('FU008', 'Recliner Chair', 'Soft padded recliner with manual adjustment.', 85.00, 2, 'recliner.jpg', 3),
('FU009', 'Kitchen Cabinet', 'White cabinet with multiple compartments.', 70.00, 1, 'kitchen_cabinet.jpg', 3),
('FU010', 'Folding Table', 'Lightweight foldable table, easy to store.', 18.00, 6, 'folding_table.jpg', 3),
('FU011', 'Bean Bag Chair', 'Comfortable large bean bag in blue.', 20.00, 5, 'bean_bag.jpg', 3),
('FU012', 'TV Stand', 'Modern TV stand with glass shelves.', 50.00, 2, 'tv_stand.jpg', 3),
('FU013', 'Wall Mounted Shelf', 'Set of 3 floating shelves, black.', 22.00, 6, 'wall_shelves.jpg', 3),
('FU014', 'Study Desk', 'Compact study desk with drawer.', 38.00, 3, 'study_desk.jpg', 3),
('FU015', 'Kids Table Set', 'Small colorful table with 2 chairs.', 30.00, 2, 'kids_table.jpg', 3),
('FU016', 'Rocking Chair', 'Traditional wooden rocking chair.', 55.00, 1, 'rocking_chair.jpg', 3),
('FU017', 'Vanity Table with Mirror', 'White vanity table and stool.', 65.00, 2, 'vanity_table.jpg', 3),
('FU018', 'Hallway Bench', 'Entryway bench with storage.', 40.00, 3, 'hallway_bench.jpg', 3),
('FU019', 'Glass Coffee Table', 'Tempered glass top with metal frame.', 48.00, 2, 'glass_table.jpg', 3),
('FU020', 'Shoe Rack', 'Tiered shoe rack for 12 pairs.', 16.00, 5, 'shoe_rack.jpg', 3);

INSERT INTO tbl_products (ProductCode, ProductName, Description, Price, Quantity, Image, CategoryID) VALUES
('BK001', 'The Great Gatsby', 'Classic novel by F. Scott Fitzgerald.', 10.00, 5, 'great_gatsby.jpg', 4),
('BK002', 'To Kill a Mockingbird', 'Harper Lee\'s Pulitzer Prize-winning novel.', 12.00, 3, 'to_kill_a_mockingbird.jpg', 4),
('BK003', '1984 by George Orwell', 'Dystopian novel about totalitarianism.', 15.00, 2, '1984.jpg', 4),
('BK004', 'Pride and Prejudice', 'Jane Austen\'s classic romance novel.', 8.00, 6, 'pride_and_prejudice.jpg', 4),
('BK005', 'The Catcher in the Rye', 'Novel by J.D. Salinger about teenage angst.', 11.00, 4, 'catcher_in_the_rye.jpg', 4),
('BK006', 'The Alchemist', 'Inspirational novel by Paulo Coelho.', 14.00, 3, 'the_alchemist.jpg', 4),
('BK007', 'Brave New World', 'Aldous Huxley\'s dystopian novel.', 13.00, 5, 'brave_new_world.jpg', 4),
('BK008', 'The Hobbit', 'Fantasy novel by J.R.R. Tolkien.', 10.00, 7, 'the_hobbit.jpg', 4),
('BK009', 'Harry Potter and the Sorcerer\'s Stone', 'First book in the Harry Potter series.', 20.00, 2, 'harry_potter1.jpg', 4),
('BK010', 'The Da Vinci Code', 'Thriller novel by Dan Brown.', 18.00, 3, 'da_vinci_code.jpg', 4),
('BK011', 'The Fault in Our Stars', 'Young adult novel by John Green.', 12.00, 5, 'fault_in_our_stars.jpg', 4),
('BK012', 'The Hunger Games', 'Dystopian novel by Suzanne Collins.', 15.00, 4, 'hunger_games.jpg', 4),
('BK013', 'The Book Thief', 'Historical novel by Markus Zusak.', 14.00, 3, 'book_thief.jpg', 4),
('BK014', 'The Kite Runner', 'Novel by Khaled Hosseini about friendship.', 16.00, 2, 'kite_runner.jpg', 4),
('BK015', 'The Fault in Our Stars', 'Young adult novel by John Green.', 12.00, 5, 'fault_in_our_stars.jpg', 4);

INSERT INTO tbl_products (ProductCode, ProductName, Description, Price, Quantity, Image, CategoryID) VALUES
('SP001', 'Basketball Size 7', 'Indoor/outdoor basketball, standard size.', 15.00, 5, 'basketball.jpg', 6),
('SP002', 'Football (Soccer Ball)', 'FIFA size 5 soccer ball.', 12.00, 6, 'football.jpg', 6),
('SP003', 'Tennis Racket Wilson', 'Used racket with good grip.', 25.00, 3, 'tennis_racket.jpg', 6),
('SP004', 'Yoga Mat', 'Non-slip yoga mat, 6mm thick.', 10.00, 7, 'yoga_mat.jpg', 6),
('SP005', 'Skipping Rope', 'Adjustable speed jump rope.', 5.50, 8, 'skipping_rope.jpg', 6),
('SP006', 'Dumbbell Set 10kg', 'Pair of adjustable dumbbells.', 30.00, 4, 'dumbbells.jpg', 6),
('SP007', 'Cycling Helmet', 'Lightweight bike helmet, medium size.', 18.00, 2, 'helmet.jpg', 6),
('SP008', 'Running Shoes Nike', 'Size 42 running shoes, lightly used.', 35.00, 2, 'running_shoes.jpg', 6),
('SP009', 'Badminton Shuttlecock Pack', 'Pack of 12 feather shuttles.', 7.00, 5, 'shuttlecock.jpg', 6),
('SP010', 'Water Bottle 1L', 'Insulated sports bottle.', 6.00, 10, 'water_bottle.jpg', 6),
('SP011', 'Punching Bag', 'Heavy-duty punching bag, used.', 45.00, 1, 'punching_bag.jpg', 6),
('SP012', 'Table Tennis Paddle Set', '2 paddles and 3 balls.', 9.00, 6, 'pingpong_set.jpg', 6),
('SP013', 'Swimming Goggles', 'Anti-fog swimming goggles.', 6.00, 4, 'swim_goggles.jpg', 6),
('SP014', 'Resistance Bands', 'Set of 5 resistance bands.', 8.00, 6, 'resistance_bands.jpg', 6),
('SP015', 'Camping Tent 2-Person', 'Lightweight tent for outdoor use.', 50.00, 2, 'camping_tent.jpg', 6),
('SP016', 'Hiking Backpack', '40L backpack with rain cover.', 28.00, 3, 'hiking_bag.jpg', 6),
('SP017', 'Fitness Tracker Band', 'Simple fitness tracker with step counter.', 15.00, 4, 'fitness_band.jpg', 6),
('SP018', 'Baseball Glove', 'Right-handed glove, adult size.', 20.00, 2, 'baseball_glove.jpg', 6),
('SP019', 'Roller Skates', 'Adjustable size, pink color.', 35.00, 2, 'roller_skates.jpg', 6),
('SP020', 'Archery Set (Beginner)', 'Bow and 3 arrows, basic set.', 40.00, 1, 'archery_set.jpg', 6);
-- -------------------------------------------------------

INSERT INTO tbl_products (ProductCode, ProductName, Description, Price, Quantity, Image, CategoryID) VALUES
('TO001', 'Lego Classic Set', 'Large set with 1000+ pieces.', 50.00, 3, 'lego_classic.jpg', 5),
('TO002', 'Wooden Puzzle 1000 Pieces', 'Beautiful landscape puzzle.', 20.00, 5, 'wooden_puzzle.jpg', 5),
('TO003', 'Remote Control Car', 'Fast RC car with rechargeable battery.', 30.00, 4, 'rc_car.jpg', 5),
('TO004', 'Board Game Monopoly', 'Classic board game for family fun.', 25.00, 2, 'monopoly.jpg', 5),
('TO005', 'Dollhouse Kit', 'DIY dollhouse with furniture.', 40.00, 1, 'dollhouse.jpg', 5),
('TO006', 'Action Figure Set', 'Set of 5 action figures.', 15.00, 6, 'action_figures.jpg', 5),
('TO007', 'Jigsaw Puzzle - World Map', '2000 pieces world map puzzle.', 22.00, 3, 'world_map_puzzle.jpg', 5),
('TO008', 'Kids Art Supplies Set', 'Includes crayons, markers and paper.', 10.00, 8, 'art_supplies.jpg', 5),
('TO009', 'Kinetic Sand Set', 'Moldable sand for creative play.', 12.00, 7, 'kinetic_sand.jpg', 5),
('TO010', 'Educational Science Kit', 'Fun experiments for kids aged 8-12.', 35.00, 2, 'science_kit.jpg', 5),
('TO011', 'Wooden Train Set', 'Classic wooden train set with tracks.', 28.00, 3, 'train_set.jpg', 5),
('TO012', 'Puzzle Cube (Rubik\'s)', '3x3 Rubik\'s cube for brain training.', 8.00, 10, 'rubiks_cube.jpg', 5),
('TO013', 'Outdoor Play Tent for Kids', 'Colorful play tent for indoor/outdoor use.', 18.00, 4, 'play_tent.jpg', 5);

INSERT INTO tbl_products (ProductCode, ProductName, Description, Price, Quantity, Image, CategoryID) VALUES
('TO014', 'Kids Bicycle 16 Inch', 'Colorful bike for kids aged 4-7.', 80.00, 2, 'kids_bike.jpg', 5),
('TO015', 'Remote Control Drone', 'Quadcopter with HD camera.', 120.00, 1, 'drone.jpg', 5),
('TO016', 'Magic Set for Kids', 'Includes tricks and instructions.', 15.00, 6, 'magic_set.jpg', 5),
('TO017', 'Kids Gardening Kit', 'Tools and seeds for little gardeners.', 12.00, 8, 'gardening_kit.jpg', 5),
('TO018', 'Play-Doh Set', 'Includes molds and tools.', 10.00, 10, 'play_doh.jpg', 5),
('TO019', 'Kids Musical Instruments Set', 'Includes xylophone and maracas.', 20.00, 4, 'musical_instruments.jpg', 5),
('TO020', 'Outdoor Sports Set (Frisbee & Ball)', 'Includes frisbee and beach ball.', 15.00, 5, 'sports_set.jpg', 5);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
