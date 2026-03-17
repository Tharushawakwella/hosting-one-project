-- Migration: Add taste_preference to orders
-- Run this if your orders table already exists without the taste column

ALTER TABLE orders ADD COLUMN taste_preference VARCHAR(50) DEFAULT NULL;
