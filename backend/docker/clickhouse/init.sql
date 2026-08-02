CREATE DATABASE IF NOT EXISTS miningpulse_analytics;

CREATE TABLE IF NOT EXISTS miningpulse_analytics.incident_events
(
    id            UUID,
    sensor_node_id UUID,
    type          String,
    confirmation_status String,
    detected_at   DateTime,
    battery_level UInt8,
    rssi          Int16,
    created_at    DateTime DEFAULT now()
) ENGINE = MergeTree()
PARTITION BY toYYYYMM(detected_at)
ORDER BY (sensor_node_id, detected_at);

CREATE TABLE IF NOT EXISTS miningpulse_analytics.vision_captures
(
    id              UUID,
    vision_node_id  UUID,
    file_path       String,
    file_size       UInt32,
    captured_at     DateTime,
    detection_type  String  DEFAULT '',
    confidence      Float32 DEFAULT 0,
    created_at      DateTime DEFAULT now()
) ENGINE = MergeTree()
PARTITION BY toYYYYMM(captured_at)
ORDER BY (vision_node_id, captured_at);
