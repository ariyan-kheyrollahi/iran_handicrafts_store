-- Delete the old database if it exists (so we can import this file again safely)
DROP DATABASE IF EXISTS handicrafts;
-- Create a new empty database that supports Persian letters
CREATE DATABASE handicrafts CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
-- Select the database so the next commands work inside it
USE handicrafts;

-- Create the table that stores products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price INT NOT NULL,
    short_description VARCHAR(200),
    description TEXT,
    image VARCHAR(100)
);

-- Create the table that stores registered users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Add the four products (name, price, short text, full text, image file name)
INSERT INTO products (name, price, short_description, description, image) VALUES
('کاسه سفالی لعاب‌دار', 450000, 'کاسه دست‌ساز با لعاب فیروزه‌ای', 'این کاسه با گل رس طبیعی و به‌دست هنرمند سفالگر ساخته شده و با لعاب فیروزه‌ای رنگ‌آمیزی شده است. برای سرو غذا و تزئین میز مناسب است.', 'pottery.jpg'),
('گلیم دست‌باف سنتی', 3200000, 'گلیم دست‌باف با طرح‌های اصیل', 'گلیمی که با دست و با نخ‌های رنگ‌شده طبیعی بافته شده است. طرح‌های هندسی آن یادآور هنر قدیمی بافندگان ایرانی است.', 'carpet.jpg'),
('بشقاب میناکاری', 2400000, 'بشقاب تزئینی با نقش گل و پرنده', 'بشقابی از جنس مس که با رنگ‌های مینایی و نقش گل و پرنده تزئین شده است. هر قطعه کاملاً دست‌ساز است.', 'enamel.jpg'),
('جعبه خاتم‌کاری', 2950000, 'جعبه چوبی با نقش خاتم', 'خاتم‌کاری هنر چیدن قطعات بسیار ریز چوب و استخوان در کنار هم است. این جعبه با همین روش ساخته شده است.', 'khatam.jpg');
