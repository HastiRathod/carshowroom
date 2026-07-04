-- ============================================================
-- NAPP Automobile — Updated Database Schema
-- Run this to migrate from the original schema.
-- ============================================================

-- 1. Add missing columns to model table
ALTER TABLE model
    ADD COLUMN IF NOT EXISTS price    DECIMAL(12,2) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS type     VARCHAR(30)   DEFAULT NULL;

-- 2. Add a proper primary key to vehicle table (needed for race-condition-safe booking)
ALTER TABLE vehicle
    ADD COLUMN IF NOT EXISTS v_id INT AUTO_INCREMENT PRIMARY KEY FIRST;

-- 3. Add index on vehicle.model for faster booking queries
CREATE INDEX IF NOT EXISTS idx_vehicle_model ON vehicle(model);

-- 4. Fix the sale2 table column name mismatch (original has 'carmodel' but code uses 'vehiclemodel')
ALTER TABLE sale2 CHANGE COLUMN carmodel vehiclemodel INT NOT NULL;

-- 5. Add foreign key from sale2 to model
ALTER TABLE sale2
    ADD CONSTRAINT fk_sale_model
    FOREIGN KEY (vehiclemodel) REFERENCES model(model)
    ON DELETE RESTRICT ON UPDATE CASCADE;

-- 6. Add foreign key from sale2 to customer
ALTER TABLE sale2
    ADD CONSTRAINT fk_sale_customer
    FOREIGN KEY (customer_id) REFERENCES customer(c_id)
    ON DELETE RESTRICT ON UPDATE CASCADE;

-- 7. Migrate admin password to bcrypt.
--    'admin' hashed with password_hash('admin', PASSWORD_BCRYPT)
--    CHANGE THIS PASSWORD IMMEDIATELY IN PRODUCTION.
UPDATE admin
SET admin_pass = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE admin_name = 'admin';

-- Note: The hash above is bcrypt for 'admin'. Run this one-time PHP snippet
-- to generate a hash for your own password:
-- echo password_hash('YOUR_NEW_PASSWORD', PASSWORD_BCRYPT);

-- 8. Populate some sample prices (so the UI shows prices)
UPDATE model SET price = 5200000  WHERE name = 'Land Cruiser Prado';
UPDATE model SET price = 3800000  WHERE name = 'Fortuner';
UPDATE model SET price = 4500000  WHERE name = 'Camry';
UPDATE model SET price = 2100000  WHERE name = 'Innova Crysta';
UPDATE model SET price = 900000   WHERE name = 'Etios Cross';
UPDATE model SET price = 25000000 WHERE name = 'R8';
UPDATE model SET price = 8200000  WHERE name = 'Q7';
UPDATE model SET price = 18000000 WHERE name = 'RS7';
UPDATE model SET price = 14500000 WHERE name = 'A8';
UPDATE model SET price = 6500000  WHERE name = 'TT';
UPDATE model SET price = 19500000 WHERE name = 'M4';
UPDATE model SET price = 12000000 WHERE name = 'X6';
UPDATE model SET price = 13500000 WHERE name = 'i8';
UPDATE model SET price = 15000000 WHERE name = 'M3';
UPDATE model SET price = 7500000  WHERE name = 'X3';

-- 9. Populate vehicle types
UPDATE model SET type = 'SUV'      WHERE name IN ('Land Cruiser Prado','Fortuner','Innova Crysta','Q7','X6','X3');
UPDATE model SET type = 'Sedan'    WHERE name IN ('Camry','Etios Cross','A8','RS7','TT','M3');
UPDATE model SET type = 'Supercar' WHERE name IN ('R8','M4','i8');
UPDATE model SET type = 'Supercar' WHERE name IN ('Db11','Rapide','Vanquish','Vantage','Vulcan');
UPDATE model SET type = 'Superbike' WHERE name IN ('S1000RR','GSA1250','S1000R','H2R','Versys','ZX10R',
                                                    'Panigale','Multistrada','Superleggera',
                                                    'CBR-1000RR','Goldwing','Africa twin','R1');
