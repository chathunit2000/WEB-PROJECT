<?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>

<header style="background: white; border-bottom: 1px solid #e5e5e5; padding: 15px 0; position: sticky; top: 0; z-index: 100;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
            <a href="home.php"><img
    src="https://uploadthingy.s3.us-west-1.amazonaws.com/3MSMKntcjufZLnq8YEb33f/logo.png"
    alt="Fashion Store Logo"
    style="height: 50px;"
/></a>
<nav>
   <ul style="display: flex; list-style: none; gap: 30px; margin: 0; padding: 0;">
      <li>
         <a href="cat.php?category=new" 
            style="text-decoration: none; color: #333; font-weight: 500; transition: color 0.3s ease;" 
            onmouseover="this.style.color='#666'" onmouseout="this.style.color='#333'">
            New & Featured
         </a>
      </li>
      <li>
         <a href="cat.php?category=men" 
            style="text-decoration: none; color: #333; font-weight: 500; transition: color 0.3s ease;" 
            onmouseover="this.style.color='#666'" onmouseout="this.style.color='#333'">
            Men
         </a>
      </li>
      <li>
         <a href="cat.php?category=women" 
            style="text-decoration: none; color: #333; font-weight: 500; transition: color 0.3s ease;" 
            onmouseover="this.style.color='#666'" onmouseout="this.style.color='#333'">
            Women
         </a>
      </li>
      <li>
         <a href="cat.php?category=kids" 
            style="text-decoration: none; color: #333; font-weight: 500; transition: color 0.3s ease;" 
            onmouseover="this.style.color='#666'" onmouseout="this.style.color='#333'">
            Kids
         </a>
      </li>
      <li>
         <a href="cat.php?category=accessories" 
            style="text-decoration: none; color: #333; font-weight: 500; transition: color 0.3s ease;" 
            onmouseover="this.style.color='#666'" onmouseout="this.style.color='#333'">
            Accessories
         </a>
      </li>
     
   </ul>
</nav>

<div style="display: flex; align-items: center; gap: 20px;">

   <!-- Search Bar -->
<form action="search_page.php" method="GET" 
      style="display: flex; align-items: center; border: 1px solid #ccc; border-radius: 20px; padding: 5px 10px; width: 100%; max-width: 400px;">
   <input type="text" name="query" placeholder="Search..." 
          style="border: none; outline: none; padding: 8px 12px; font-size: 14px; flex: 1; min-width: 100px;">
   <button type="submit" style="background: none; border: none; cursor: pointer;">
      <svg style="width: 20px; height: 20px; color: #555;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
               d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
      </svg>
   </button>
</form>


   <!-- Wishlist Icon -->
   <a href="wishlist.php" title="Wishlist" style="color: #333;">
      <svg style="width: 24px; height: 24px; transition: 0.3s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
               d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
      </svg>
   </a>

   <!-- Cart Icon -->
   <a href="cart.php" title="Cart" style="color: #333;">
   <svg style="width: 24px; height: 24px; transition: 0.3s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 3h2l.4 2m0 0L7 13h10l4-8H5.4m0 0L7 13m10 0v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m-2 0h14" />
   </svg>
</a>


<!-- Message Icon -->
<a href="contact.php" title="Messages" style="color: #333;">
   <svg style="width: 24px; height: 24px; transition: 0.3s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M7 8h10M7 12h6m-6 8l-4-4V6a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H7z"/>
   </svg>
</a>


   <!-- Sign In Button -->
<a href="login.php" 
   style="display: inline-flex; align-items: center; justify-content: center;
          padding: 12px 28px; background-color: #333; color: white; text-decoration: none; 
          border-radius: 25px; font-size: 16px; font-weight: 500; white-space: nowrap;
          transition: background-color 0.3s ease, transform 0.2s ease;">
   Sign In
</a>



</div>

            </div>
        </div>
    </header>