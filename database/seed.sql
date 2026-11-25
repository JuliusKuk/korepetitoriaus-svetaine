-- Demonstraciniai, išgalvoti duomenys. Importuoti vieną kartą po schema.sql.
-- Slaptažodžių maišos sugeneruotos iš atsitiktinių reikšmių; prisijungimas dar nesukurtas.
USE korepetitoriaus_svetaine;
START TRANSACTION;
INSERT INTO subjects (id, name) VALUES
(1, 'Matematika'), (2, 'Lietuvių kalba'), (3, 'Anglų kalba'), (4, 'Fizika');
INSERT INTO users (id, name, email, password_hash, role) VALUES
(1, 'Gabija M.', 'gabija@example.invalid', '$2y$12$hcUWR9piYPO3JWgAwpPTd.10aYR2wv/4mLjfCFUON8Kae6khmBeve', 'tutor'),
(2, 'Matas K.', 'matas@example.invalid', '$2y$12$/dRnM/XRHA2pRUE2hLBocOhyCyodh3ragV.mD243NcJAkNWi5qB5e', 'tutor'),
(3, 'Ieva P.', 'ieva@example.invalid', '$2y$12$Jcg0zxdezq/m9m7k4pru2OPt7eh2uy/AGO8SLITG6KUqK04F8fa2q', 'tutor'),
(4, 'Tomas V.', 'tomas@example.invalid', '$2y$12$Gj2UPbxut/ok/BCIAMaD8u9PjhauPLKyWmBtIJWE/5lKNwSKPXSf2', 'tutor');
INSERT INTO tutor_profiles (user_id, bio, experience_years) VALUES
(1, 'Padedu suprasti matematikos temas ir pasiruošti kontroliniams darbams.', 3),
(2, 'Fizikos pamokose teoriją sieju su kasdieniais pavyzdžiais.', 2),
(3, 'Mokomės anglų kalbos per pokalbius, gramatikos ir žodyno užduotis.', 4),
(4, 'Padedu sustiprinti pagrindinių matematikos ir lietuvių kalbos temų žinias.', 2);
INSERT INTO tutor_subjects (tutor_id, subject_id, price, min_grade, max_grade) VALUES
(1, 1, 20.00, 5, 12),
(2, 4, 18.00, 7, 12),
(3, 3, 22.00, 1, 12),
(4, 1, 15.00, 1, 8),
(4, 2, 17.00, 1, 8);
COMMIT;
