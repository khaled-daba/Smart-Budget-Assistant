<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "Smart Budget Assistant")</title>

    <!-- ✅ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ مساحة لإضافة ستايلات مخصصة من الصفحات -->
    @yield("style")
  </head>
  <body class="bg-body-tertiary">

    <!-- ✅ الهيدر إذا موجود -->
    @include('include.header')

    <!-- ✅ محتوى الصفحة -->
    @yield("content")

    <!-- ✅ Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ سكربتات إضافية -->
    @yield("scripts")
  </body>
</html>
