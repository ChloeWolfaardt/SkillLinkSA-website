CREATE DATABASE skilllinksa;
USE skilllinksa;


CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    phone VARCHAR(20),
    profile_photo VARCHAR(255),
    skills TEXT,
    role VARCHAR(20) DEFAULT 'user',
    id_verified VARCHAR(10) DEFAULT 'No',
    points INT DEFAULT 0
);


CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_name VARCHAR(100),
    category VARCHAR(50),
    description TEXT,
    price DECIMAL(10,2),
    approved VARCHAR(10) DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);


CREATE TABLE reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT,
    reviewer_name VARCHAR(100),
    rating INT,
    comment TEXT,
    FOREIGN KEY (service_id) REFERENCES services(service_id)
);


CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(30) DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (service_id) REFERENCES services(service_id)
);


CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    service_id INT,
    user_id INT,
    payer_name VARCHAR(100),
    amount DECIMAL(10,2),
    payment_status VARCHAR(30) DEFAULT 'Held in Escrow',
    FOREIGN KEY (service_id) REFERENCES services(service_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);


