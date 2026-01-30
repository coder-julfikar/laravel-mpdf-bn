### Commands

```bash
composer create-project laravel/laravel lv-mpdf-bn "8.*"
php artisan --version
composer require mpdf/mpdf
```

### Parameters:
- **_useOTL => 0xFF_**: This tells mPDF to use its internal **OpenType Layout engine**. This engine is responsible for seeing "স" + "ো" and knowing it should be rendered as "সো".

- **_autoScriptToLang_**: It sees the Bengali Unicode range and says, "Aha! This isn't Latin text; this is Bengali script."

- **_autoLangToFont_**: It then looks at your fontdata and says, "I see a font here (solaimanlipi) that has useOTL enabled. I will now use that font to join the characters (like putting the 'কার' in the right place)."