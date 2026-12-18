<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>layoutit-project</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container">
    <!--header-->
    <div class="row">
      <div class="col-12"> 
        <?php include_once 'header.php' ; ?>
      </div>
    </div>
    <!--menu-->
    <div class="row">
      <div class="col-12">
        <?php include_once 'menu.php' ; ?> 
      </div>
    </div>
    <!--main-->
    <div class="row">
      <div class="col-9">
       <?php //include_once 'main.php'; ?>
            <?php
            //tampilkan halaman web sesuai request di url
            if(!empty($req)){
                  include_once $req.'.php';
            }
            else{
                  include_once 'home.php';
            }
            ?>
      </div>
    <!--sidebar-->
      <div class="col-3">
        <?php include_once 'sidebar.php' ; ?>
      </div>
    </div>
    <!--footer-->
    <div class="row">
        <?php include_once 'footer.php' ; ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>