<?php
require_once 'db.php';
$page_title = "Profile";
include 'includes/header.php';

$uid     = $_SESSION['user_id'];
$error   = '';
$success = '';

// Load current user info from the database
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// -------------------------------------------------------
// Handle form submission
// -------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username']);
    $new_bio      = trim($_POST['bio']);
    $new_password = $_POST['new_password'];
    $new_confirm  = $_POST['confirm_password'];

    if (strlen($new_username) < 3) {
        $error = "Username must be at least 3 characters.";

    } else {
        // Make sure the username isn't taken by someone else
        $check = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $check->bind_param("si", $new_username, $uid);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "That username is already taken by another user.";
        } else {

            $avatar_filename = $user['avatar'];

            // Handle avatar upload if a file was selected
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

                if (!in_array($_FILES['avatar']['type'], $allowed_types)) {
                    $error = "Avatar must be a JPG, PNG, GIF, or WEBP image.";
                } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                    $error = "Avatar image must be smaller than 2 MB.";
                } else {
                    $ext             = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                    $avatar_filename = 'user_' . $uid . '_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/avatars/' . $avatar_filename);
                }
            }

            // Only continue with the update if no avatar error
            if ($error === '') {
                if ($new_password !== '') {
                    // User wants to change their password
                    if (strlen($new_password) < 6) {
                        $error = "New password must be at least 6 characters.";
                    } elseif ($new_password !== $new_confirm) {
                        $error = "The two passwords do not match.";
                    } else {
                        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                        $upd = $conn->prepare("UPDATE users SET username=?, bio=?, avatar=?, password=? WHERE id=?");
                        $upd->bind_param("ssssi", $new_username, $new_bio, $avatar_filename, $hashed, $uid);
                        $upd->execute();
                        $success = "Profile and password updated.";
                    }
                } else {
                    // No password change
                    $upd = $conn->prepare("UPDATE users SET username=?, bio=?, avatar=? WHERE id=?");
                    $upd->bind_param("sssi", $new_username, $new_bio, $avatar_filename, $uid);
                    $upd->execute();
                    $success = "Profile updated successfully.";
                }

                // Refresh user data and update session username
                if ($success !== '') {
                    $_SESSION['username'] = $new_username;
                    $stmt2 = $conn->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt2->bind_param("i", $uid);
                    $stmt2->execute();
                    $user = $stmt2->get_result()->fetch_assoc();
                }
            }
        }
    }
}
?>

<div class="page-header">
    <h1>Profile</h1>
    <p>Edit your account details</p>
</div>

<div class="profile-card">

    <!-- Show current info at the top -->
    <div class="profile-top">
        <div class="profile-avatar">
            <?php
            $av = 'uploads/avatars/' . $user['avatar'];
            if ($user['avatar'] !== 'default.png' && file_exists($av)):
            ?>
                <img src="<?php echo $av; ?>" alt="Avatar">
            <?php else: ?>
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            <?php endif; ?>
        </div>
        <div>
            <div class="display-name"><?php echo htmlspecialchars($user['username']); ?></div>
            <div class="display-email"><?php echo htmlspecialchars($user['email']); ?></div>
            <div class="display-since">Joined <?php echo date('F Y', strtotime($user['joined'])); ?></div>
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <!-- Edit form — enctype needed for file upload -->
    <form method="POST" action="profile.php" enctype="multipart/form-data">

        <div class="section-label">Basic info</div>

        <div class="form-group">
            <label>Profile picture</label>
            <input type="file" name="avatar" accept="image/*">
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username"
                   value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>

        <div class="form-group">
            <label>Bio</label>
            <textarea name="bio" placeholder="Say something about yourself..."><?php echo htmlspecialchars($user['bio']); ?></textarea>
        </div>

        <div class="section-label">Change password <span style="font-weight:400;text-transform:none;letter-spacing:0;">(leave blank to keep current)</span></div>

        <div class="form-group">
            <label>New password</label>
            <input type="password" name="new_password" placeholder="Min. 6 characters">
        </div>

        <div class="form-group">
            <label>Confirm new password</label>
            <input type="password" name="confirm_password" placeholder="Repeat new password">
        </div>

        <button type="submit" class="btn">Save Changes</button>

    </form>
</div>

<?php include 'includes/footer.php'; ?>
