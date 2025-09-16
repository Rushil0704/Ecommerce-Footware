<?php
include('include/config.php');
if(!empty($_POST["brand_id"])) 
{
 $id=intval($_POST['brand_id']);
$query=mysqli_query($con,"SELECT * FROM brand WHERE brand_id=$id");
?>
<option value="">Select Brand</option>
<?php
 while($row=mysqli_fetch_array($query))
 {
  ?>
  <option value="<?php echo htmlentities($row['brand_id']); ?>"><?php echo htmlentities($row['brand_title']); ?></option>
  <?php
 }
}
?>