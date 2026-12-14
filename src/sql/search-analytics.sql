-- Самые частые поисковые запросы.
SELECT lower(details->>'q') AS query, count(*) AS total
FROM events
WHERE type = 'search'
GROUP BY query
ORDER BY total DESC, query
LIMIT 10;

-- Запросы, по которым пользователи ничего не нашли.
SELECT lower(details->>'q') AS query, count(*) AS total
FROM events
WHERE type = 'search' AND details->'found' = '0'::jsonb
GROUP BY query
ORDER BY total DESC, query
LIMIT 10;
