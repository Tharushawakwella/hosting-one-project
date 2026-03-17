# Chef Lady Database

## Setup (fresh install)
```bash
mysql -u root -p smart_restaurant < schema.sql
```

## Add taste_preference (existing DB)
If your `orders` table already exists, run:
```bash
mysql -u root -p smart_restaurant < migrate_add_taste.sql
```

Or in phpMyAdmin / MySQL:
```sql
ALTER TABLE orders ADD COLUMN taste_preference VARCHAR(50) DEFAULT NULL;
```
