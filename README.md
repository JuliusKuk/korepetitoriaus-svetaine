# Korepetitoriaus svetainė

PD2 – internetinė mokinių ir korepetitorių pamokų rezervavimo sistema, sukurta 2026 m.

## Projekto tikslas

Palengvinti individualių pamokų paiešką ir organizavimą. Mokiniai gali pasirinkti korepetitorių pagal dalyką, klasę bei kainą ir rezervuoti laiką. Korepetitoriai valdo savo profilį, mokomuosius dalykus, tvarkaraštį, rezervacijas ir įvykusių pamokų ataskaitas.

## Komanda

| Narys | Pagrindinė atsakomybė |
| --- | --- |
| Julius Kukenys | Duomenų bazė, PHP prisijungimas, registracija ir vaidmenys, pamokų CRUD, rezervavimas, korepetitoriaus skydelis, slapuko ir validavimo tobulinimas, savų funkcijų vietinis testavimas. |
| Agnietė Kurbatova | Viešosios sąsajos tobulinimas, dinaminės mokymosi kryptys ir jų integracija su korepetitorių katalogu, tamsios aplinkos implementacija, savų funkcijų vietinis testavimas. |


## Technologijos ir aplinka

- PHP 8.5.13 (CLI, XAMPP, Windows).
- MariaDB 10.11.19 (SQL; InnoDB ir utf8mb4).
- PHP PDO ir pdo_mysql plėtinys.
- HTML5, CSS3 ir JavaScript be papildomo karkaso.
- XAMPP, phpMyAdmin, Visual Studio.
- Git 2.54.0.windows.1.
- Vietinė demonstravimo aplinka: http://localhost:8000.


## Projekto struktūra

```text
app/
  views/                  Bendros antraštės ir poraštės
  auth.php                Sesijos, vaidmenys, CSRF
  database.php            PDO ryšys
  helpers.php             HTML išvesties kodavimas, GET duomenys
  tutors.php              Katalogas ir filtravimas
  lessons.php             Pamokų CRUD
  bookings.php            Rezervacijos
  tutor_dashboard.php     Korepetitoriaus valdymas ir statistika
  tutor_report.php        Mėnesinės ataskaitos duomenys
config/
  database.example.php    Vietinės konfigūracijos pavyzdys
database/
  schema.sql              Lentelės ir apribojimai
  seed.sql                Demonstraciniai duomenys
public/                   Naršyklės pasiekiami PHP puslapiai
  assets/css/style.css    Sąsajos stiliai
  assets/js/main.js       Filtravimo formos elgsena
tests/TESTAI.md            Testavimo matrica
README.md                  Paleidimo instrukcija
```

## Diegimas Windows aplinkoje

1. Išskleiskite projekto ZIP į atskirą aplanką.
2. Įdiekite XAMPP su PHP ir MariaDB. XAMPP valdymo skydelyje paleiskite MySQL (MariaDB) ir Apache (phpMyAdmin pasiekti).
3. Naršyklėje atidarykite http://localhost/phpmyadmin.
4. Naudodami administratoriaus DB paskyrą importuokite `database/schema.sql`. Failas sukuria duomenų bazę `korepetitoriaus_svetaine` ir penkias lenteles.
5. Importuokite `database/seed.sql` vieną kartą į naują duomenų bazę. Failas prideda dalykų ir išgalvotų korepetitorių profilių. Nekartokite importo į jau užpildytą bazę.
6. Sukurkite atskirą programos DB paskyrą. phpMyAdmin SQL lange administratoriaus teisėmis vykdykite:

```sql
CREATE USER IF NOT EXISTS 'korepetitoriai_app'@'localhost'
    IDENTIFIED BY 'PAKEISKITE_SAVU_SLAPTAZODZIU';

GRANT SELECT ON korepetitoriaus_svetaine.*
    TO 'korepetitoriai_app'@'localhost';

GRANT INSERT, UPDATE ON korepetitoriaus_svetaine.users
    TO 'korepetitoriai_app'@'localhost';

GRANT INSERT, UPDATE ON korepetitoriaus_svetaine.tutor_profiles
    TO 'korepetitoriai_app'@'localhost';

GRANT INSERT, UPDATE, DELETE ON korepetitoriaus_svetaine.tutor_subjects
    TO 'korepetitoriai_app'@'localhost';

GRANT INSERT, UPDATE, DELETE ON korepetitoriaus_svetaine.lessons
    TO 'korepetitoriai_app'@'localhost';
```

Prieš vykdydami pasirinkite savo slaptažodį. Jei paskyra jau egzistuoja, naudokite jos tikrą slaptažodį ir patikrinkite suteiktas teises. Programai nenaudokite root paskyros.

7. Atidarykite projekto aplanką Visual Studio ir PowerShell terminale nukopijuokite konfigūraciją:

```powershell
Copy-Item config/database.example.php config/database.local.php
```

Jeigu `database.local.php` jau egzistuoja, jo neperrašykite. Įrašykite vietinius duomenų bazės parametrus:

```php
<?php
return [
    'host' => 'localhost',
    'port' => 3306,
    'name' => 'korepetitoriaus_svetaine',
    'user' => 'korepetitoriai_app',
    'password' => 'JUSU_PASIRINKTAS_SLAPTAZODIS',
];
```

Vietinis konfigūracijos failas neįtraukiamas į versijų valdymą ir neturi būti pridėtas prie pateikimo archyvo.

8. Projekto šakniniame aplanke paleiskite PHP serverį:

```powershell
& 'C:\xampp\php\php.exe' -S localhost:8000 -t public
```

