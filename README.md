# Projektuppgift | Webbutveckling för WordPress

## CykelNord – Fiktivt cykelföretag som erbjuder cykelresor i Sverige

Jag skapar i detta projekt en webbplats, genom WordPress, för det fiktiva företaget CykelNord som erbjuder cykelresor och mekarkurser i Sverige. Webbplatsen byggdes till en början med enbart HTML, CSS samt JavaScript och anpassades sedan till PHP-kod för att lämpa sig på WordPress.

Webbplatsens syfte är att hjälpa personalen på CykelNord, genom rollerna **Admin**, **Redaktör** och **Författare**, att administrera hemsidan och kunna skapa egna nyheter, mekarkurser & guider, cykelresor samt övrigt innehåll. Anpassade fält i adminpanelen på WordPress användes även för att skapa mer dynamiskt innehåll, exempelvis för att kunna lägga till höjdmeter och pris på cykelresor.

## Publicerad webbplats
Länk: https://studenter.miun.se/~fibe2504/writeable/cykelnord


![Startsidan med vintertema samt widget under hero](image.png)

## Webbplatsens sidor

* **Startsida** (`front-page.php`) Hero med sommar- eller vinterbild, valfri inforuta som en widget, ett kort intro om företaget samt utvalda resor och kommande datum för mekarskolan.
* **Cykelresor & turer** (`page-cykelresor-turer.php`, `single-cykelresa.php`) Listan med alla resor och en egen sida för varje tur. Resorna läggs in under `cykelresa` med anpassade fält för etikett, distans, höjdmeter, pris och om de ska synas på startsidan genom featured.
* **Mekarskola** (`page-mekarskola.php`) Info om mekarkurserna och kommande datum. Varje kurstillfälle läggs in under en egen workshop-meny i wp-admin med datum och antal platser.
* **Nyheter** (`home.php`, `single.php`) Nyheter och guider, både listan och själva inläggen.
* **Om oss** (`page-om-oss.php`) Presentation av CykelNord.
* **Kontakt** (`page-kontakt.php`) Kontaktuppgifter och formulär via Contact Form 7.
* **Villkorssidor** (`template-terms.php`) Mall för tillgänglighet, integritetspolicy och bokningsvillkor.
* **Vanliga undersidor** (`page.php`, `template-column.php`, `template-image-left.php`) Mallar för att skapa nya sidor. Standardmallen har bild till höger, `template-column.php` har bilden överst och `template-image-left.php` har den till vänster. Det går också att lägga till en valfri rad (`eyebrow`) genom ett anpassat fält ovanför sidtiteln.
* **404-sida** (`404.php`, `searchform.php`) Visas när en sida inte finns tillsammans med sökfält och länkar till andra sidor och startsidan.

## Validering och SEO
Webbplatsen validerades först med W3C Validator för HTML och CSS och därefter med WAVE samt Axe DevTools. Jag insåg även att W3C's valideringstjänster blivit hackade och valde därför att fortsätta med andra verktyg. 

SEO-optimering gjordes främst genom Yoast pluginet på WordPress.

## Reflektioner
Att skapa en webbplats med WordPress tycker jag är utmanande men roligt. Det är enklare i början men kan vara svårare när man vill skapa mer funktionalitet och anpassning. 

Exempelvis för hur personalen till företaget ska kunna administrera innehåll på mest lämpliga vis. Jag skapade först många anpassade fält men valde sedan att lägga mer innehåll via wp-admin och `the_content()`. Detta för att höja sökmotoroptimeringen och för att göra det enklare för personalen att lägga till eget innehåll.

AI användes genom Google Gemini, Microsoft Copilot och GitHub Copilot för att hjälpa till att felsöka, ge tips och vägledning samt generera delar av koden som CSS men även bilder och textinnehåll. Jag har även tagit hjälp av WordPress dokumentation, tidigare föreläsningar i kursen samt annat material med guider på nätet.

*Filip Bergander Mittuniversitetet 2026*


