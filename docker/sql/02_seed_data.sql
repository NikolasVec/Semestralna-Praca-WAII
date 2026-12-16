
-- ============================================
-- BEH PO PIVO - TESTOVACIE DATA
-- ============================================
-- Tento subor vklada pociatocne udaje
-- do uz existujucich databazovych tabuliek.
--
-- Tabulky vytvara 01_database_dump.sql.
-- ============================================


-- 1. TESTOVACIE ROCNIKY

INSERT INTO event_years (id, year, is_closed)
VALUES
    (2025, 2025, 0),
    (2026, 2026, 0),
    (2027, 2027, 0);


-- 2. TESTOVACIE POUZIVATELSKE UCTY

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
