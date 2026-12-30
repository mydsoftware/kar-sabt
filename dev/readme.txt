پوشه dev فقط برای ساخت و بازتولید فایل‌های CSS و JavaScript فشرده‌شده موردنیاز است.

اگر قصد اجرای فرایند Build را ندارید، وجود این پوشه برای اجرای عادی قالب ضروری نیست.

## پیش‌نیازها

- Node.js نسخه ۱۸ یا بالاتر
- npm

## راه‌اندازی

در ترمینال وارد پوشه dev شوید و وابستگی‌ها را نصب کنید:

```bash
npm ci
```

## اجرای آزمون‌ها

```bash
npm test
```

## ساخت فایل‌های بهینه‌شده

```bash
npx gulp minifyKarSabt
npx gulp minifyKarSabtCSS
npx gulp minifyKarSabtJS
```

## حذف فایل‌های بهینه‌شده

```bash
npx gulp deleteKarSabt
npx gulp deleteKarSabtCSS
npx gulp deleteKarSabtJS
```

## ساخت نسخه مستقل ابزار Build

برای ساخت نسخه Bundled ابزارهای Build، فایل webpack.config_bundle_gulp.js را بررسی کنید. Manifest مورد استفاده این فرایند package_bundle_gulp.json است.

تمام ابزارها و اسکریپت‌های توسعه این محصول تحت هویت MYD Software و KAR-SABT نگهداری می‌شوند.
