# Integration notes

- Public PHP pages use the product storefront's light background, dark header and turquoise accent. Darker turquoise is used for accessible text and buttons. The blog has its own green palette; its CSS is unchanged. TailAdmin is unchanged.
- Home / Contact links in the standalone product and blog use ../../../public/ and ../../../public/contact. PHP storefront links use storefront_url() so the project folder can be renamed. Home search forwards q to the product listing.
- Product and cart API URLs use ../../api instead of a hardcoded project name.
- Import database/fashion-center-brand.sql into company_web. No schema changes. Existing uploaded logo is preserved. The supplied SVG is a trusted static asset, not an arbitrary upload.
- The standalone task3-4 module uses a different database (shopzone), configured in task3-4/config/database.php. Import task3-4/database/shopzone.sql if missing, into shopzone, not company_web. Home Latest products still reads company_web.products; merging the schemas is outside these changes.
- For XAMPP, keep public/ and task3-4/ as siblings in the same project directory. No need to rename the folder.
