CREATE DATABASE IF NOT EXISTS pest_analytics;

CREATE TABLE IF NOT EXISTS pest_analytics.rodent_catches
(
    id         UUID,
    trap_id    UUID,
    caught_at  DateTime,
    battery_level UInt8,
    rssi       Int16,
    created_at DateTime DEFAULT now()
) ENGINE = MergeTree()
PARTITION BY toYYYYMM(caught_at)
ORDER BY (trap_id, caught_at);

CREATE TABLE IF NOT EXISTS pest_analytics.trap_snapshots
(
    id            UUID,
    trap_id       UUID,
    file_path     String,
    file_size     UInt32,
    captured_at   DateTime,
    insect_count  UInt32  DEFAULT 0,
    insect_type   String  DEFAULT '',
    created_at    DateTime DEFAULT now()
) ENGINE = MergeTree()
PARTITION BY toYYYYMM(captured_at)
ORDER BY (trap_id, captured_at);