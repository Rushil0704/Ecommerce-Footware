<div class="side-menu animate-dropdown outer-bottom-xs">
    <div class="head"><i class="icon fa fa-align-justify fa-fw"></i> Categories</div>
    <nav class="yamm megamenu-horizontal" role="navigation">

        <ul class="nav">
            <li class="dropdown menu-item">
                <?php $sql = mysqli_query($con, "select id,categoryName  from category");
                while ($row = mysqli_fetch_array($sql)) {
                ?>
                    <a href="category.php?cid=<?php echo $row['id']; ?>" class="dropdown-toggle"><i class="icon fa fa-desktop fa-fw"></i>
                        <?php echo $row['categoryName']; ?></a>
                <?php } ?>

            </li>
        </ul>
    </nav>
</div>

<!-- <div class="side-menu animate-dropdown outer-bottom-xs">
    <div class="head"><i class="icon fa fa-align-justify fa-fw"></i>brands</div>        
    <nav class="yamm megamenu-horizontal" role="navigation">
  
        <ul class="nav">
            <li class="dropdown menu-item">
              <?php $sql = mysqli_query($con, "select brand_id,brand_title  from brand");
                while ($row = mysqli_fetch_array($sql)) {
                ?>
                <a href="brand.php?bid=<?php echo $row['brand_id']; ?>" class="dropdown-toggle"><i class="icon fa fa-desktop fa-fw"></i>
                <?php echo $row['brand_title']; ?></a>
                <?php } ?>
                        
</li>
</ul>
    </nav>
</div> -->

<div class="side-menu animate-dropdown outer-bottom-xs">
    <div class="head"><i class="icon fa fa-align-justify fa-fw"></i>brands</div>
    <nav class="yamm megamenu-horizontal" role="navigation">

        <ul class="nav" style="max-height: 200px; overflow-y: auto;">
            <li class="dropdown menu-item">
                <?php
                $sql = mysqli_query($con, "select brand_id,brand_title from brand");
                while ($row = mysqli_fetch_array($sql)) {
                ?>
                    <a href="brand.php?bid=<?php echo $row['brand_id']; ?>" class="dropdown-toggle"><i class="icon fa fa-desktop fa-fw"></i>
                        <?php echo $row['brand_title']; ?></a>
                <?php } ?>
            </li>
        </ul>
    </nav>
</div>