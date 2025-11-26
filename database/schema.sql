-- BlackNova Traders Database Schema
-- PostgreSQL 12+

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Ships table (player entities)
CREATE TABLE IF NOT EXISTS ships (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL,
    sector_id INTEGER NOT NULL,

    -- Resources
    credits BIGINT DEFAULT 1000,
    turns INTEGER DEFAULT 1000,
    energy INTEGER DEFAULT 1000,

    -- Hull and Status
    hull INTEGER DEFAULT 100,
    max_hull INTEGER DEFAULT 100,

    -- Equipment levels
    engines INTEGER DEFAULT 1,
    weapons INTEGER DEFAULT 1,
    shields INTEGER DEFAULT 0,
    cargo_holds INTEGER DEFAULT 5,

    -- Cargo (JSONB for flexibility)
    cargo_ore INTEGER DEFAULT 0,
    cargo_organics INTEGER DEFAULT 0,
    cargo_equipment INTEGER DEFAULT 0,

    -- Tracking
    total_worth BIGINT DEFAULT 1000,
    kills INTEGER DEFAULT 0,
    deaths INTEGER DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_sector FOREIGN KEY (sector_id) REFERENCES sectors(id)
);

-- Sectors (the game map)
CREATE TABLE IF NOT EXISTS sectors (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100),
    zone_type VARCHAR(20) DEFAULT 'neutral', -- neutral, federated, war
    has_port BOOLEAN DEFAULT FALSE,
    has_planet BOOLEAN DEFAULT FALSE,
    beacon TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sector links (movement graph)
CREATE TABLE IF NOT EXISTS sector_links (
    id SERIAL PRIMARY KEY,
    source_sector_id INTEGER NOT NULL REFERENCES sectors(id) ON DELETE CASCADE,
    target_sector_id INTEGER NOT NULL REFERENCES sectors(id) ON DELETE CASCADE,
    is_one_way BOOLEAN DEFAULT FALSE,

    UNIQUE(source_sector_id, target_sector_id)
);

CREATE INDEX idx_sector_links_source ON sector_links(source_sector_id);
CREATE INDEX idx_sector_links_target ON sector_links(target_sector_id);

-- Ports (trading stations)
CREATE TABLE IF NOT EXISTS ports (
    id SERIAL PRIMARY KEY,
    sector_id INTEGER UNIQUE NOT NULL REFERENCES sectors(id) ON DELETE CASCADE,
    name VARCHAR(100) NOT NULL,
    port_type VARCHAR(20) DEFAULT 'mixed', -- ore, organics, equipment, mixed

    -- Ore
    ore_stock INTEGER DEFAULT 0,
    ore_capacity INTEGER DEFAULT 10000,
    ore_price INTEGER DEFAULT 10,

    -- Organics
    organics_stock INTEGER DEFAULT 0,
    organics_capacity INTEGER DEFAULT 10000,
    organics_price INTEGER DEFAULT 15,

    -- Equipment
    equipment_stock INTEGER DEFAULT 0,
    equipment_capacity INTEGER DEFAULT 10000,
    equipment_price INTEGER DEFAULT 20,

    last_trade TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Planets (player-owned bases)
CREATE TABLE IF NOT EXISTS planets (
    id SERIAL PRIMARY KEY,
    sector_id INTEGER UNIQUE NOT NULL REFERENCES sectors(id) ON DELETE CASCADE,
    owner_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    name VARCHAR(100) NOT NULL,

    -- Defenses
    fighters INTEGER DEFAULT 0,
    shields INTEGER DEFAULT 0,

    -- Storage
    ore INTEGER DEFAULT 0,
    organics INTEGER DEFAULT 0,
    equipment INTEGER DEFAULT 0,
    credits BIGINT DEFAULT 0,

    -- Colonists
    colonists INTEGER DEFAULT 0,
    max_colonists INTEGER DEFAULT 100,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Game events log
CREATE TABLE IF NOT EXISTS game_events (
    id SERIAL PRIMARY KEY,
    event_type VARCHAR(50) NOT NULL, -- combat, trade, movement, etc
    user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
    sector_id INTEGER REFERENCES sectors(id) ON DELETE SET NULL,
    description TEXT,
    data JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_events_user ON game_events(user_id);
CREATE INDEX idx_events_type ON game_events(event_type);
CREATE INDEX idx_events_created ON game_events(created_at);

-- Combat log
CREATE TABLE IF NOT EXISTS combat_logs (
    id SERIAL PRIMARY KEY,
    attacker_id INTEGER REFERENCES ships(id) ON DELETE SET NULL,
    defender_id INTEGER REFERENCES ships(id) ON DELETE SET NULL,
    sector_id INTEGER REFERENCES sectors(id) ON DELETE SET NULL,

    attacker_damage INTEGER DEFAULT 0,
    defender_damage INTEGER DEFAULT 0,
    winner_id INTEGER,

    credits_stolen BIGINT DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Game settings
CREATE TABLE IF NOT EXISTS game_settings (
    key VARCHAR(100) PRIMARY KEY,
    value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Indexes for performance
CREATE INDEX idx_ships_user ON ships(user_id);
CREATE INDEX idx_ships_sector ON ships(sector_id);
CREATE INDEX idx_sectors_has_port ON sectors(has_port);
CREATE INDEX idx_sectors_has_planet ON sectors(has_planet);
CREATE INDEX idx_planets_owner ON planets(owner_id);

-- Function to update updated_at timestamp
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

-- Triggers for updated_at
CREATE TRIGGER update_ships_updated_at BEFORE UPDATE ON ships
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_ports_updated_at BEFORE UPDATE ON ports
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_planets_updated_at BEFORE UPDATE ON planets
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
