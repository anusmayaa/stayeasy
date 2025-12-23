drop table bookings;
drop table marketplace_items;
drop table owner_listings;
drop table us;
CREATE TABLE us (    id SERIAL PRIMARY KEY,    name VARCHAR(100) NOT NULL,    contact VARCHAR(15) NOT NULL,    email VARCHAR(255) UNIQUE NOT NULL,    username VARCHAR(50) UNIQUE NOT NULL,    password TEXT NOT NULL,    user_type VARCHAR(20) NOT NULL,    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE owner_listings (
     id SERIAL PRIMARY KEY,
     owner_id INT NOT NULL,
     title VARCHAR(255) NOT NULL,
     description TEXT NOT NULL,
     college VARCHAR(255) NOT NULL,
     rent INT NOT NULL,
     address TEXT NOT NULL,
     facilities TEXT NOT NULL,
     contact VARCHAR(15) NOT NULL,
     FOREIGN KEY (owner_id) REFERENCES us(id) ON DELETE CASCADE
 );
 CREATE TABLE marketplace_items (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    price INT NOT NULL,
    category VARCHAR(100) NOT NULL,
    owner_name VARCHAR(100) NOT NULL,
    contact_details VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES us(id) ON DELETE CASCADE
);
CREATE TABLE bookings (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL,
    pg_title VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    rent INT NOT NULL,
    facilities TEXT NOT NULL,
    owner_name VARCHAR(255) NOT NULL,
    owner_contact VARCHAR(20) NOT NULL,
    tenant_name VARCHAR(100) NOT NULL,
    tenant_contact VARCHAR(20) NOT NULL,
    move_date DATE NOT NULL,
    accommodation_type VARCHAR(50) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES us(id) ON DELETE CASCADE
);


