<div class="container">
    <div class="banner wow bounceInLeft">
        <div class="row">
        <?php
            require_once("connect.php");
            $prd = "SELECT image FROM slides WHERE status = 3";
            $result = mysqli_query($conn, $prd);
            while ($kq = mysqli_fetch_assoc($result)) { 
        ?>
            <div class="col-md-2 col-sm-4 col-6 text-center">
                <div class="thumbnail"> 
                    <div class="hoverimage1">
                        <img src=" <?php echo $kq['image']; ?>" alt="Generic placeholder thumbnail" width="80%" height ="20%">
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
</div>
