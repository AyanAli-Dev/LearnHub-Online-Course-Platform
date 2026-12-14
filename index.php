<?php
$courses = [
  ["title"=>"Complete Web Development", "teacher"=>"Ayan Ali", "price"=>5000, "lessons"=>"45 Lessons", "rating"=>"4.9", "emoji"=>"💻"],
  ["title"=>"Logo & Graphic Designing", "teacher"=>"Ayan Ali", "price"=>3500, "lessons"=>"30 Lessons", "rating"=>"4.8", "emoji"=>"🎨"],
  ["title"=>"English Speaking Course", "teacher"=>"Hira F.", "price"=>2500, "lessons"=>"25 Lessons", "rating"=>"5.0", "emoji"=>"🗣️"],
  ["title"=>"Video Editing Masterclass", "teacher"=>"Mahnoor S.", "price"=>4000, "lessons"=>"35 Lessons", "rating"=>"4.9", "emoji"=>"🎬"],
];
?>
<!DOCTYPE html>
<html>
<head><title>LearnHub - Learn Anything Online</title>
<style>
body{font-family:Arial; margin:0; background:#f5f5f5}
.header{background:#111; color:white; padding:15px 30px; display:flex; justify-content:space-between}
.logo{font-size:24px; font-weight:bold; color:#a78bfa}
.header a{color:white; text-decoration:none; margin:0 12px}
.hero{background:#6d28d9; color:white; text-align:center; padding:50px 20px}
.courses{display:flex; flex-wrap:wrap; gap:20px; justify-content:center; padding:30px}
.card{background:white; width:250px; padding:20px; border-radius:15px; text-align:center; box-shadow:0 0 10px #ddd}
.card .emoji{font-size:55px}
button{background:#6d28d9; color:white; border:none; padding:10px 18px; border-radius:10px; cursor:pointer; margin-top:10px}
.footer{background:#111; color:white; text-align:center; padding:15px}
</style>
</head>
<body>
<div class="header"><div class="logo">🎓 LearnHub</div><div><a href="index.php">Home</a> <a href="#">Courses</a> <a href="#">Login</a> <a href="#">Join</a></div></div>
<div class="hero"><h1>Seekho Kuch Naya, Ghar Bethe 🎓</h1><p>Web Development, Designing, English - Sab Courses Ek Jagah</p></div>
<div class="courses">
<?php foreach($courses as $c){ ?>
<div class="card"><div class="emoji"><?php echo $c['emoji']; ?></div><h3><?php echo $c['title']; ?></h3><p>Teacher: <?php echo $c['teacher']; ?></p><p>⭐ <?php echo $c['rating']; ?> | <?php echo $c['lessons']; ?></p><p><b>Rs. <?php echo $c['price']; ?></b></p><button>View Course →</button></div>
<?php } ?>
</div>
<div class="footer"><p>© 2026 LearnHub - All Rights Reserved</p></div>
</body>
</html>
