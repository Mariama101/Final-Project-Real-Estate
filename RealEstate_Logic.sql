-- Stored Procedure / add user
DELIMITER //
CREATE PROCEDURE AddNewUser(
IN p_name VARCHAR(50),
IN p_contact VARCHAR(200),
IN p_pass VARCHAR(255),
IN p_type ENUM('agent', 'buyer', 'renter')
)
BEGIN
INSERT INTO Users(user_name,contact_info,password_hash,user_type)
VALUES(p_name,p_contact,p_pass,p_type);
END //
DELIMITER ;

-- CALL AddNewUser ('Rebecca_D','Becca123@gmail.com','Pasta_123','renter');
 
-- Trigger / changing property status 
DELIMITER //

CREATE TRIGGER UpdateStatusAfterTransaction
AFTER INSERT ON Transactions
FOR EACH ROW
BEGIN
    IF NEW.`transaction_type` = 'sale' THEN
        UPDATE Properties SET status = 'sold' WHERE property_id = NEW.property_id;
    ELSEIF NEW.`transaction_type` = 'rental' THEN
        UPDATE Properties SET status = 'rented' WHERE property_id = NEW.property_id;
    END IF;
END //

DELIMITER ;

-- Updates the Property Status
 DROP PROCEDURE IF EXISTS ProcessTransaction;

DELIMITER //

CREATE PROCEDURE ProcessTransaction(
    IN p_property_id INT,
    IN p_user_id INT,
    IN p_transaction_type ENUM('sale', 'rental'),
    IN p_amount DECIMAL(12,2) 
)
BEGIN
    INSERT INTO Transactions (property_id, user_id, transaction_type, transaction_date, amount)
    VALUES (p_property_id, p_user_id, p_transaction_type, NOW(), p_amount);
END //

DELIMITER ;

-- View


SELECT * FROM Properties

CALL ProcessTransaction(1, 2, 'sale', 1800.00);

SELECT * FROM Properties WHERE property_id = 1;

CREATE OR REPLACE VIEW PropertyListingView AS
SELECT p.title, p.property_type, p.city_, p.price, p.status, u.user_name AS agent_name
FROM Properties p
JOIN Users u ON p.agent_id = u.user_id;


SELECT * FROM PropertyListingView;