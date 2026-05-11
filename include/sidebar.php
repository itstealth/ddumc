<div class="col-lg-3">

    <img src="images/support-image.png">
    </br>

    <div class="fancy-title title-border" style="margin:25px 0 10px 0">
        <h4>Quick Links</h4>
    </div>

    <ul class="list-group">

        <?php
        $sidebar = mysqli_query($obj->con(), "select * from main_nav where type='sidebar' && status='1' order by sort_order");
        while ($row_side = mysqli_fetch_object($sidebar)) {
        ?>

            <li class="list-group-item">
                <a href="<?php if (!empty($row_side->url)) {
                                echo $row_side->url;
                            } else if (!empty($row_side->page_id)) {
                                echo 'page/' . ShowUrl('content', 'url', $row_side->page_id);
                            }  ?>"><?php echo $row_side->title ?></a>
            </li>
        <?php } ?>


    </ul>
</div>