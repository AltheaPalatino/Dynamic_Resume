<?php
session_start();
require 'core/dbConfig.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$active_section = $_POST['active_section'] ?? $_GET['s'] ?? 'about';

function redirectBack($section, $msg_type = '', $msg_text = '') {
    if ($msg_type && $msg_text) {
        $_SESSION['flash_msg'] = ['type'=>$msg_type, 'text'=>$msg_text];
    }
    header("Location: index.php#{$section}");
    exit;
}


/* HANDLE POST ACTIONS */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ABOUT */
    if (isset($_POST['add_about'])) {
        $content = trim($_POST['about_content'] ?? '');
        if ($content !== '') {
            $stmt = $mysqli->prepare("INSERT INTO about_me (content, user_id) VALUES (?, ?)");
            $stmt->bind_param('si', $content, $user_id);
            $stmt->execute();
            redirectBack('about', 'success', 'About added successfully!');
        } else redirectBack('about', 'error', 'Content cannot be empty!');
    }

    if (isset($_POST['edit_about'])) {
        $id = intval($_POST['about_id']);
        $content = trim($_POST['about_content'] ?? '');
        if ($content !== '') {
            $stmt = $mysqli->prepare("UPDATE about_me SET content=? WHERE id=? AND user_id=?");
            $stmt->bind_param('sii', $content, $id, $user_id);
            $stmt->execute();
            redirectBack('about', 'success', 'About updated successfully!');
        } else redirectBack('about', 'error', 'Content cannot be empty!');
    }

    if (isset($_POST['delete_about'])) {
        $id = intval($_POST['about_id']);
        $stmt = $mysqli->prepare("DELETE FROM about_me WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $id, $user_id);
        $stmt->execute();
        redirectBack('about', 'success', 'About deleted successfully!');
    }

    /* SKILLS */
    if (isset($_POST['add_skill'])) {
        $cat = trim($_POST['skill_cat'] ?? '');
        $name = trim($_POST['skill_name'] ?? '');
        if ($cat !== '' && $name !== '') {
            $stmt = $mysqli->prepare("INSERT INTO skills (skill_category, skill_name, user_id) VALUES (?, ?, ?)");
            $stmt->bind_param('ssi', $cat, $name, $user_id);
            $stmt->execute();
            redirectBack('skills', 'success', 'Skill added successfully!');
        } else redirectBack('skills', 'error', 'Category and Skill name cannot be empty!');
    }

    if (isset($_POST['edit_skill'])) {
        $id = intval($_POST['skill_id']);
        $cat = trim($_POST['skill_cat'] ?? '');
        $name = trim($_POST['skill_name'] ?? '');
        if ($cat !== '' && $name !== '') {
            $stmt = $mysqli->prepare("UPDATE skills SET skill_category=?, skill_name=? WHERE id=? AND user_id=?");
            $stmt->bind_param('ssii', $cat, $name, $id, $user_id);
            $stmt->execute();
            redirectBack('skills', 'success', 'Skill updated successfully!');
        } else redirectBack('skills', 'error', 'Category and Skill name cannot be empty!');
    }

    if (isset($_POST['delete_skill'])) {
        $id = intval($_POST['skill_id']);
        $stmt = $mysqli->prepare("DELETE FROM skills WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $id, $user_id);
        $stmt->execute();
        redirectBack('skills', 'success', 'Skill deleted successfully!');
    }

    /* PROJECTS */
    if (isset($_POST['add_project'])) {
        $title = trim($_POST['proj_title'] ?? '');
        $desc  = trim($_POST['proj_desc'] ?? '');
        $tech  = trim($_POST['proj_tech'] ?? '');
        $imgPath = '';

        if (!empty($_FILES['proj_image']['name'])) {
            $targetDir = "uploads/projects/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $imgPath = $targetDir . time() . "_" . basename($_FILES['proj_image']['name']);
            move_uploaded_file($_FILES['proj_image']['tmp_name'], $imgPath);
        }

        if ($title !== '' && $desc !== '') {
            $stmt = $mysqli->prepare("INSERT INTO projects (title, description, tech_used, image_path, user_id) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssi', $title, $desc, $tech, $imgPath, $user_id);
            $stmt->execute();
            redirectBack('projects', 'success', 'Project added successfully!');
        } else redirectBack('projects', 'error', 'Title and Description cannot be empty!');
    }

    if (isset($_POST['edit_project'])) {
        $id = intval($_POST['proj_id']);
        $title = trim($_POST['proj_title'] ?? '');
        $desc  = trim($_POST['proj_desc'] ?? '');
        $tech  = trim($_POST['proj_tech'] ?? '');
        if (!empty($_FILES['proj_image']['name'])) {
            $targetDir = "uploads/projects/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $imgPath = $targetDir . time() . "_" . basename($_FILES['proj_image']['name']);
            move_uploaded_file($_FILES['proj_image']['tmp_name'], $imgPath);
            $stmt = $mysqli->prepare("UPDATE projects SET title=?, description=?, tech_used=?, image_path=? WHERE id=? AND user_id=?");
            $stmt->bind_param('ssssii', $title, $desc, $tech, $imgPath, $id, $user_id);
        } else {
            $stmt = $mysqli->prepare("UPDATE projects SET title=?, description=?, tech_used=? WHERE id=? AND user_id=?");
            $stmt->bind_param('sssii', $title, $desc, $tech, $id, $user_id);
        }
        $stmt->execute();
        redirectBack('projects', 'success', 'Project updated successfully!');
    }

    if (isset($_POST['delete_project'])) {
        $id = intval($_POST['proj_id']);
        $stmt = $mysqli->prepare("DELETE FROM projects WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $id, $user_id);
        $stmt->execute();
        redirectBack('projects', 'success', 'Project deleted successfully!');
    }

    /* EDUCATION */
    if (isset($_POST['add_edu'])) {
        $level = trim($_POST['edu_level'] ?? '');
        $school = trim($_POST['edu_school'] ?? '');
        $year = trim($_POST['edu_year'] ?? '');
        if ($level && $school && $year) {
            $stmt = $mysqli->prepare("INSERT INTO education (level, school, year, user_id) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('sssi', $level, $school, $year, $user_id);
            $stmt->execute();
            redirectBack('education', 'success', 'Education added successfully!');
        } else redirectBack('education', 'error', 'All fields are required!');
    }

    if (isset($_POST['edit_edu'])) {
        $id = intval($_POST['edu_id']);
        $level = trim($_POST['edu_level'] ?? '');
        $school = trim($_POST['edu_school'] ?? '');
        $year = trim($_POST['edu_year'] ?? '');
        $stmt = $mysqli->prepare("UPDATE education SET level=?, school=?, year=? WHERE id=? AND user_id=?");
        $stmt->bind_param('sssii', $level, $school, $year, $id, $user_id);
        $stmt->execute();
        redirectBack('education', 'success', 'Education updated successfully!');
    }

    if (isset($_POST['delete_edu'])) {
        $id = intval($_POST['edu_id']);
        $stmt = $mysqli->prepare("DELETE FROM education WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $id, $user_id);
        $stmt->execute();
        redirectBack('education', 'success', 'Education deleted successfully!');
    }

    /* CERTIFICATES */
    if (isset($_POST['add_cert'])) {
        if (!empty($_FILES['cert_image']['name'])) {
            $targetDir = "uploads/certificates/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $imgPath = $targetDir . time() . "_" . basename($_FILES['cert_image']['name']);
            move_uploaded_file($_FILES['cert_image']['tmp_name'], $imgPath);
            $stmt = $mysqli->prepare("INSERT INTO certificates (image_path, user_id) VALUES (?, ?)");
            $stmt->bind_param('si', $imgPath, $user_id);
            $stmt->execute();
            redirectBack('education', 'success', 'Certificate added successfully!');
        } else redirectBack('education', 'error', 'Please choose an image!');
    }

    if (isset($_POST['delete_cert'])) {
        $id = intval($_POST['cert_id']);
        $stmt = $mysqli->prepare("DELETE FROM certificates WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $id, $user_id);
        $stmt->execute();
        redirectBack('education', 'success', 'Certificate deleted successfully!');
    }

}
?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Dynamic Resume</title>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="css/index.css">
</head>
<body>

<header>
    <img src="img/Rimg.jpg" alt="Profile Photo">
    <div class="header-text">
        <h1><?= htmlspecialchars($_SESSION['user_name']) ?></h1>
        <p>Software Engineer</p>
    </div>
</header>

<nav>
  <div class="nav-links">
    <a onclick="showSection('about')">About</a>
    <a onclick="showSection('skills')">Skills</a>
    <a onclick="showSection('projects')">Projects</a>
    <a onclick="showSection('education')">Education</a>
  </div>

  <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">

  <!-- ABOUT -->
  <div id="about" class="section <?= ($active_section === 'about' ? 'active' : '') ?>">
    <h2>About Me</h2>

    <?php
    $res = $mysqli->query("SELECT * FROM about_me WHERE user_id=$user_id");
    while($row = $res->fetch_assoc()) { ?>
      <div class="card">
        <div class="info-text" ondblclick="toggleEdit('aboutEdit<?= $row['id'] ?>','aboutInfo<?= $row['id'] ?>')" id="aboutInfo<?= $row['id'] ?>">
          <?= nl2br(htmlspecialchars($row['content'])) ?>
        </div>

        <form method="POST" class="hidden" id="aboutEdit<?= $row['id'] ?>">
          <input type="hidden" name="about_id" value="<?= $row['id'] ?>">
          <textarea name="about_content"><?= htmlspecialchars($row['content']) ?></textarea>
          <div class="card-actions">
            <input type="hidden" name="active_section" value="about">
            <button type="submit" name="edit_about">Save</button>
            <button type="submit" name="delete_about" class="delete">Delete</button>
          </div>
        </form>
      </div>
    <?php } ?>

    <button class="add-button" onclick="toggleAdd('addAboutForm')">+ Add About</button>

    <form method="POST" id="addAboutForm" class="hidden">
      <textarea name="about_content" placeholder="Write something about you..."></textarea>
      <div class="card-actions">
        <input type="hidden" name="active_section" value="about">
        <button type="submit" name="add_about">Add</button>
      </div>
    </form>
  </div>

  <!-- SKILLS -->
  <div id="skills" class="section <?= ($active_section === 'skills' ? 'active' : '') ?>">
    <h2>Skills</h2>

    <?php
    $res = $mysqli->query("SELECT * FROM skills WHERE user_id=$user_id");
    while($row = $res->fetch_assoc()) { ?>
      <div class="card">
        <div class="info-text" ondblclick="toggleEdit('skillEdit<?= $row['id'] ?>','skillInfo<?= $row['id'] ?>')" id="skillInfo<?= $row['id'] ?>">
          <strong><?= htmlspecialchars($row['skill_category']) ?></strong>: <?= htmlspecialchars($row['skill_name']) ?>
        </div>

        <form method="POST" class="hidden" id="skillEdit<?= $row['id'] ?>">
          <input type="hidden" name="skill_id" value="<?= $row['id'] ?>">
          <input type="text" name="skill_cat" value="<?= htmlspecialchars($row['skill_category']) ?>">
          <input type="text" name="skill_name" value="<?= htmlspecialchars($row['skill_name']) ?>">
          <div class="card-actions">
            <input type="hidden" name="active_section" value="skills">
            <button type="submit" name="edit_skill">Save</button>
            <button type="submit" name="delete_skill" class="delete">Delete</button>
          </div>
        </form>
      </div>
    <?php } ?>

    <button class="add-button" onclick="toggleAdd('addSkillForm')">+ Add Skill</button>

    <form method="POST" id="addSkillForm" class="hidden">
      <input type="text" name="skill_cat" placeholder="Category">
      <input type="text" name="skill_name" placeholder="Skill name">
      <div class="card-actions">
        <input type="hidden" name="active_section" value="skills">
        <button type="submit" name="add_skill">Add</button>
      </div>
    </form>
  </div>

  <!-- PROJECTS -->
  <div id="projects" class="section <?= ($active_section === 'projects' ? 'active' : '') ?>">
    <h2>Projects</h2>

    <?php
    $res = $mysqli->query("SELECT * FROM projects WHERE user_id=$user_id");
    while($row = $res->fetch_assoc()) { ?>
      <div class="card">
        <div class="info-text" ondblclick="toggleEdit('projEdit<?= $row['id'] ?>','projInfo<?= $row['id'] ?>')" id="projInfo<?= $row['id'] ?>">

            <div class="image-container">
                <img src="<?= $row['image_path'] ?>" class="cert-preview" style="width:20%; border-radius:8px;">
            </div>

          <strong><?= htmlspecialchars($row['title']) ?></strong><br>
          <?= nl2br(htmlspecialchars($row['description'])) ?><br>
          <em><?= htmlspecialchars($row['tech_used']) ?></em>
        </div>

        <form method="POST" enctype="multipart/form-data" class="hidden" id="projEdit<?= $row['id'] ?>">
          <input type="hidden" name="proj_id" value="<?= $row['id'] ?>">
          <input type="text" name="proj_title" value="<?= htmlspecialchars($row['title']) ?>">
          <textarea name="proj_desc"><?= htmlspecialchars($row['description']) ?></textarea>
          <input type="text" name="proj_tech" value="<?= htmlspecialchars($row['tech_used']) ?>">
          <input type="file" name="proj_image">
          <div class="card-actions">
            <input type="hidden" name="active_section" value="projects">
            <button type="submit" name="edit_project">Save</button>
            <button type="submit" name="delete_project" class="delete">Delete</button>
          </div>
        </form>
      </div>
    <?php } ?>

    <button class="add-button" onclick="toggleAdd('addProjectForm')">+ Add Project</button>

    <form method="POST" enctype="multipart/form-data" id="addProjectForm" class="hidden">
      <input type="text" name="proj_title" placeholder="Project Title">
      <textarea name="proj_desc" placeholder="Description"></textarea>
      <input type="text" name="proj_tech" placeholder="Tech Used">
      <input type="file" name="proj_image">
      <div class="card-actions">
        <input type="hidden" name="active_section" value="projects">
        <button type="submit" name="add_project">Add</button>
      </div>
    </form>
  </div>

  <!-- EDUCATION and CERTIFICATES -->
  <div id="education" class="section <?= ($active_section === 'education' ? 'active' : '') ?>">
    <h2>Education</h2>

    <?php
    $res = $mysqli->query("SELECT * FROM education WHERE user_id=$user_id");
    while($row = $res->fetch_assoc()) { ?>
      <div class="card">
        <div class="info-text" ondblclick="toggleEdit('eduEdit<?= $row['id'] ?>','eduInfo<?= $row['id'] ?>')" id="eduInfo<?= $row['id'] ?>">
          <strong><?= htmlspecialchars($row['level']) ?></strong><br>
          <?= htmlspecialchars($row['school']) ?><br>
          <em><?= htmlspecialchars($row['year']) ?></em>
        </div>

        <form method="POST" class="hidden" id="eduEdit<?= $row['id'] ?>">
          <input type="hidden" name="edu_id" value="<?= $row['id'] ?>">
          <input type="text" name="edu_level" value="<?= htmlspecialchars($row['level']) ?>">
          <input type="text" name="edu_school" value="<?= htmlspecialchars($row['school']) ?>">
          <input type="text" name="edu_year" value="<?= htmlspecialchars($row['year']) ?>">
          <div class="card-actions">
            <input type="hidden" name="active_section" value="education">
            <button type="submit" name="edit_edu">Save</button>
            <button type="submit" name="delete_edu" class="delete">Delete</button>
          </div>
        </form>
      </div>
    <?php } ?>

    <button class="add-button" onclick="toggleAdd('addEduForm')">+ Add Education</button>

    <form method="POST" id="addEduForm" class="hidden">
      <input type="text" name="edu_level" placeholder="Level">
      <input type="text" name="edu_school" placeholder="School">
      <input type="text" name="edu_year" placeholder="Year">
      <div class="card-actions">
        <input type="hidden" name="active_section" value="education">
        <button type="submit" name="add_edu">Add</button>
      </div>
    </form>

    <h2 style="margin-top:30px;">Certificates</h2>

    <div class="cert-gallery">
      <?php
      $res = $mysqli->query("SELECT * FROM certificates WHERE user_id=$user_id");
      while($row = $res->fetch_assoc()) { ?>
        <div class="card">
          <img src="<?= $row['image_path'] ?>" class="cert-preview" style="width:100%; border-radius:8px;">
          <form method="POST" style="margin-top:8px;">
            <input type="hidden" name="cert_id" value="<?= $row['id'] ?>">
            <input type="hidden" name="active_section" value="education">
            <button type="submit" name="delete_cert" class="delete">Delete</button>
          </form>
        </div>
      <?php } ?>
    </div>

    <button class="add-button" onclick="toggleAdd('addCertForm')">+ Add Certificate</button>

    <form method="POST" enctype="multipart/form-data" id="addCertForm" class="hidden">
      <input type="file" name="cert_image">
      <div class="card-actions">
        <input type="hidden" name="active_section" value="education">
        <button type="submit" name="add_cert">Add</button>
      </div>
    </form>
  </div>

</div>
<!-- Footer -->
<footer>
</footer>

<script>
(function(){
    function showSection(id){
        document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
        const el = document.getElementById(id);
        if(el) el.classList.add('active');
        history.replaceState(null,'#'+id);
    }

    function toggleEdit(editId, infoId){
        const f = document.getElementById(editId), info = document.getElementById(infoId);
        if(!f) return;
        if(f.classList.contains('hidden')){
            f.classList.remove('hidden');
            if(info) info.classList.add('hidden');
            f.scrollIntoView({behavior:'smooth', block:'center'});
        }else{
            f.classList.add('hidden');
            if(info) info.classList.remove('hidden');
        }
    }

    function toggleAdd(id){
        const f = document.getElementById(id);
        if(!f) return;
        document.querySelectorAll('form[id^="add"]').forEach(el=>{ if(el.id!==id) el.classList.add('hidden'); });
        f.classList.toggle('hidden');
        if(!f.classList.contains('hidden')) f.scrollIntoView({behavior:'smooth', block:'center'});
    }

    const hash = window.location.hash.replace('#','');
    showSection(hash || '<?= htmlspecialchars($active_section, ENT_QUOTES) ?>');

    document.querySelectorAll('submit.delete').forEach(btn=>{
        btn.type = 'submit';
        btn.addEventListener('click', e=>{
            e.preventDefault();
            const form = btn.closest('form');
            Swal.fire({
                title:'Are you sure?',
                text:"You won't be able to undo this!",
                icon:'warning',
                showCancelButton:true,
                confirmButtonColor:'#d33',
                cancelButtonColor:'#3085d6',
                confirmButtonText:'Yes, delete it!'
            }).then(result=>{
                if(result.isConfirmed && form) form.submit();
            });
        });
    });

    <?php if(isset($_SESSION['flash_msg'])): ?>
    Swal.fire({
        icon:'<?= $_SESSION['flash_msg']['type'] ?>',
        title:'<?= addslashes($_SESSION['flash_msg']['text']) ?>',
        timer:2000,
        showConfirmButton:false
    });
    <?php unset($_SESSION['flash_msg']); endif; ?>

    window.showSection = showSection;
    window.toggleEdit = toggleEdit;
    window.toggleAdd = toggleAdd;
})();
</script>
</body>
</html>
