CREATE TABLE IF NOT EXISTS event_years (
            id INT PRIMARY KEY,
            year SMALLINT NOT NULL UNIQUE,
            pocet_ucastnikov INT NOT NULL DEFAULT 0,
            is_closed TINYINT(1) NOT NULL DEFAULT 0
);

INSERT INTO event_years (id, year, is_closed)
VALUES
    (2025, 2025, 0),
    (2026, 2026, 0),
    (2027, 2027, 0);