# Trustindex Review System - Próba feladat

Ez egy **Symfony 7.4 alapú webalkalmazás**, amely cégek értékelésének kezelésére, statisztikák megjelenítésére és részletes elemzésére szolgál.

---

## ⚙️ Telepítés és indítás

A projekt Docker környezetben fut.


# 1. Konténerek indítása és buildelése
```bash
docker compose up -d --build
```

# 2. Függőségek telepítése
```bash
docker compose exec php composer install
```

# 3. Adatbázis séma létrehozása és migráció
```bash
docker compose exec php bin/console doctrine:database:create --if-not-exists
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction
```

# Projekt elérhető:
http://localhost:8080/

# 4. Tesztadatok generálása (Extra Command)
```bash
docker compose exec php bin/console app:generate-reviews {number}
```

# 5. Teszt adatbázis létrehozása
```bash
docker compose exec php bin/console doctrine:database:create --env=test 
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction --env=test
```

# 6. Tesztek futtatása
```bash
docker compose exec php php bin/phpunit
```

## ⏱️ Munkaidő napló

### Alap feladatok (≈6.5 óra)

| Feladat                                   | Idő  |
|-------------------------------------------|------|
| Projekt setup (Symfony, Doctrine, Docker) | 1h   |
| Review entity                             | 1h   |
| Form + validáció                          | 1h   |
| Vélemény lista                            | 1h   |
| Cég statisztika                           | 1h   |
| Vélemény részletező oldal                 | 0.5h |
| Teszt                                     | 1h   |

---

### Extra megoldások (≈3.5 óra)

| Feladat                                   | Idő  |
|-------------------------------------------|------|
| Lapozás & keresés implementálása          | 1h   |
| Gravatar + AJAX form + UI javítás         | 1h   |
| Csillagos rating UI                       | 1h   |
| Command létrehozása                       | 0.5h |

---

**Összesen: ~10 óra (6.5 óra alap + 3.5 óra extra)**
