-- Create jachten table
CREATE TABLE IF NOT EXISTS jachten (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(255) NOT NULL,
    beschrijving TEXT,
    afbeelding VARCHAR(255),
    startprijs DECIMAL(10,2),
    einddatum DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO jachten (naam, beschrijving, afbeelding, startprijs) VALUES
('Sunseeker Manhattan 84', 'De Sunseeker Manhattan 84 is een meesterwerk van maritieme engineering en luxe. Met zijn opvallende design en indrukwekkende afmetingen biedt deze superyacht een ongeëvenaarde ervaring op het water.', 'images/sunseeker-manhattan-84.jpg', 15000000.00),
('Tecnomar Lamborghini 63', 'Een unieke samenwerking tussen Tecnomar en Lamborghini resulteerde in deze opvallende superyacht. Met zijn agressieve design en krachtige prestaties is dit een waar verzamelobject.', 'images/tecnomar-lamborghini-63.jpg', 2500000.00),
('Ada Yacht 50Z', 'De Ada Yacht 50Z combineert elegantie met prestaties. Deze moderne superyacht biedt ongeëvenaarde luxe en comfort voor de meest veeleisende eigenaren.', 'images/ada-yacht-50z.jpg', 12000000.00),
('Mangusta 108', 'De Mangusta 108 is een symbool van Italiaanse luxe en stijl. Met zijn opvallende design en indrukwekkende prestaties is dit een van de meest gewilde superyachten.', 'images/mangusta-108.jpg', 18000000.00),
('Sunseeker 116 Yacht', 'De Sunseeker 116 Yacht vertegenwoordigt het toppunt van Britse scheepsbouw. Deze majestueuze superyacht biedt ongeëvenaarde luxe en comfort.', 'images/sunseeker-116-yacht.jpg', 20000000.00),
('Benetti 60', 'De Benetti 60 is een meesterwerk van Italiaanse scheepsbouw. Deze elegante superyacht combineert traditionele stijl met moderne technologie.', 'images/benetti-60.jpg', 15000000.00); 