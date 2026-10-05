CREATE TABLE IF NOT EXISTS users (
    user_id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('owner', 'employee') NOT NULL DEFAULT 'owner',
    phone_number VARCHAR(255) NOT NULL,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS supplier (
    supplier_id INT(11) NOT NULL AUTO_INCREMENT,
    supplier_name VARCHAR(255) NOT NULL,
    name_company VARCHAR(255) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    PRIMARY KEY (supplier_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product (
    product_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_code VARCHAR(60) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    min_stock DECIMAL(12, 3) NOT NULL DEFAULT 0,
    base_unit VARCHAR(60) NOT NULL,
    purchase_unit VARCHAR(60) NOT NULL,
    unit_price DECIMAL(12, 2) NOT NULL DEFAULT 0,
    description TEXT NOT NULL,
    quantity_perunit DECIMAL(12, 3) NOT NULL DEFAULT 1,
    category VARCHAR(100) NOT NULL,
    stock DECIMAL(12, 3) NOT NULL DEFAULT 0,
    PRIMARY KEY (product_id),
    UNIQUE KEY uq_product_code (product_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_supplier (
    product_id INT UNSIGNED NOT NULL,
    supplier_id INT(11) NOT NULL,
    PRIMARY KEY (product_id, supplier_id),
    CONSTRAINT fk_product_supplier_product
        FOREIGN KEY (product_id) REFERENCES product (product_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_product_supplier_supplier
        FOREIGN KEY (supplier_id) REFERENCES supplier (supplier_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stock_in (
    stock_in_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    transaction_code VARCHAR(40) NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    supplier_id INT(11) NOT NULL,
    user_id INT(11) NULL,
    quantity DECIMAL(12, 3) NOT NULL,
    purchase_unit VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (stock_in_id),
    UNIQUE KEY uq_stock_in_transaction_code (transaction_code),
    KEY idx_stock_in_product (product_id),
    KEY idx_stock_in_supplier (supplier_id),
    KEY idx_stock_in_user (user_id),
    CONSTRAINT fk_stock_in_product
        FOREIGN KEY (product_id) REFERENCES product (product_id),
    CONSTRAINT fk_stock_in_supplier
        FOREIGN KEY (supplier_id) REFERENCES supplier (supplier_id),
    CONSTRAINT fk_stock_in_user
        FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stock_out (
    stock_out_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    transaction_code VARCHAR(40) NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    user_id INT(11) NULL,
    quantity DECIMAL(12, 3) NOT NULL,
    reason VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price_stock_out DECIMAL(12, 2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (stock_out_id),
    UNIQUE KEY uq_stock_out_transaction_code (transaction_code),
    KEY idx_stock_out_product (product_id),
    KEY idx_stock_out_user (user_id),
    CONSTRAINT fk_stock_out_product
        FOREIGN KEY (product_id) REFERENCES product (product_id),
    CONSTRAINT fk_stock_out_user
        FOREIGN KEY (user_id) REFERENCES users (user_id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;