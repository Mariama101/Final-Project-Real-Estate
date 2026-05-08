 
INSERT INTO Users(user_id,user_name,contact_info,password_hash,user_type)
VALUES (1,'Kayla.W','Kayla1@gmail.com','pizza_123','agent'),
(2,'Kim.S','Kim1@gmail.com','apple_123','buyer'),
(3,'Alex.R','Alex1@gmail.com','pear_123','renter');

INSERT INTO Properties(property_id,title,property_type,address,city_,price,status,agent_id)
VALUES 
(1, 'Luxury Bronx Studio', 'apartment', '123 Grand Concourse','Bronx', 1600.00, 'available', 1),
(2, 'Luxury Queens Apartment', 'apartment', '123 Jamaica ave','Queens', 1900.00, 'available', 2),
(3, 'Luxury Brooklyn Home', 'Townhouse', '345 Monroe St','Brooklyn', 2000.00, 'available', 3);

INSERT INTO Inquiries(user_id,property_id,message,inquiry_date)
VALUES (1,1,'Available viewing?','2026-05-12'),
(2,2,'Meeting to talk about pricing?','2026-05-13'),
(3,3,'Has a washing unit?','2026-05-23');

INSERT INTO Transactions(property_id,user_id,transaction_type,transaction_date,amount)
VALUES (1,1,'rental','2025-06-13',1800.00),
(2,2,'rental','2025-06-15',1750.00),
(3,3,'rental','2025-06-18',2000.00);

INSERT INTO Favorites(favorite_id,user_id, property_id,saved_date)
VALUES (4,2,1,'2025-03-02'),
(6,1,3,'2025-03-01'),
(7,3,2,'2025-03-12');
 