USE company_web;
UPDATE site_settings SET setting_value='Fashion Center' WHERE setting_key='company_name' AND setting_value='Company Website';
INSERT INTO site_settings (setting_key,setting_value) VALUES
('company_name','Fashion Center'),('home_title','Discover More Before You Buy'),('home_intro','Explore electronics, clothing and accessories for everyday life.'),('contact_title','We are here to help'),('contact_intro','Questions about products or your order? Send us a message.'),('contact_hours','Monday – Saturday, 9 AM – 6 PM')
ON DUPLICATE KEY UPDATE setting_value=site_settings.setting_value;
INSERT INTO pages (slug,title,body,meta_description) VALUES
('about','Shopping made simpler','Fashion Center brings together everyday essentials, electronics and fashion. Our goal is to make discovering products simple and convenient.','Discover the Fashion Center story.'),
('faq','Frequently asked questions','Find answers to common questions about shopping with Fashion Center.','Answers to common Fashion Center questions.')
ON DUPLICATE KEY UPDATE title=pages.title;
INSERT INTO faqs (question,answer,sort_order,is_visible)
SELECT 'How can I find a product?','Open Products and search by keyword.',10,1 WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE question='How can I find a product?');
INSERT INTO faqs (question,answer,sort_order,is_visible)
SELECT 'How do I contact customer support?','Open Contact and submit your name, email and message.',20,1 WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE question='How do I contact customer support?');
INSERT INTO faqs (question,answer,sort_order,is_visible)
SELECT 'How can I update my account?','Sign in, then open your profile to update your personal details.',30,1 WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE question='How can I update my account?');
