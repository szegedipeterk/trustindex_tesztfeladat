# Trustindex Review System - Próba feladat

Ez egy **Symfony 7.4 alapú webalkalmazás**, amely cégek értékelésének kezelésére, statisztikák megjelenítésére és részletes elemzésére szolgál.

---

## ⚙️ 1. Telepítés és indítás

A projekt Docker környezetben fut a legoptimálisabban.


# 1. Konténerek indítása és buildelése
```bash
docker compose up -d --build
```

# 2. Függőségek telepítése
```bash
docker compose exec php composer install
```

# 3. Adatbázis és séma létrehozása
```bash
docker compose exec php bin/console doctrine:database:create
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction
```

# 4. Tesztadatok generálása (Extra Command)
```bash
docker compose exec php bin/console app:generate-reviews {number}
```
