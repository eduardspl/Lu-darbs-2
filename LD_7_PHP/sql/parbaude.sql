-- ==========================================================
-- Tatami Kauss: procedūru pārbaude MySQL vidē (LD 7, 2.b punkts)
-- phpMyAdmin: datubāze tatami_kauss -> cilne "SQL" -> ielīmē un "Go"
-- (vai cilnē "Routines" pie procedūras spied "Execute").
-- ==========================================================
USE tatami_kauss;

CALL getNavigacija('galvena');        -- 5 rindas: Sākums ... Par mums
CALL getNavigacija('papildu');        -- 3 rindas: raksti
CALL getSakumaKategorija();           -- 1 rinda: id = 1
CALL getKategorija(3);                -- lapa "Noteikumi"
CALL getIerakstiByKategorija(3);      -- 4 sadaļas lapā "Noteikumi"
CALL getTurniriByKategorija(2);       -- 6 turnīri
CALL getTuvakieTurniri(3);            -- 3 tuvākie turnīri no šodienas
CALL getNavigacijaArSaturu();         -- visi izvēlnes punkti ar to sadaļām
CALL getKategorija(999);              -- tukšs rezultāts: šādas kategorijas nav

-- Procedūru saraksts datubāzē
SHOW PROCEDURE STATUS WHERE Db = 'tatami_kauss';
