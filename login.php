<?php 
	include("vheader.php");
?>
   <div class="contact_section layout_padding">
    <div class="container"> 
     <h1 class="some_text">Login<span style="color: #32caeb;"></span></h1>
       <div class="mail_section">
		<form action="login_check.php" method="post">
          <input type="email" class="mail_text" placeholder="Email" name="username" required>
           <input type="password" class="mail_text" placeholder="password" name="password" required>
             <div class="form-group">
               <select class="mail_text" name="usertype" >
                 <option value="select_user">Select user</option>
                 <option value="admin">Administrator</option>
                 <option value="user">User</option>
                 <option value="depomanager">DepoManager</option>     
               </select>
             </div>    
            </div>
           <div class="send_bt">
		  <div class="send_text"> 
          <button type="submit" class="send_text" >Login</button></div>
		  </form>
       </div>
     </div>
 </div>   
<?php 
	include("footer.php");
?>