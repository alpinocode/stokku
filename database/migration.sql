CREATE TABLE IF NOT EXISTS users (
    user_id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('owner', 'employee') NOT NULL DEFAULT 'owner',
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS suppliers (
    supplier_id INT NOT NULL AUTO_INCREMENT,
    name_company VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    PRIMARY KEY (supplier_id),
    KEY idx_supplier_name (name_company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
    category_id INT NOT NULL AUTO_INCREMENT,
    category_code VARCHAR(60) NOT NULL,
    category_name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    PRIMARY KEY (category_id),
    UNIQUE KEY uq_category_code (category_code),
    UNIQUE KEY uq_category_name (category_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    product_id INT NOT NULL AUTO_INCREMENT,
    category_id INT NOT NULL,
    product_code VARCHAR(60) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    unit_price DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    base_unit VARCHAR(60) NOT NULL,
    purchase_unit VARCHAR(60) NOT NULL,
    quantity_perunit INT NOT NULL DEFAULT 1,
    stock INT NOT NULL DEFAULT 0,
    min_stock INT NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    PRIMARY KEY (product_id),
    FOREIGN KEY (category_id) REFERENCES categories (category_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uq_product_code (product_code),
    KEY idx_product_stock (stock, min_stock),
    KEY idx_product_name (product_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_supplier (
    supplier_id INT NOT NULL,
    product_id INT NOT NULL,
    PRIMARY KEY (product_id, supplier_id),
    CONSTRAINT fk_product_supplier_product
        FOREIGN KEY (product_id) REFERENCES products (product_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_product_supplier_supplier
        FOREIGN KEY (supplier_id) REFERENCES suppliers (supplier_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stock_ins (
    stock_in_id INT NOT NULL AUTO_INCREMENT,
    product_id INT NOT NULL,
    supplier_id INT NOT NULL,
    user_id INT NULL,
    transaction_code VARCHAR(40) NOT NULL,
    price_stock_in DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    quantity INT NOT NULL,
    transaction_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    description TEXT NOT NULL,
    PRIMARY KEY (stock_in_id),
    UNIQUE KEY uq_stock_in_transaction_code (transaction_code),
    KEY idx_stock_in_product (product_id),
    KEY idx_stock_in_supplier (supplier_id),
    KEY idx_stock_in_user (user_id),
    KEY idx_stock_in_date (transaction_date),
    KEY idx_stock_in_product_date (product_id, transaction_date),
    KEY idx_stock_in_product_code (product_id, transaction_code),
    CONSTRAINT fk_stock_in_product
        FOREIGN KEY (product_id) REFERENCES products (product_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_stock_in_supplier
        FOREIGN KEY (supplier_id) REFERENCES suppliers (supplier_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_stock_in_user
        FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stock_outs (
    stock_out_id INT NOT NULL AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT NULL,
    transaction_code VARCHAR(40) NOT NULL,
    quantity INT NOT NULL,
    price_stock_out DECIMAL(15, 2) NOT NULL DEFAULT 0.00,
    transaction_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    description TEXT NOT NULL,
    reason ENUM('sold', 'expired', 'damaged') NOT NULL,
    PRIMARY KEY (stock_out_id),
    UNIQUE KEY uq_stock_out_transaction_code (transaction_code),
    KEY idx_stock_out_product (product_id),
    KEY idx_stock_out_user (user_id),
    KEY idx_stock_out_date (transaction_date),
    KEY idx_stock_out_reason_date (reason, transaction_date),
    KEY idx_stock_out_product_date (product_id, transaction_date),
    CONSTRAINT fk_stock_out_product
        FOREIGN KEY (product_id) REFERENCES products (product_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_stock_out_user
        FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name, email, phone_number, password, role) VALUES
('Owner StokKu', 'owner@stokku.com', '081234567890', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'owner'),
('Budi Santoso', 'budi@stokku.com', '081234567891', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Siti Aminah', 'siti@stokku.com', '081234567892', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Andi Wijaya', 'andi@stokku.com', '081234567893', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Dewi Lestari', 'dewi@stokku.com', '081234567894', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Rizky Pratama', 'rizky@stokku.com', '081234567895', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Putri Maharani', 'putri@stokku.com', '081234567896', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Hendra Kusuma', 'hendra@stokku.com', '081234567897', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Nadia Safitri', 'nadia@stokku.com', '081234567898', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Fajar Nugroho', 'fajar@stokku.com', '081234567899', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Rina Oktaviani', 'rina@stokku.com', '081234567800', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee'),
('Dimas Saputra', 'dimas@stokku.com', '081234567801', '$2y$12$7BAwx34JLagZ/uvHNiXTK.tdYlTM9pmkjEDEhrG05Phm17fXVP9aa', 'employee');

INSERT INTO suppliers (name_company, contact_person, phone_number) VALUES
('PT Sumber Makmur Abadi', 'Agus Setiawan', '0215551234'),
('CV Berkah Jaya Mandiri', 'Rudi Hartono', '0228889999'),
('UD Pangan Utama Sejahtera', 'Slamet Riyadi', '0317778888'),
('PT Indofood Distribusi Nusantara', 'Maya Kartika', '0215552345'),
('CV Tirta Segar Indonesia', 'Bambang Pamungkas', '0247771122'),
('PT Surya Sembako Jaya', 'Sri Wahyuni', '0318883344'),
('UD Karya Mandiri Grosir', 'Dedi Mulyadi', '0227774455'),
('PT Prima Boga Sentosa', 'Lina Marlina', '0216665566'),
('CV Harapan Baru Logistik', 'Tono Sudjatmiko', '0274556677'),
('PT Nusantara Agro Makmur', 'Yuniarti Putri', '0315557788'),
('CV Sentosa Abadi Distributor', 'Herianto Tan', '0214448899'),
('UD Mitra Usaha Pangan', 'Kurniawan Adi', '0246669900');

INSERT INTO categories (category_code, category_name, description) VALUES
('CAT-2026-001', 'Makanan Ringan', 'Produk makanan ringan dan snack siap konsumsi'),
('CAT-2026-002', 'Minuman Segar', 'Berbagai jenis minuman kemasan dan botol'),
('CAT-2026-003', 'Kebutuhan Pokok', 'Sembako dan kebutuhan dapur sehari-hari'),
('CAT-2026-004', 'Bumbu Dapur', 'Rempah, penyedap rasa, dan saus masakan'),
('CAT-2026-005', 'Produk Susu', 'Susu UHT, susu kental manis, dan olahan susu'),
('CAT-2026-006', 'Mie & Pasta', 'Mie instan, bihun, dan pasta kering'),
('CAT-2026-007', 'Kopi & Teh', 'Kopi bubuk, kopi sachet, dan teh celup'),
('CAT-2026-008', 'Perawatan Tubuh', 'Sabun mandi, sampo, dan pasta gigi'),
('CAT-2026-009', 'Kebersihan Rumah', 'Detergen, pembersih lantai, dan cairan cuci piring'),
('CAT-2026-010', 'Makanan Kaleng', 'Sarden, kornet, dan buah kalengan'),
('CAT-2026-011', 'Roti & Kue', 'Roti tawar, biskuit, dan kue kering kemasan'),
('CAT-2026-012', 'Minyak & Mentega', 'Minyak goreng, margarin, dan mentega');

INSERT INTO products (category_id, product_code, product_name, unit_price, base_unit, purchase_unit, quantity_perunit, stock, min_stock, description) VALUES
(1, 'BRG-2026-001', 'Keripik Singkong Balado 250g', 12000.00, 'Pcs', 'Dus', 24, 150, 10, 'Keripik singkong renyah bumbu balado pedas manis'),
(2, 'BRG-2026-002', 'Teh Botol Melati 350ml', 3500.00, 'Pcs', 'Karton', 24, 240, 20, 'Minuman teh melati segar dalam kemasan botol'),
(3, 'BRG-2026-003', 'Beras Premium 5kg', 65000.00, 'Karung', 'Karung', 1, 45, 5, 'Beras putih pulen kualitas premium'),
(3, 'BRG-2026-004', 'Gula Pasir Putih 1kg', 17500.00, 'Pcs', 'Bal', 20, 80, 15, 'Gula pasir kristal putih kemasan 1kg'),
(12, 'BRG-2026-005', 'Minyak Goreng Sawit 2L', 36000.00, 'Pcs', 'Dus', 6, 60, 12, 'Minyak goreng sawit jernih kemasan pouch 2 liter'),
(6, 'BRG-2026-006', 'Mie Instan Goreng 85g', 3200.00, 'Pcs', 'Dus', 40, 320, 40, 'Mie instan goreng rasa original'),
(4, 'BRG-2026-007', 'Kecap Manis Botol 600ml', 22000.00, 'Botol', 'Dus', 12, 36, 10, 'Kecap manis kedelai hitam kemasan botol'),
(5, 'BRG-2026-008', 'Susu UHT Full Cream 1L', 19500.00, 'Pcs', 'Karton', 12, 48, 12, 'Susu UHT murni kemasan kotak 1 liter'),
(7, 'BRG-2026-009', 'Kopi Bubuk Hitam 165g', 15000.00, 'Pcs', 'Dus', 24, 9, 10, 'Kopi bubuk murni aroma kuat'),
(8, 'BRG-2026-010', 'Sabun Mandi Cair 450ml', 24000.00, 'Pcs', 'Dus', 12, 30, 8, 'Sabun mandi cair antibakteri kemasan refill'),
(9, 'BRG-2026-011', 'Detergen Bubuk 800g', 21000.00, 'Pcs', 'Dus', 12, 0, 10, 'Detergen bubuk pembersih noda membandel'),
(10, 'BRG-2026-012', 'Sarden Saus Tomat 425g', 23500.00, 'Kaleng', 'Dus', 24, 72, 12, 'Ikan sarden kaleng dengan saus tomat');

INSERT INTO product_supplier (supplier_id, product_id) VALUES
(1, 1),
(1, 4),
(2, 2),
(2, 8),
(3, 3),
(4, 6),
(4, 7),
(5, 2),
(6, 5),
(7, 9),
(8, 12),
(9, 10),
(10, 3),
(11, 11),
(12, 4);

INSERT INTO stock_ins (product_id, supplier_id, user_id, transaction_code, price_stock_in, quantity, transaction_date, description) VALUES
(1, 1, 1, 'SI-20261126090000-101', 240000.00, 5, '2026-11-26 09:00:00', 'Restok mingguan keripik singkong'),
(2, 2, 2, 'SI-20261126101500-102', 72000.00, 8, '2026-11-26 10:15:00', 'Pengiriman teh botol melati'),
(3, 3, 3, 'SI-20261127083000-103', 60000.00, 30, '2026-11-27 08:30:00', 'Stok beras awal bulan'),
(4, 1, 4, 'SI-20261127130000-104', 320000.00, 4, '2026-11-27 13:00:00', 'Gula pasir putih kemasan bal'),
(5, 6, 5, 'SI-20261128094500-105', 200000.00, 10, '2026-11-28 09:45:00', 'Minyak goreng sawit 2L'),
(6, 4, 2, 'SI-20261128142000-106', 112000.00, 8, '2026-11-28 14:20:00', 'Mie instan goreng dus'),
(7, 4, 6, 'SI-20261129100000-107', 240000.00, 3, '2026-11-29 10:00:00', 'Kecap manis botol 600ml'),
(8, 2, 7, 'SI-20261129153000-108', 216000.00, 4, '2026-11-29 15:30:00', 'Susu UHT karton'),
(9, 7, 3, 'SI-20261130091000-109', 324000.00, 2, '2026-11-30 09:10:00', 'Kopi bubuk hitam'),
(10, 9, 8, 'SI-20261130160000-110', 264000.00, 3, '2026-11-30 16:00:00', 'Sabun mandi cair refill'),
(11, 11, 9, 'SI-20261201085000-111', 228000.00, 2, '2026-12-01 08:50:00', 'Detergen bubuk dus'),
(12, 8, 10, 'SI-20261201112000-112', 504000.00, 3, '2026-12-01 11:20:00', 'Sarden saus tomat kaleng');

INSERT INTO stock_outs (product_id, user_id, transaction_code, quantity, price_stock_out, transaction_date, description, reason) VALUES
(1, 2, 'SO-20261126140000-201', 12, 144000.00, '2026-11-26 14:00:00', 'Penjualan grosir pelanggan toko', 'sold'),
(2, 3, 'SO-20261127110000-202', 24, 84000.00, '2026-11-27 11:00:00', 'Penjualan minuman acara kantor', 'sold'),
(3, 4, 'SO-20261127163000-203', 5, 325000.00, '2026-11-27 16:30:00', 'Penjualan beras eceran', 'sold'),
(4, 5, 'SO-20261128103000-204', 10, 175000.00, '2026-11-28 10:30:00', 'Penjualan gula pasir', 'sold'),
(5, 6, 'SO-20261128170000-205', 2, 0.00, '2026-11-28 17:00:00', 'Kemasan bocor saat pemindahan rak', 'damaged'),
(6, 2, 'SO-20261129121500-206', 40, 128000.00, '2026-11-29 12:15:00', 'Penjualan mie instan 1 dus', 'sold'),
(7, 7, 'SO-20261129180000-207', 6, 132000.00, '2026-11-29 18:00:00', 'Penjualan kecap manis', 'sold'),
(8, 8, 'SO-20261130104500-208', 4, 0.00, '2026-11-30 10:45:00', 'Susu melewati tanggal kadaluarsa', 'expired'),
(9, 3, 'SO-20261130150000-209', 15, 225000.00, '2026-11-30 15:00:00', 'Penjualan kopi bubuk', 'sold'),
(10, 9, 'SO-20261201093000-210', 6, 144000.00, '2026-12-01 09:30:00', 'Penjualan sabun mandi cair', 'sold'),
(11, 10, 'SO-20261201144500-211', 24, 504000.00, '2026-12-01 14:45:00', 'Penjualan habis stok detergen', 'sold'),
(12, 11, 'SO-20261202081500-212', 3, 0.00, '2026-12-02 08:15:00', 'Kaleng penyok tidak layak jual', 'damaged');
