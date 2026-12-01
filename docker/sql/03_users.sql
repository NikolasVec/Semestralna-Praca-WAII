-- Tabulka pouzivatelov aplikacie
CREATE TABLE IF NOT EXISTS users (
                                     id INT AUTO_INCREMENT PRIMARY KEY,
                                     username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,

    CONSTRAINT chk_user_role
    CHECK (role IN ('admin', 'organizer'))
    );


-- Testovacie pouzivatelske ucty
-- Hesla su ulozene ako bcrypt hashe vytvorene pomocou PHP password_hash().

INSERT INTO users (username, password_hash, role)
VALUES
    (
        'admin',
        '$2y$12$uGycNVjFzDpmnMKkPnhsyOrirWDRxMWM8qZdJjnPkfrtWgETTVjZe',
        'admin'
    ),
    (
        'organizator',
        '$2y$12$XcdRIj/bXqIT9QDDPVJ.u.69d1bl9mObZQduX1UVJLq1tnDQtYVHC',
        'organizer'
    );

