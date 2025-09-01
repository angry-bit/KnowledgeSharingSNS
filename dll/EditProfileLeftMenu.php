<table width="200" border="0" cellspacing="0" cellpadding="0" id="editProfileMenu">
  <tr 
  	  <?php 
	  if(isset($_GET['basic']))
	  { 
	  	echo "class=subjectSelected"; 
	  } 
	  ?>
  >
    <td><a href="editprofile.php?basic">Personal Information</a></td>
  </tr>
  <tr
      <?php 
	  if(isset($_GET['cpw']))
	  { 
	  	echo "class=subjectSelected"; 
	  } 
	  ?>
  >
    <td><a href="editprofile.php?cpw">Change Password</a></td>
  </tr>
  <tr
        <?php 
	  if(isset($_GET['cpic']))
	  { 
	  	echo "class=subjectSelected"; 
	  } 
	  ?>
  >
    <td><a href="editprofile.php?cpic">Profile Picture</a></td>
  </tr>
  <tr>
    <td><a href="#">Educational </a></td>
  </tr>
</table>
