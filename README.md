# Próbafeladat az Oktatási Hivatal részére – Tudnivalók

Ez a projekt egy felvételi pontszámító szolgáltatás implementációja Laravel keretrendszer használatával.

A rendszer egy JSON formátumú bemenet alapján kiszámítja egy jelentkező felvételi pontszámát az alábbi szabályok figyelembevételével:

* érettségi eredmények
* szakhoz tartozó kötelező és választható tárgyak
* többletpontok (pl. nyelvvizsga, emelt szintű érettségi)

A projekt célja a pontszámítás logikájának demonstrálása tiszta architektúrával, tesztekkel és Artisan parancson keresztüli használattal.

---

# Technológia

A projekt az alábbi technológiákat használja:

* PHP 8.2+
* Laravel 12
* Composer
* SQLite adatbázis
* PHPUnit tesztelés

A futtatáshoz szükséges PHP kiterjesztések:

* sqlite
* pdo_sqlite
* json
* mbstring

---

# Projekt struktúra

Az általam készített (nem a Laravel framework által biztosított) kód főként az alábbi könyvtárakban található:

```
app/
database/
tests/
```

Fontosabb komponensek:

* **Point Calculator Service** – pontszámítás logika
* **DTO-k** – bemeneti adatok reprezentációja
* **Converter Service** – JSON → DTO konverzió
* **Artisan Command** – CLI használat
* **Adatbázis migrációk és seederek** – szakok és tárgykövetelmények
* **Unit tesztek** – pontszámítás ellenőrzése

---

# Telepítés lépései

1️⃣ Klónozzuk a repository-t

```
git clone <repo-url>
```

2️⃣ Lépjünk be a projekt könyvtárába

```
cd oktatasihivatal
```

3️⃣ Telepítsük a Composer függőségeket

```
composer install
```

4️⃣ Hozzuk létre az `.env` fájlt

```
cp .env.example .env
```

5️⃣ Generáljunk alkalmazás kulcsot

```
php artisan key:generate
```

6️⃣ Hozzuk létre az SQLite adatbázist

```
touch database/database.sqlite
```

7️⃣ Futtassuk a migrációkat

```
php artisan migrate
```

8️⃣ Töltsük be a szükséges tesztadatokat

```
php artisan db:seed
```

---

# Használat

A pontszámítás egy Artisan parancson keresztül érhető el.

```
php artisan calculate_points <file>
```

A `<file>` paraméter egy JSON fájl elérési útja, amely tartalmazza a jelentkező adatait.

A JSON struktúrája megegyezik a feladatban megadott PHP tömb struktúrájával.

A példafájlok megtalálhatók a következő fájlokban:

```
storage/app/private/example*.json
```

---

# Példa használat

```
php artisan calculate_points storage/app/private/example1.json
```

Sikeres számítás esetén a parancs kiírja az összpontszámot.

Hibás bemenet esetén (pl. hiányzó kötelező tárgy vagy sikertelen érettségi) a rendszer hibaüzenetet ad vissza.

---

# Tesztelés

A projekt unit teszteket tartalmaz a pontszámítás logikájának ellenőrzésére.

A tesztek a következő könyvtárban találhatók:

```
tests/Unit/
```

A tesztek futtatása:

```
php artisan test tests/Unit
```

A tesztek SQLite **in-memory adatbázist** használnak, így nem módosítják a lokális adatbázist.

---

# Megvalósítás röviden

A projekt a következő architektúrát használja:

* **DTO alapú adatkezelés**
* **Service layer a pontszámítás logikájára**
* **Adatbázis alapú szak követelmény kezelés**
* **Converter service a JSON → DTO konverzióhoz**
* **Unit tesztek Data Provider használatával**

Ez a struktúra biztosítja, hogy a pontszámítási logika jól tesztelhető és könnyen bővíthető legyen.

---

# Megjegyzés

A feladat egyszerűsítése érdekében a rendszer jelenleg csak az alábbi szakokat támogatja:

* **ELTE IK – Programtervező informatikus**
* **PPKE BTK – Anglisztika**

Új szakok támogatása egyszerűen hozzáadható az adatbázisban tárolt követelményrendszer bővítésével.

---

## Architecture / Design Decisions

A projekt tervezésekor a következő alapelveket és mintákat alkalmaztam, hogy a kód legyen:

- Tesztelhető
- Karbantartható
- Bővíthető
- Olvasható és egyértelmű

---

### 1️⃣ DTO (Data Transfer Object)

A bemeneti JSON fájlokat **DTO-kba konvertáljuk** (`ApplicantDto`, `ExamResultDto`, `ExtraPointDto`), mert:

- Megakadályozza a **tömb alapú hibákat**.
- Könnyen tesztelhető, mivel a service layer mindig **tipizált objektumokkal dolgozik**.
- A JSON → DTO konverzió a **ConverterService** felelőssége, így a pontszámítás logikája tiszta marad.

---

### 2️⃣ Service Layer

A **PointCalculatorService** végzi a tényleges pontszámítás logikáját:

- Elkülöníti a **logikát az I/O-tól**.
- Könnyen tesztelhető unit tesztekkel.
- A service csak DTO-kat kap, így független a JSON struktúrától.

---

### 4️⃣ Adatbázis alapú szak követelmények

- Minden szakhoz külön **Faculty és Subject táblák** tartoznak.
- A kötelező és választható tárgyakat adatbázisban tároljuk, így bővíthető, új szakok adhatók hozzá anélkül, hogy a kódot módosítani kellene.
- Az általánosan kötelező tárgyak (pl. magyar, történelem) is adatbázisban vannak, ezeket a faculty_id null értéke jelöli.
- A seederek biztosítják a **tesztadatok reprodukálhatóságát**.

---

### 6️⃣ Clean Code / SOLID elvek

- **Single Responsibility Principle**: minden osztály egy feladatot végez (DTO, Service, Converter).
- **Open/Closed Principle**: új szakok és tárgyak hozzáadhatók anélkül, hogy meglévő kódot módosítani kellene.
- **Dependency Injection**: a service layer a converter-t konstruktoron keresztül kapja.
- **Intention Revealing**: metódus- és változónevek egyértelműek (`assertMandatorySubjectExists`, `calculate`, `getSubjects`).

---

### 7️⃣ Tesztelhetőség

- **Unit tesztek** minden fontos esetet lefednek, Data Provider-rel.
- **SQLite in-memory** adatbázist használunk a tesztekhez → gyors és izolált futtatás.
- Tesztelhetők a következő esetek:
    - Normál pontszámítás
    - Többletpontok figyelembevétele
    - Hiányzó kötelező tárgy
    - Sikertelen érettségi (20% alatti eredmény)
