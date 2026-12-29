SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'FRA' INTO @coid0;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'GLP' INTO @coid1;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'GUF' INTO @coid2;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'PYF' INTO @coid3;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'MTQ' INTO @coid4;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'MYT' INTO @coid5;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'REU' INTO @coid6;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'NCL' INTO @coid7;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'SPM' INTO @coid8;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'WLF' INTO @coid9;
SELECT countries_id FROM countries WHERE countries_iso_code_3 = 'ATF' INTO @coid10;

# Replace zone id (to be deleted) with corresponding zone name before deleting zones.
UPDATE address_book a
LEFT JOIN zones z ON a.entry_zone_id = z.zone_id AND a.entry_country_id = z.zone_country_id
SET a.entry_state = z.zone_name, a.entry_zone_id = 0
WHERE z.zone_id IS NOT NULL AND a.entry_country_id IN (@coid0,@coid1,@coid2,@coid3,@coid4,@coid5,@coid6,@coid7,@coid8,@coid9,@coid10);

# Delete zone to geo zones references to deleted zones
DELETE gz.*
FROM zones_to_geo_zones gz
LEFT JOIN zones z ON gz.zone_id = z.zone_id AND gz.zone_country_id = z.zone_country_id
WHERE z.zone_id IS NOT NULL AND gz.zone_country_id IN (@coid0,@coid1,@coid2,@coid3,@coid4,@coid5,@coid6,@coid7,@coid8,@coid9,@coid10);

# Clear the store zone if it is one of the deleted zones
UPDATE configuration SET configuration_value = '0' WHERE configuration_key = 'STORE_ZONE' AND configuration_value IN (
SELECT zone_id FROM zones WHERE zone_country_id IN (@coid0,@coid1,@coid2,@coid3,@coid4,@coid5,@coid6,@coid7,@coid8,@coid9,@coid10));

# Delete French zones
DELETE FROM zones WHERE zone_country_id IN (@coid0,@coid1,@coid2,@coid3,@coid4,@coid5,@coid6,@coid7,@coid8,@coid9,@coid10);
