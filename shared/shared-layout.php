<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InstaKey Shared Layout Contract</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
  <!--
    Shared Layout Contract (Include-ready, HTML phase)

    Public pages should follow this shell order:
    1) .announce
    2) header#header-section
    3) nav
    4) page-specific <main>
    5) footer#footer

    Style ownership:
    - ../styles/style.css     -> shared shell + global tokens
    - ../styles/{page}.css    -> page-specific layout/components only
    - Avoid inline style attributes in markup.
  -->

  <div class="announce" id="announce">
    Limited Time Offer: <strong>15%–70% Off</strong> storewide &mdash;
    <a href="../customer-pages/index.html#category-section">Shop Now &rarr;</a>
  </div>

  <? include '../shared/header.php';?> 

  <? include '../shared/nav.php';?> 
  


  <? include '../shared/footer.php';?>

</body>
</html>
