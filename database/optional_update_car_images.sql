USE online_car_rent;
UPDATE cars SET image_path = 'assets/images/fleet-sedan.svg' WHERE image_path IS NULL AND type = 'Private car';
UPDATE cars SET image_path = 'assets/images/fleet-microbus.svg' WHERE image_path IS NULL AND type = 'Microbus';
UPDATE cars SET image_path = 'assets/images/fleet-pickup.svg' WHERE image_path IS NULL AND type LIKE '%Pick%';
UPDATE cars SET image_path = 'assets/images/fleet-suv.svg' WHERE image_path IS NULL AND type = 'SUV';
UPDATE cars SET image_path = 'assets/images/fleet-executive.svg' WHERE image_path IS NULL AND type = 'Luxury car';
