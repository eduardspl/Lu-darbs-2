-- ==========================================================
-- Tatami Kauss: SQL vaicājumi navigācijas un satura izgūšanai (LD 6)
-- Šos vaicājumus izmanto funkcijas failā funkcijas.php.
-- Tos var izmēģināt phpMyAdmin cilnē "SQL" (datubāze tatami_kauss).
-- Vietā, kur PHP kodā ir "?", šeit ir ievietots piemēra skaitlis.
-- ==========================================================

USE tatami_kauss;

-- 1. Galvenā izvēlne: kategoriju ID un nosaukumi izvēlnes secībā
--    (funkcija galvena_izvelne() -> izvelne('galvena'))
SELECT id, nosaukums
FROM kategorijas
WHERE izvelne = 'galvena'
ORDER BY seciba;

-- 2. Papildu izvēlne (raksti labajā kolonnā, veidne t2)
--    (funkcija papildu_izvelne() -> izvelne('papildu'))
SELECT id, nosaukums
FROM kategorijas
WHERE izvelne = 'papildu'
ORDER BY seciba;

-- 3. Sākumlapa: pirmā kategorija galvenajā izvēlnē
--    (funkcija sakuma_kategorijas_id())
SELECT id
FROM kategorijas
WHERE izvelne = 'galvena'
ORDER BY seciba
LIMIT 1;

-- 4. Izvēlētās kategorijas virsraksts un ievads (index.php?page=3)
--    (funkcija content())
SELECT id, virsraksts, apraksts
FROM kategorijas
WHERE id = 3;

-- 5. Izvēlētās kategorijas saturs: visi ieraksti lapas secībā
--    (funkcija content())
SELECT id, virsraksts, saturs, attels, attela_alt, attela_paraksts, saite, saites_teksts
FROM ieraksti
WHERE kategorija_id = 3
ORDER BY seciba;

-- 6. Turnīru tabula lapā "Turnīri" (index.php?page=2)
--    (funkcija turniru_tabula())
SELECT datums, nosaukums, veids, disciplina, pilseta, vecuma_grupas, pieteiksanas_lidz
FROM turniri
WHERE kategorija_id = 2
ORDER BY datums;

-- 7. Tuvākie 3 turnīri sākumlapā (no šodienas)
--    (funkcija tuvakie_turniri())
SELECT datums, nosaukums, disciplina, pilseta, kategorija_id
FROM turniri
WHERE datums >= CURDATE()
ORDER BY datums
LIMIT 3;

-- 8. Lapas nosaukums pārlūka cilnei
--    (funkcija lapas_virsraksts())
SELECT nosaukums
FROM kategorijas
WHERE id = 3;

-- 9. Pārskats: navigācijas elements un ar to saistītais saturs (JOIN)
--    Parāda, kā tabulas kategorijas un ieraksti ir sasaistītas ar kategorija_id.
SELECT k.nosaukums AS izvelnes_punkts,
       k.izvelne,
       i.seciba,
       i.virsraksts AS sadala
FROM kategorijas k
JOIN ieraksti i ON i.kategorija_id = k.id
ORDER BY k.izvelne, k.seciba, i.seciba;

-- 10. Cik sadaļu ir katrā lapā (LEFT JOIN + GROUP BY)
SELECT k.nosaukums, COUNT(i.id) AS sadalu_skaits
FROM kategorijas k
LEFT JOIN ieraksti i ON i.kategorija_id = k.id
GROUP BY k.id, k.nosaukums
ORDER BY k.izvelne, k.seciba;
