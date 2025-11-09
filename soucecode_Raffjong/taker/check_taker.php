<!DOCTYPE html>
<html lang="en">
<head><title>Raffjong</title></head>
<?php
require_once("header.php");
?>
<?php 
$currentTaker = getCurrentTaker($_GET["id"]);

if(isset($_POST["success"])){
  completeTaker($_POST["id"]);
}


if(isset($_POST["cancel"])){
  cancelTaker($_POST["id"]);
}

?>

<body>

  <!-- Back to top button -->
  <div class="back-to-top"></div>

  <header>
    <?php
    require_once("nav.php");
    ?>

    <div class="container">
      <div class="page-banner">
        <div class="row justify-content-center align-items-center h-100">
          <div class="col-md-6">
            <h1 class="text-center" style="color:black;">รายละเอียด</h1>
          </div>
        </div>
      </div>
    </div>
  </header>

  <div class="page-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 py-3">
          <h2 class="title-section">ข้อมูล Taker</h2>
          <div class="divider"></div>

          <form name="regis" id="regis" action="" method="post" class="contact-form py-12 px-lg-12" enctype="multipart/form-data">
            <input type="hidden" id="id" name="id" value="<?php echo $currentTaker['id'];?>">
            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="fname">Username : <?php echo $currentTaker['username'];?></label>
              </div>
            </div>
            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="fname">ชื่อ-นามสกุล : <?php echo $currentTaker['firstname'];?> <?php echo $currentTaker['lastname'];?></label>
              </div>
            </div>
            <div class="row form-group">
              <div class="col-md-6 mb-3 mb-md-0">
                <label class="text-black" for="fname">หมายเลขโทรศัพท์ : <?php echo $currentTaker['telephone'];?></label>
              </div>
              <div class="col-md-6">
                <label class="text-black" for="lname">อีเมล : <?php echo $currentTaker['email'];?></label>
              </div>
            </div>
            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="fname">รูปบัตรประจำตัวประชาชน : <a href="images/taker/<?php echo $currentTaker['taker_citizen'];?>" target="_blank">ดูข้อมูล</a></label>
              </div>
            </div>
            <div class="row form-group">
              <div class="col-md-12 mb-3 mb-md-0">
                <label class="text-black" for="fname">รูปหน้าบุคแบงค์ : <a href="images/taker/<?php echo $currentTaker['taker_bookbank'];?>" target="_blank">ดูข้อมูล</a></label>
              </div>
            </div>

            <div class="row form-group mt-4">
              <div class="col-md-12">
                <?php if($currentTaker["taker_actives"] == 1){ ?>
                  <input type="submit" name="success" value="อนุมัติ" class="btn btn-success">
                  <input type="submit" name="cancel" value="ไม่อนุมัติ" class="btn btn-warning">
                <?php } ?>
                <input type="button" name="button" onClick="javascript:history.go(-1)" class="btn btn-danger" value="ย้อนกลับ">
              </div>
            </div>
            
          </form>
        </div>
        <div class="col-lg-6 py-3">
          <div class="img-fluid py-3 text-center">
            <?php if($currentTaker['taker_profile'] == ""){ ?>
              <img src="assets/img/taker_ico.png" alt="" class="img-fluid">
            <?php }else{ ?>
              <img src="images/taker/<?php echo $currentTaker['taker_profile'];?>" alt="" class="img-fluid">
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  
  <?php
  require_once("footer.php");
  ?>



</body>
</html>