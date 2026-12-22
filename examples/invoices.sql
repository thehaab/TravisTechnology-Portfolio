-- Run in a fresh in-memory SQLite session. All records are fictional.
CREATE TEMP TABLE customer(id INTEGER PRIMARY KEY, name TEXT);
CREATE TEMP TABLE invoice(id INTEGER PRIMARY KEY, customer_id INTEGER, total_cents INTEGER);
CREATE TEMP TABLE payment(invoice_id INTEGER, cents INTEGER);
INSERT INTO customer VALUES (1,'Oak Hall'),(2,'Oak Hall LLC'),(3,'Oak Hollow');
INSERT INTO invoice VALUES (101,1,5200),(102,2,3000),(103,3,500),(104,1,1500);
INSERT INTO payment VALUES (101,2000),(101,3200),(102,3000),(103,500);
-- Expected rows: 101 and 102 paid, 104 unpaid. Confirm aliases before using them.
WITH paid AS (
 SELECT invoice_id, SUM(cents) AS amount FROM payment GROUP BY invoice_id
)
SELECT i.id, c.name, i.total_cents, COALESCE(p.amount,0) AS paid_cents,
       i.total_cents - COALESCE(p.amount,0) AS balance_cents
FROM invoice i JOIN customer c ON c.id=i.customer_id
LEFT JOIN paid p ON p.invoice_id=i.id
WHERE c.name IN ('Oak Hall','Oak Hall LLC')
ORDER BY i.id;
