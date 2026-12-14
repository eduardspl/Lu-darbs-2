-- ==========================================================
-- Tatami Kauss: glabājamās procedūras (LD 7)
-- Navigācija un saturs tiek nolasīti, izsaucot šīs procedūras no PHP:
--   $pdo->prepare("CALL getNavigacija(:izvelne)")
--
-- Importē phpMyAdmin: izvēlies datubāzi tatami_kauss -> cilne "Import"
-- (vai "SQL") -> šis fails. Procedūras pēc tam redzamas cilnē "Routines".
-- DELIMITER $$ vajadzīgs, lai semikols procedūras iekšienē nebeigtu komandu.
-- ==========================================================

USE tatami_kauss;

DROP PROCEDURE IF EXISTS getNavigacija;
DROP PROCEDURE IF EXISTS getSakumaKategorija;
DROP PROCEDURE IF EXISTS getKategorija;
DROP PROCEDURE IF EXISTS getIerakstiByKategorija;
DROP PROCEDURE IF EXISTS getTurniriByKategorija;
DROP PROCEDURE IF EXISTS getTuvakieTurniri;
DROP PROCEDURE IF EXISTS getNavigacijaArSaturu;

DELIMITER $$

-- ----------------------------------------------------------
-- 1. Navigācijas elementi (izvēlnes punkti)
--    p_izvelne: 'galvena' (augšējā izvēlne) vai 'papildu' (raksti, veidne t2)
--    CALL getNavigacija('galvena');
-- ----------------------------------------------------------
CREATE PROCEDURE getNavigacija(IN p_izvelne VARCHAR(10))
BEGIN
    SELECT id, nosaukums
    FROM kategorijas
    WHERE izvelne = p_izvelne
    ORDER BY seciba;
END$$

-- ----------------------------------------------------------
-- 2. Sākumlapas kategorija: pirmā galvenās izvēlnes kategorija
--    CALL getSakumaKategorija();
-- ----------------------------------------------------------
CREATE PROCEDURE getSakumaKategorija()
BEGIN
    SELECT id
    FROM kategorijas
    WHERE izvelne = 'galvena'
    ORDER BY seciba
    LIMIT 1;
END$$

-- ----------------------------------------------------------
-- 3. Vienas kategorijas (lapas) dati: nosaukums, virsraksts, ievads
--    CALL getKategorija(3);
-- ----------------------------------------------------------
CREATE PROCEDURE getKategorija(IN p_kategorijas_id INT)
BEGIN
    SELECT id, nosaukums, virsraksts, apraksts
    FROM kategorijas
    WHERE id = p_kategorijas_id;
END$$

-- ----------------------------------------------------------
-- 4. Ar kategoriju saistītais saturs: visas lapas sadaļas secībā
--    CALL getIerakstiByKategorija(3);
-- ----------------------------------------------------------
CREATE PROCEDURE getIerakstiByKategorija(IN p_kategorijas_id INT)
BEGIN
    SELECT id, virsraksts, saturs, attels, attela_alt, attela_paraksts, saite, saites_teksts
    FROM ieraksti
    WHERE kategorija_id = p_kategorijas_id
    ORDER BY seciba;
END$$

-- ----------------------------------------------------------
-- 5. Ar kategoriju saistītie turnīri (lapa "Turnīri")
--    CALL getTurniriByKategorija(2);
-- ----------------------------------------------------------
CREATE PROCEDURE getTurniriByKategorija(IN p_kategorijas_id INT)
BEGIN
    SELECT id, datums, nosaukums, veids, disciplina, pilseta, vecuma_grupas, pieteiksanas_lidz
    FROM turniri
    WHERE kategorija_id = p_kategorijas_id
    ORDER BY datums;
END$$

-- ----------------------------------------------------------
-- 6. Tuvākie turnīri sākumlapā (no šodienas)
--    CALL getTuvakieTurniri(3);
-- ----------------------------------------------------------
CREATE PROCEDURE getTuvakieTurniri(IN p_skaits INT)
BEGIN
    SELECT datums, nosaukums, disciplina, pilseta, kategorija_id
    FROM turniri
    WHERE datums >= CURDATE()
    ORDER BY datums
    LIMIT p_skaits;
END$$

-- ----------------------------------------------------------
-- 7. Navigācijas elementi kopā ar saistīto saturu (JOIN)
--    Viens saraksts: izvēlnes punkts + tā sadaļu virsraksti.
--    PHP to izmanto lapā "Vietnes karte" (index.php?karte=1).
--    CALL getNavigacijaArSaturu();
-- ----------------------------------------------------------
CREATE PROCEDURE getNavigacijaArSaturu()
BEGIN
    SELECT k.id AS kategorijas_id,
           k.nosaukums AS izvelnes_punkts,
           k.izvelne,
           i.id AS ieraksta_id,
           i.virsraksts AS sadala
    FROM kategorijas k
    LEFT JOIN ieraksti i ON i.kategorija_id = k.id
    ORDER BY k.izvelne, k.seciba, i.seciba;
END$$

DELIMITER ;
