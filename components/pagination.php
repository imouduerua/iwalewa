
<?php
  require_once 'db/connection.php';
?>
<!DOCTYPE html>
<html>
<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iwalewa Gallery of Arts</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Boostrap icon-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google fonts -->
 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@300&family=PT+Sans+Narrow&display=swap" rel="stylesheet">

 <!-- Css files -->
 <link rel="stylesheet" href="components/mystyles.css">
 

<!--PRODUCTS DISPLAY-->
<style type="text/css">
  .zoom-container {
  overflow: hidden;
  display: inline-block; /* Ensures container fits image size */
}

.zoom-container img {
  transition: transform 0.3s ease;
  display: block; /* Removes extra space below image */
}

.zoom-container:hover  {
  transform: scale(1.7); /* You can adjust the zoom level */
  cursor: zoom-in;
}
.zoom-container img {
  transform-origin: center center;
  width: 100%;
  height: auto;
}
</style>
  
</head>
<body style="font-family: 'Commissioner';">
  


<div class='container-fluid row border-bottom'>
<?php
  $bring=mysqli_query($connect, "SELECT * FROM artworks");
  if (mysqli_num_rows($bring) > 0) {
    while ($row = mysqli_fetch_array($bring)) {
      $id = $row['id'];
      $title = $row['title'];
      $description = $row['description'];
      $price = $row['price'];
      $year = $row['year'];
      $stock = $row['stock'];
      $image = $row['image'];
      $artist = $row['artist'];
      
      echo "
       <div class='col-sm-6 col-md-3 col-lg-3 row mr-1 my-1'>
        <div class='col-12'>
          <a href='product_descriptions?id=$id' class='text-dark' style='text-decoration: none;'>
            <div class='zoom-container' style=''>
             <img src='uploads/$image' style='width:100%; height:auto;'>
            </div>
           <h6 class='fw-bold'>$title</h6>
         <p style='text-transform: capitalize;'>$artist/ $year</p>
        <p class='fw-lighter'>$description</p></a>
        <h6 class='fw-bold'>$$price</h6>
        </div>
       </div>";
      
    }
  }
?>
</div>

  <!--pagination-->
  <nav aria-label="Page navigation example">
  <ul class="pagination justify-content-end">
    <li class="page-item disabled">
      <a class="page-link">Previous</a>
    </li>
    <li class="page-item"><a class="page-link" href="#">1</a></li>
    <li class="page-item"><a class="page-link" href="#">2</a></li>
    <li class="page-item"><a class="page-link" href="#">3</a></li>
    <li class="page-item">
      <a class="page-link" href="#">Next</a>
    </li>
  </ul>
</nav>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Enable mobile click toggle for dropdowns
document.addEventListener("DOMContentLoaded", function () {
  const dropdowns = document.querySelectorAll(".nav-item.dropdown");  

  dropdowns.forEach((dropdown) => {
    const toggleLink = dropdown.querySelector(".dropdown-toggle");

    toggleLink.addEventListener("click", function (e) {
      const isMobile = window.innerWidth < 992;
      if (isMobile) {
        e.preventDefault();
        const dropdownMenu = dropdown.querySelector(".dropdown-menu");
        dropdownMenu.classList.toggle("show");
      }
    });

    // Close the dropdown if clicked outside
    document.addEventListener("click", function (e) {
      if (!dropdown.contains(e.target)) {
        const menu = dropdown.querySelector(".dropdown-menu");
        menu.classList.remove("show");
      }
    });
  });
});

</script>
</body>
</html>