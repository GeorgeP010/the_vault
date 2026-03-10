CREATE TABLE IF NOT EXISTS biedingen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jacht_id INT NOT NULL,
    user_id INT NOT NULL,
    bedrag DECIMAL(10,2) NOT NULL,
    datum DATETIME NOT NULL,
    FOREIGN KEY (jacht_id) REFERENCES jachten(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
); 