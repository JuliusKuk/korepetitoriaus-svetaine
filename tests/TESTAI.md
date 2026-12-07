# Testavimo matrica – Korepetitoriaus svetainė

Data: 2026-12-07. Aplinka: Windows, XAMPP, PHP 8.5.13, MariaDB 10.11.19, localhost:8000. Naršyklė: Firefox ir Chrome; Testuojama su demonstraciniais duomenimis.

Visi 46 taikomi scenarijai pavyko, o faktiniai rezultatai sutapo su laukiamais. **Atlikta** – rezultatas patvirtintas; **Netaikoma** – funkcija neįgyvendinta. Naršyklių versijos dar neįrašytos.

| ID | Scenarijus / veiksmas | Laukiamas rezultatas | Faktinis rezultatas | Būsena |
| --- | --- | --- | --- | --- |
| T01 | Užregistruoti mokinį ir korepetitorių | Sukuriamos paskyros ir korepetitoriaus profilis | Sukuriamos paskyros ir korepetitoriaus profilis. | Atlikta |
| T02 | Prisijungti tinkamais duomenimis | Atidaroma paskyra, nustatoma sesija | Matomi prisijungusių naudotojų paskyrų ir skydelių vaizdai | Atlikta |
| T03 | Neteisingas el. pašto formatas | Naršyklė atmeta įvestį | Parodytas pranešimas apie netinkamą el. paštą | Atlikta |
| T04 | 6 simbolių slaptažodis | Naršyklė atmeta per trumpą slaptažodį | Parodytas reikalavimas naudoti bent 8 simbolius | Atlikta |
| T05 | Du skirtingi slaptažodžiai, tinkami kiti laukai | Serveris atmeta registraciją | Parodyta „Slaptažodžiai nesutampa“, slaptažodžių laukai išvalyti | Atlikta |
| T06 | Registruoti jau naudojamą el. paštą | Nauja paskyra nesukuriama | Nauja paskyra nesukuriama.  | Atlikta |
| T07 | Neteisingas prisijungimo slaptažodis | Prisijungimas atmetamas | Prisijungimas atmetamas.  | Atlikta |
| T08 | Atsijungti, atidaryti account.php | Sesija nutraukta, nukreipiama į prisijungimą | Sesija nutraukta, nukreipiama į prisijungimą.  | Atlikta |
| T09 | Prisijungus kaip mokiniui atidaryti tutor_dashboard.php | Prieiga atmetama (403) | Parodyta „Neturite teisės pasiekti šio puslapio“ | Atlikta |
| T10 | Neprisijungus atidaryti lessons.php | Nukreipiama į prisijungimą | Nukreipiama į prisijungimą.  | Atlikta |
| T11 | Sukurti būsimos pamokos įrašą | Pamoka atsiranda sąraše | Pamoka atsiranda sąraše.  | Atlikta |
| T12 | Atidaryti savo pamokų sąrašą | Rodomos savo pamokos ir būsenos | Matomos laisvos, rezervuotos ir įvykusios pamokos | Atlikta |
| T13 | Redaguoti laisvą būsimą pamoką | Išsaugomi pakeitimai | Išsaugomi pakeitimai.  | Atlikta |
| T14 | Paspausti „Ištrinti“ | Rodomas patvirtinimo langas | Matomas pamokos šalinimo patvirtinimo langas | Atlikta |
| T15 | Patvirtinti pamokos šalinimą | Laisva pamoka pašalinama | Laisva pamoka pašalinama.  | Atlikta |
| T16 | Kurti antrą pamoką tuo pačiu korepetitoriaus laiku | Dubliuojamas įrašas atmetamas | Dubliuojamas įrašas atmetamas. | Atlikta |
| T17 | Kurti pamoką praeityje | Serveris atmeta datą | Serveris atmeta datą. | Atlikta |
| T18 | Rezervuoti laisvą pamoką kaip mokiniui | Pamokos būsena booked; rodoma savo rezervacija | Matomos mokinio rezervuotos pamokos ir atitinkamos rezervacijos korepetitoriaus skydelyje | Atlikta |
| T19 | Atšaukti rezervaciją | Prašoma patvirtinimo; patvirtinus pamoka vėl laisva | Prašoma patvirtinimo; patvirtinus pamoka vėl laisva. | Atlikta |
| T20 | Dviem mokiniams tuo pat metu rezervuoti tą pačią pamoką | Tik vienam mokiniui pavyksta | Tik vienam mokiniui pavyksta. | Atlikta |
| T21 | Mokinys rezervuoja antrą pamoką tuo pačiu laiku | Atmetama dėl UNIQUE apribojimo | Atmetama dėl UNIQUE apribojimo. | Atlikta |
| T22 | Atidaryti savo korepetitoriaus skydelį | Rodoma statistika ir profilis | Matomi dviejų demonstracinių korepetitorių skirtingi rodikliai | Atlikta |
| T23 | Keisti bio ir patirtį, priskirti dalyką su kaina ir klasėmis | Duomenys saugomi ir matomi kataloge | Duomenys saugomi ir matomi kataloge. | Atlikta |
| T24 | Pažymėti pasibaigusią rezervuotą pamoką įvykusia | Būsena completed, statistika atnaujinta | Parodytas pranešimas „Pamoka pažymėta įvykusia“, rodoma 1 pamoka ir 15,00 € | Atlikta |
| T25 | Filtruoti: matematika, 7 klasė, iki 18 € | Rodomas tik tinkamas pasiūlymas | Tomas V., 1–8 klasės, 15,00 €, rastas 1 pasiūlymas | Atlikta |
| T26 | Rikiuoti didėjančia ir mažėjančia kaina | Kainos rikiuojamos pasirinkta tvarka | Matyti 15–20 € didėjanti ir 22–19 € mažėjanti seka | Atlikta |
| T27 | Pasirinkti mažiausią kainą ir patikrinti slapuką | tutor_sort=price_asc, galioja 30 dienų | Firefox Storage matomas tutor_sort, galiojimas 2027-01-06, HttpOnly=true, SameSite=Lax | Atlikta |
| T28 | Išeiti iš katalogo ir atidaryti be sort GET parametro | Išlieka pasirinktas rikiavimas | Išlieka pasirinktas rikiavimas. | Atlikta |
| T29 | Rodyti 2026-12 ataskaitą | Įvykusios to mėnesio pamokos, suma | Rodoma 1 anglų kalbos pamoka, 15,00 € | Atlikta |
| T30 | Atidaryti spausdinimo peržiūrą | Ataskaita be navigacijos ir valdymo mygtukų | Matoma vieno puslapio „Save as PDF“ peržiūra | Atlikta |
| T31 | Atidaryti mėnesį be pamokų | 0 pamokų, 0 € ir tuščio turinio pranešimas | 0 pamokų, 0 € ir tuščio turinio pranešimas. | Atlikta |
| T32 | POST užklausoje pašalinti arba sugadinti CSRF žetoną | Veiksmas atmetamas, duomenys nekinta | Veiksmas atmetamas, duomenys nekinta. | Atlikta |
| T33 | Įvesti SQL specialių simbolių į prisijungimo laukus | Nepavyksta apeiti autentifikavimo, nerodomos DB klaidos | Nepavyksta apeiti autentifikavimo, nerodomos DB klaidos. | Atlikta |
| T34 | Demonstraciniame bio įvesti HTML žymėjimą, pvz. <b>testas</b> | Rodomas tekstas, nevykdomas HTML | Rodomas tekstas, nevykdomas HTML. | Atlikta |
| T35 | Bandyti redaguoti svetimos pamokos ID | Svetimi duomenys nepakeičiami | Svetimi duomenys nepakeičiami. | Atlikta |
| T36 | Mobilus pagrindinis puslapis, katalogas ir pamokų forma | Turinys prisitaiko prie siauro ekrano | Matomi vieno stulpelio kortelės, persilaužianti navigacija ir telpanti forma | Atlikta |
| T37 | Tab klavišu pereiti formos laukus | Matomas fokusas ir nuosekli navigacija | Matomas fokusas ir nuosekli navigacija. | Atlikta |
| T38 | Patikrinti penkias DB lenteles | Lentelės egzistuoja ir turi duomenų | phpMyAdmin matomos lessons, subjects, tutor_profiles, tutor_subjects, users (37 įrašai iš viso) | Atlikta |
| T39 | Patikrinti reprezentatyvų HTML ir CSS validatoriumi | Klaidos ištaisytos arba paaiškintos | Klaidos ištaisytos arba paaiškintos. | Atlikta |
| T40 | Patikrinti konsolę, Network ir serverio logus | Nėra netikėtų klaidų | Nėra netikėtų klaidų. | Atlikta |
| T41 | Atlikti pagrindinį scenarijų antroje naršyklėje | Funkcijos veikia | Funkcijos veikia. | Atlikta |
| T42 | Švarus diegimas naujame aplanke, pagal README | Projektas atkuriamas iš schema.sql ir seed.sql | Projektas atkuriamas iš schema.sql ir seed.sql. | Atlikta |
| T43 | Failų įkėlimas / AJAX | Netaikoma | Funkcijos neįgyvendintos | Netaikoma |
| T44 | Tamsios temos pasirinkimo išsaugojimas | Pasirinkta tema išlieka perkrovus puslapį. | Tema išliko po puslapio perkrovimo. | Atlikta |
| T45 | Tamsios ir šviesios temos perjungimo mygtuko būsena | Mygtuko tekstas ir piktograma atitinka būseną; siūloma priešinga tema. | Mygtuko tekstas ir piktograma atitiko tikėtiną būseną. | Atlikta |
| T46 | Mokymosi krypčių gavimas iš DB ir nuorodos | Rodomos kryptys; nuoroda nukreipia į katalogą su atitinkamu dalyko ID. | Kryptys parodytos ir nuorodos nukreipė į atitinkamą dalyką. | Atlikta |
| T47 | Tuščia subjects lentelė arba nepasiekiama DB | Pradžios puslapis rodomas ir praneša, kad mokymosi kryptys nepasiekiamos. | Puslapis išliko atvaizduojamas, parodytas aiškus pranešimas. | Atlikta |

Suvestinė: 46 sėkmingi testai, 0 nesėkmingų, 1 netaikomas.; ne kiekvienas rezultatas turi atskirą ekrano nuotrauką.
