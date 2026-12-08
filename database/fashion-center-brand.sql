-- Run in company_web; preserves custom content and existing uploaded logos.
INSERT INTO site_settings (setting_key, setting_value) VALUES ('company_name','Fashion Center')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
INSERT INTO site_settings (setting_key, setting_value) VALUES ('logo','assets/img/fashion-center-logo.svg')
ON DUPLICATE KEY UPDATE setting_value=IF(setting_value IS NULL OR setting_value='',VALUES(setting_value),setting_value);
UPDATE site_settings SET setting_value=REPLACE(setting_value,'ShopZone','Fashion Center') WHERE setting_key IN ('home_title','home_intro','contact_title','contact_intro');
UPDATE pages SET title=REPLACE(title,'ShopZone','Fashion Center'),body=REPLACE(body,'ShopZone','Fashion Center'),meta_description=REPLACE(meta_description,'ShopZone','Fashion Center') WHERE slug IN ('about','faq');
