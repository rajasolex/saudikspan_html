  <!-- Modal -->
  <div class="modal fade" id="editModal1" role="dialog">
    <div class="modal-dialog">
      <form action="../edit_images.php?getid=1" method="post" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title abc">Edit Typing Text & Picture</h4>
            <a href="" data-dismiss="modal"><h3 style="color: #fff;">X</h3></a>
          </div>
          <div class="modal-body">
            <?php 
            $editdata = "SELECT * FROM edit_website WHERE id = 1";
            $dataResult = $connect->query($editdata);
            while ($row = $dataResult->fetch_array()) {
              $Slogan = $row['slogan'];
              $Path = $row['picpath'];
            }
            ?>
            <label class="col-md-4">Typing Text:  </label>
            <input class="col-md-7" type="text" name="slogan" value="<?php echo $Slogan; ?>"><br>
            <label class="col-md-4">Picture Name:  </label>
            <input class="col-md-7" type="text" value="<?php echo $Path; ?>" readonly><br><br>
            <label class="col-md-5">Change Picture:  </label>
            <div class="col-md-2"><img src="../../img/intro-carousel/<?php echo $Path; ?>" id="output1" style="height: 150px; width: 250px;"/>
            </div><br>
            <input class="col-md-8" type="file" name="image" accept="image/*" onchange="loadPicture1(event)">             
          </div>
          <div class="modal-footer">
            <button style="float: left;" type="submit" class="btn btn-success">Save Changes</button>
          </div> 
        </div>
      </form>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="editModal2" role="dialog">
    <div class="modal-dialog">
      <form action="../edit_images.php?getid=2" method="post" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title abc">Edit Typing Text & Picture</h4>
            <a href="" data-dismiss="modal"><h3 style="color: #fff;">X</h3></a>
          </div>
          <div class="modal-body">
            <?php 
            $editdata = "SELECT * FROM edit_website WHERE id = 2";
            $dataResult = $connect->query($editdata);
            while ($row = $dataResult->fetch_array()) {
              $Slogan = $row['slogan'];
              $Path = $row['picpath'];
            }
            ?>
            <label class="col-md-4">Typing Text:  </label>
            <input class="col-md-7" type="text" name="slogan" value="<?php echo $Slogan; ?>"><br>
            <label class="col-md-4">Picture Name:  </label>
            <input class="col-md-7" type="text" value="<?php echo $Path; ?>" readonly><br>
            <label class="col-md-4">Change Picture:  </label>
            <div class="col-md-2"><img src="../../img/intro-carousel/<?php echo $Path; ?>" id="output2" style="height: 150px; width: 250px;"/>
            </div><br>
            <input class="col-md-8" type="file" name="image" accept="image/*" onchange="loadPicture2(event)">
          </div>
          <div class="modal-footer">
            <button style="float: left;" type="submit" class="btn btn-success">Save Changes</button>
          </div> 
        </div>
      </form>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="editModal3" role="dialog">
    <div class="modal-dialog">
      <form action="../edit_images.php?getid=3" method="post" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title abc">Edit Typing Text & Picture</h4>
            <a href="" data-dismiss="modal"><h3 style="color: #fff;">X</h3></a>
          </div>
          <div class="modal-body">
            <?php 
            $editdata = "SELECT * FROM edit_website WHERE id = 3";
            $dataResult = $connect->query($editdata);
            while ($row = $dataResult->fetch_array()) {
              $Slogan = $row['slogan'];
              $Path = $row['picpath'];
            }
            ?>
            <label class="col-md-4">Typing Text:  </label>
            <input class="col-md-7" type="text" name="slogan" value="<?php echo $Slogan; ?>"><br>
            <label class="col-md-4">Picture Name:  </label>
            <input class="col-md-7" type="text" value="<?php echo $Path; ?>" readonly><br>
            <label class="col-md-4">Change Picture:  </label>
            <div class="col-md-2"><img src="../../img/intro-carousel/<?php echo $Path; ?>" id="output3" style="height: 150px; width: 250px;"/>
            </div><br>
            <input class="col-md-8" type="file" name="image" accept="image/*" onchange="loadPicture3(event)"/>
          </div>
          <div class="modal-footer">
            <button style="float: left;" type="submit" class="btn btn-success">Save Changes</button>
          </div> 
        </div>
      </form>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="editModal4" role="dialog">
    <div class="modal-dialog">
      <form action="../edit_images.php?getid=4" method="post" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title abc">Edit Typing Text & Picture</h4>
            <a href="" data-dismiss="modal"><h3 style="color: #fff;">X</h3></a>
          </div>
          <div class="modal-body">
            <?php 
            $editdata = "SELECT * FROM edit_website WHERE id = 4";
            $dataResult = $connect->query($editdata);
            while ($row = $dataResult->fetch_array()) {
              $Slogan = $row['slogan'];
              $Path = $row['picpath'];
            }
            ?>
            <label class="col-md-4">Typing Text:  </label>
            <input class="col-md-7" type="text" name="slogan" value="<?php echo $Slogan; ?>"><br>
            <label class="col-md-4">Picture Name:  </label>
            <input class="col-md-7" type="text" value="<?php echo $Path; ?>" readonly><br>
            <label class="col-md-4">Change Picture:  </label>
            <div class="col-md-2"><img src="../../img/intro-carousel/<?php echo $Path; ?>" id="output4" style="height: 150px; width: 250px;"/>
            </div><br>
            <input class="col-md-8" type="file" name="image" accept="image/*" onchange="loadPicture4(event)"/>
          </div>
          <div class="modal-footer">
            <button style="float: left;" type="submit" class="btn btn-success">Save Changes</button>
          </div> 
        </div>
      </form>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="editModal5" role="dialog">
    <div class="modal-dialog">
      <form action="../edit_images.php?getid=5" method="post" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title abc">Edit Typing Text & Picture</h4>
            <a href="" data-dismiss="modal"><h3 style="color: #fff;">X</h3></a>
          </div>
          <div class="modal-body">
            <?php 
            $editdata = "SELECT * FROM edit_website WHERE id = 5";
            $dataResult = $connect->query($editdata);
            while ($row = $dataResult->fetch_array()) {
              $Slogan = $row['slogan'];
              $Path = $row['picpath'];
            }
            ?>
            <label class="col-md-4">Typing Text:  </label>
            <input class="col-md-7" type="text" name="slogan" value="<?php echo $Slogan; ?>"><br>
            <label class="col-md-4">Picture Name:  </label>
            <input class="col-md-7" type="text" value="<?php echo $Path; ?>" readonly><br>
            <label class="col-md-4">Change Picture:  </label>
            <div class="col-md-2"><img src="../../img/intro-carousel/<?php echo $Path; ?>" id="output5" style="height: 150px; width: 250px;"/>
            </div><br>
            <input class="col-md-8" type="file" name="image" accept="image/*" onchange="loadPicture5(event)"/>
          </div>
          <div class="modal-footer">
            <button style="float: left;" type="submit" class="btn btn-success">Save Changes</button>
          </div> 
        </div>
      </form>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="editModal6" role="dialog">
    <div class="modal-dialog">
      <form action="../edit_images.php?getid=6" method="post" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title abc">Edit Typing Text & Picture</h4>
            <a href="" data-dismiss="modal"><h3 style="color: #fff;">X</h3></a>
          </div>
          <div class="modal-body">
            <?php 
            $editdata = "SELECT * FROM edit_website WHERE id = 6";
            $dataResult = $connect->query($editdata);
            while ($row = $dataResult->fetch_array()) {
              $Slogan = $row['slogan'];
              $Path = $row['picpath'];
            }
            ?>
            <label class="col-md-4">Typing Text:  </label>
            <input class="col-md-7" type="text" name="slogan" value="<?php echo $Slogan; ?>"><br>
            <label class="col-md-4">Picture Name:  </label>
            <input class="col-md-7" type="text" value="<?php echo $Path; ?>" readonly><br>
            <label class="col-md-4">Change Picture:  </label>
            <div class="col-md-2"><img src="../../img/intro-carousel/<?php echo $Path; ?>" id="output6" style="height: 150px; width: 250px;"/>
            </div><br>
            <input class="col-md-8" type="file" name="image" accept="image/*" onchange="loadPicture6(event)"/>
          </div>
          <div class="modal-footer">
            <button style="float: left;" type="submit" class="btn btn-success">Save Changes</button>
          </div> 
        </div>
      </form>
    </div>
  </div>
  <!-- Modal -->
  <div class="modal fade" id="editModal7" role="dialog">
    <div class="modal-dialog">
      <form action="../edit_images.php?getid=7" method="post" enctype="multipart/form-data">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title abc">Edit Typing Text & Picture</h4>
            <a href="" data-dismiss="modal"><h3 style="color: #fff;">X</h3></a>
          </div>
          <div class="modal-body">
            <?php 
            $editdata = "SELECT * FROM edit_website WHERE id = 7";
            $dataResult = $connect->query($editdata);
            while ($row = $dataResult->fetch_array()) {
              $Slogan = $row['slogan'];
              $Path = $row['picpath'];
            }
            ?>
            <label class="col-md-4">Typing Text:  </label>
            <input class="col-md-7" type="text" name="slogan" value="<?php echo $Slogan; ?>"><br>
            <label class="col-md-4">Picture Name:  </label>
            <input class="col-md-7" type="text" value="<?php echo $Path; ?>" readonly><br>
            <label class="col-md-4">Change Picture:  </label>
            <div class="col-md-2"><img src="../../img/intro-carousel/<?php echo $Path; ?>" id="output7" style="height: 150px; width: 250px;"/>
            </div><br>
            <input class="col-md-8" type="file" name="image" accept="image/*" onchange="loadPicture7(event)"/>
          </div>
          <div class="modal-footer">
            <button style="float: left;" type="submit" class="btn btn-success">Save Changes</button>
          </div> 
        </div>
      </form>
    </div>
  </div>