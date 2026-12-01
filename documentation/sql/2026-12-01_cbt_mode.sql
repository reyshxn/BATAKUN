-- BATAKUN — Mode CBT (Kuis & Ujian) on/off
-- Grup: cbt, key: cbt_mode_enabled, boolean. Nilai 1 = aktif, 0 = nonaktif.

INSERT INTO application_settings (setting_group, setting_key, setting_value, value_type)
SELECT 'cbt', 'cbt_mode_enabled', '1', 'boolean'
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM application_settings WHERE setting_key = 'cbt_mode_enabled'
);