Jei XAMPP įdiegtas kitame aplanke, naudokite faktinį php.exe kelią. Atidarykite http://localhost:8000. PHP serveris turi veikti, kol naudojama svetainė. Sustabdomas terminale paspaudus Ctrl+C.

## Demonstracinis scenarijus

Pradiniai katalogo profiliai nėra paruoštos prisijungimo paskyros. Demonstracines paskyras susikurkite registracijos formoje naudodami savo pasirinktus slaptažodžius ir bandomuosius adresus, pvz. `tutor@example.invalid` ir `student@example.invalid`.

1. Užregistruokite korepetitorių ir prisijunkite.
2. Korepetitoriaus skydelyje įveskite savo aprašymą, patirtį, priskirkite dalyką, kainą ir klasių intervalą.
3. Puslapyje „Mano pamokos“ sukurkite laisvą būsimą pamoką.
4. Atsijunkite, užregistruokite mokinį ir prisijunkite.
5. Kataloge raskite korepetitorių pagal dalyką, klasę ir kainą, atidarykite profilį ir rezervuokite pamoką.
6. Puslapyje „Mano rezervacijos“ peržiūrėkite rezervaciją. Būsimą rezervaciją galima atšaukti.
7. Pasibaigus rezervuotai 60 min. pamokai, korepetitorius gali pažymėti ją įvykusia. Mėnesio ataskaitoje rodoma įvykusių pamokų suma ir skaičius. Spausdinimo lange galima išsaugoti PDF.

## Prieigos teisės

| Veiksmas | Lankytojas | Mokinys | Korepetitorius |
| --- | --- | --- | --- |
| Viešieji puslapiai, katalogas ir profiliai | Taip | Taip | Taip |
| Nuosava paskyra | Ne | Taip | Taip |
| Rezervavimas ir savo rezervacijų atšaukimas | Ne | Taip | Ne |
| Nuosavų pamokų kūrimas, redagavimas, šalinimas | Ne | Ne | Taip |
| Nuosavas profilis, dalykai, ataskaitos | Ne | Ne | Taip |

Pamokos trunka 60 min. ir prasideda pilną valandą. Korepetitorius negali redaguoti ar šalinti rezervuotų arba įvykusių pamokų. Duomenų bazės unikalumo apribojimai saugo nuo vieno korepetitoriaus ar mokinio pamokų dubliavimo tuo pačiu laiku.

## Saugumas ir slapukai

- Slaptažodžiai saugomi kaip adaptyvios maišos, naudojant `password_hash()` ir tikrinant su `password_verify()`.
- PHP sesijos, sesijos identifikatoriaus atnaujinimas po prisijungimo, vaidmenų ir įrašų savininkų tikrinimas.
- PDO parametrizuotos SQL užklausos, fiksuotas leistinų rikiavimo variantų sąrašas, serverio validavimas ir HTML išvesties kodavimas.
- Būseną keičiantys veiksmai atliekami POST užklausomis ir tikrinami CSRF žetonai.
- `PHPSESSID` – autentifikuotos sesijos slapukas. `tutor_sort` – neskelbtinų duomenų nelaikantis pasirinkimo slapukas, kuris 30 dienų įsimena katalogo rikiavimo būdą. HTTPS aplinkoje taikomas Secure atributas, vietiniame HTTP – ne; nustatyti HttpOnly ir SameSite=Lax.

## Testavimas

Papildomai patikrintas šviesios ir tamsios temos perjungimas, pasirinkimo išsaugojimas perkrovus puslapį ir dinaminių mokymosi krypčių rodymas iš DB, įskaitant tuščio sąrašo bei DB nepasiekiamumo atvejus. Visi keturi scenarijai pavyko.

Rankinio testavimo scenarijai ir jų faktiniai rezultatai pateikti `tests/TESTAI.md`. PHP sintaksę galima patikrinti PowerShell terminale:

```powershell
Get-ChildItem app,public,config -Recurse -Filter *.php |
    ForEach-Object { & 'C:\xampp\php\php.exe' -l $_.FullName }
```

Naršyklėje patikrinkite pagrindinį scenarijų, klaidų pranešimus, prieigą pagal vaidmenis, mobilųjį vaizdą ir ataskaitos spausdinimą. Švaraus diegimo patikrą atlikite izoliuotoje naujoje DB aplinkoje, kad nepakeistumėte esamų duomenų.

## Žinomi apribojimai

- Nėra internetinių mokėjimų, vaizdo skambučių, susirašinėjimo, failų įkėlimo ir AJAX užklausų.
- Pamokos organizuojamos fiksuotos 60 min. trukmės intervalais.
- Ataskaitos verte laikoma įvykusių pamokų kainų suma, o ne faktiškai gautų mokėjimų suma.
- Paskyrų ir dalykų katalogo administravimo sąsaja nenumatyta.
- Demonstravimui naudojamas vietinis PHP serveris; viešai diegiant reikėtų HTTPS ir tinkamos produkcinės konfigūracijos.

## Ištekliai ir DI pagalba

Programos sąsaja sukurta naudojant HTML, CSS ir JavaScript, be papildomų trečiųjų šalių sąsajos paketų. Demonstraciniai duomenys išgalvoti. Naudojamos PHP ir MariaDB standartinės funkcijos.

Projekto metu buvo naudojamas „ChatGPT“ kaip pagalbinis įrankis konsultacijoms, PHP kodo sprendimų paieškai, klaidų analizavimui bei iškilusių problemų sprendimui integruojant duomenų bazę į internetinę svetainę.