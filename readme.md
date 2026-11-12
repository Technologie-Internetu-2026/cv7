# Zadanie – Cvičenie 07 (Prepojenie PHP s databázou)

## 8.1 Príprava prostredia v Kubeflow
* Skontroluj rozšírenia (**SFTP**, **Five Server**, **Intelephense**).
* Ak chýbajú, spusti v termináli príkaz na obnovu z návodu *04 Odovzdávanie*.

---

## 8.2 Klonovanie repozitára a príprava súborov
1. Naklonuj repozitár `cv07` pomocou `git clone`.
2. Prekopíruj priečinok `web/` z `cv05` (keďže `cv06` obsahoval len SQL) a SQL súbory z `cv06`:
   ```bash
   rsync -a --exclude .git cv05/ cv07/
   mkdir -p cv07/sql
   cp cv06/*.sql cv07/sql/
   ```
3. V nástroji **Adminer** spusti najprv `schema.sql` a následne `seed.sql`, aby si začínal z čistých dát.
4. Priečinok `practice/` tento týždeň nepotrebuješ – môžeš ho nechať tak.

---

## 8.3 Pripojenie k databáze (`web/db.php`)
* Vytvor súbor `web/db.php` a nastav pripojenie k databáze so svojimi údajmi z `cv06` *(prompt A alebo ukážka 1)*.
* **Overenie v prehliadači:** Musí sa zobraziť prázdna stránka bez akejkoľvek chybovej hlášky.

---

## 8.4 Stránka Databáza (`web/data.php` + `content/data.php`)
* Vytvor výpis každej svojej tabuľky presne tak, ako je v databáze (vrátane `id` a *foreign keys*), s vypísaným SQL dotazom nad každou tabuľkou *(prompt A alebo ukážka 2)*.
* Pridaj odkaz na túto stránku do menu v súbore `template.php`.

---

## 8.5 Pridávanie záznamov do lookup tabuliek
* Na stránku **Databáza** doplň formulár na pridanie záznamu (*record*) pre každú svoju *lookup table* (použi `prepare`, `execute` a kontrolu duplicity cez `fetch`).
* Vyskúšaj pridať hodnotu, ktorá už v tabuľke existuje.
* **Úloha do komentára:** Do komentára v `content/data.php` napíš, čo presne by databáza vrátila bez tvojej kontroly duplicity a prečo.

---

## 8.6 Stránka Nová ENTITA (`web/add-ENTITA.php` + `content/add-ENTITA.php`)
* Vytvor Bootstrap formulár na pridanie záznamu do hlavnej entity (*main entity*) vrátane väzieb v *pivot table* *(prompt B alebo ukážka 3)*.
* Prvky `<select>` a checkboxy sa musia dynamicky plniť dátami z databázy.
* **Úloha do komentára:** Na začiatok súboru napíš komentár, koľko `INSERT` príkazov sa odošle do databázy pri dvoch zaškrtnutých checkboxoch.
* **Overenie:** Na stránke **Databáza** skontroluj, že sa nový záznam uložil do hlavnej entity aj príslušné dvojice do *pivot table*.

---

## 8.7 Stránka so zoznamom (vo vzore `content/routes.php`)
* Uprav výpis kariet tak, aby sa dáta načítavali z databázy pomocou `JOIN` *(prompt C alebo ukážka 4)*.
* Pridaj filter (`method="get"`) podľa jednej *lookup table* a tlačidlo smerujúce na stránku **Nová ENTITA**.
* Statické dáta z týždňov 4 až 6 zo súboru zmaž.
* **Overenie:** Po výbere hodnoty vo filtri sa musí zmeniť URL adresa aj zobrazený zoznam kariet.

---

## 8.8 Detail položky (`web/detail.php` + `content/detail.php`)
* Vytvor zobrazenie jedného záznamu podľa `id` z URL adresy pomocou `prepare` a `fetch` *(ukážka 5)*.
* Ku každej karte v zozname pridaj odkaz **„detail“**.
* Položky z *pivot table* načítaj druhým `SELECT` dotazom.
* **Úloha do komentára:** Nechaj v súbore zakomentovanú aj pôvodnú „zlú“ (nezabezpečenú) verziu dotazu a dopíš do komentára konkrétnu URL adresu, ktorá by v tejto zlej verzii vrátila všetky záznamy z tabuľky.

---

## 8.9 Stránka Prehľad (`web/stats.php` + `content/stats.php`)
Vytvor štatistický prehľad obsahujúci nasledujúce tabuľky/údaje *(prompt C alebo ukážka 6)*, pričom nad každou tabuľkou bude vypísaný použitý SQL dotaz:
1. Záznamy z *main entity* s textovými hodnotami z *lookup table* (`JOIN`).
2. Záznamy z *pivot table* s názvami z oboch prepojených strán.
3. Počet záznamov podľa *lookup table* (`GROUP BY`).
4. Jeden konkrétny záznam typu „naj“ (načítaný cez `fetch`).

* Pridaj odkaz na stránku **Prehľad** do menu.

---

## 8.10 Úprava navigácie v `template.php`
* Menu v `template.php` musí zodpovedať aktuálnym stránkam aplikácie v poradí:
  * **Domov**
  * **Zoznam**
  * **Nová ENTITA**
  * **Databáza**
  * **Prehľad**
  * **Kontakt**
* Registračný formulár z týždňa 6 z menu odstráň (samotný súbor však nechaj v repozitári, vráti sa v nepovinnom cvičení `cv09`).

---

## 8.11 Verzovanie (Git)
* Priebežne rob `commit` a `push` do repozitára – vytvor **aspoň 4 commity** v rôznych fázach práce (napr. po krokoch 8.4, 8.6, 8.7 a 8.9).

---

## 8.12 Nasadenie na server a finálne overenie
1. Nahraj priečinok `cv07` do `ti/cv07/` a obsah priečinka `web/` do `ti/projekt/` (cez *Upload Folder*).
2. Otvor aplikáciu vo svojom webovom priestore na `sigma.tuke.sk` a over, že:
   * každá položka v menu funguje bez chýb,
   * zoznam číta dáta z databázy,
   * filter korektne mení URL aj vypísané výsledky,
   * formuláre úspešne zapisujú dáta do databázy,
   * detail položky sa otvára podľa `id` v URL.