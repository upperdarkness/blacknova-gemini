-- BlackNova Traders Seed Data

-- Create initial sectors (100 sectors)
DO $$
DECLARE
    i INTEGER;
BEGIN
    FOR i IN 1..100 LOOP
        INSERT INTO sectors (id, name, zone_type, has_port)
        VALUES (
            i,
            'Sector ' || i,
            CASE
                WHEN i <= 20 THEN 'federated'
                WHEN i >= 90 THEN 'war'
                ELSE 'neutral'
            END,
            (i % 10 = 0) -- Every 10th sector has a port
        );
    END LOOP;
END $$;

-- Create sector links (random but connected graph)
DO $$
DECLARE
    i INTEGER;
    link_count INTEGER;
    target INTEGER;
BEGIN
    FOR i IN 1..100 LOOP
        -- Each sector connects to 2-5 other sectors
        link_count := 2 + floor(random() * 4)::INTEGER;

        FOR j IN 1..link_count LOOP
            -- Connect to nearby sectors (within +/- 10)
            target := GREATEST(1, LEAST(100, i + floor(random() * 21)::INTEGER - 10));

            IF target != i THEN
                INSERT INTO sector_links (source_sector_id, target_sector_id, is_one_way)
                VALUES (i, target, random() < 0.1) -- 10% chance of one-way
                ON CONFLICT DO NOTHING;
            END IF;
        END LOOP;
    END LOOP;
END $$;

-- Ensure every sector has at least one connection
DO $$
DECLARE
    i INTEGER;
BEGIN
    FOR i IN 1..100 LOOP
        IF NOT EXISTS (
            SELECT 1 FROM sector_links
            WHERE source_sector_id = i OR target_sector_id = i
        ) THEN
            INSERT INTO sector_links (source_sector_id, target_sector_id)
            VALUES (i, CASE WHEN i < 100 THEN i + 1 ELSE 1 END);
        END IF;
    END LOOP;
END $$;

-- Create ports for sectors that have them
INSERT INTO ports (sector_id, name, port_type, ore_stock, ore_capacity, organics_stock, organics_capacity, equipment_stock, equipment_capacity)
SELECT
    id,
    'Port ' || name,
    CASE (id % 3)
        WHEN 0 THEN 'ore'
        WHEN 1 THEN 'organics'
        ELSE 'equipment'
    END,
    floor(random() * 5000 + 2000)::INTEGER,
    10000,
    floor(random() * 5000 + 2000)::INTEGER,
    10000,
    floor(random() * 5000 + 2000)::INTEGER,
    10000
FROM sectors
WHERE has_port = TRUE;

-- Update port prices based on type
UPDATE ports SET
    ore_price = CASE
        WHEN port_type = 'ore' THEN 8  -- Sells cheap
        ELSE 12  -- Buys expensive
    END,
    organics_price = CASE
        WHEN port_type = 'organics' THEN 12
        ELSE 18
    END,
    equipment_price = CASE
        WHEN port_type = 'equipment' THEN 15
        ELSE 25
    END;

-- Insert initial game settings
INSERT INTO game_settings (key, value) VALUES
    ('game_name', 'BlackNova Traders'),
    ('initial_credits', '1000'),
    ('initial_turns', '1000'),
    ('initial_energy', '1000'),
    ('turns_per_tick', '100'),
    ('max_players', '1000'),
    ('game_started', NOW()::TEXT);
